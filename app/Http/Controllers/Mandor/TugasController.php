<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tugas;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    /**
     * @return Collection<int, Pertanian>
     */
    private function pertaniansForMandor(Request $request): Collection
    {
        return $request->user()->keanggotaan()
            ->where('status', 'disetujui')
            ->with('pertanian:id,nama_pertanian,lokasi')
            ->get()
            ->pluck('pertanian')
            ->filter(fn ($pertanian) => $pertanian instanceof Pertanian)
            ->unique('id')
            ->sortBy('nama_pertanian')
            ->values();
    }

    /**
     * @param  Collection<int, Pertanian>  $pertanians
     */
    private function selectedPertanian(Collection $pertanians, ?int $pertanianId): ?Pertanian
    {
        if ($pertanianId !== null) {
            $pertanian = $pertanians->firstWhere('id', $pertanianId);

            abort_unless($pertanian instanceof Pertanian, 404);

            return $pertanian;
        }

        return $pertanians->count() === 1 ? $pertanians->first() : null;
    }

    /**
     * @return Collection<int, KegiatanBudidaya>
     */
    private function budidayaOptions(Pertanian $pertanian): Collection
    {
        return KegiatanBudidaya::query()
            ->whereHas('tanaman', fn (Builder $query) => $query->where('pertanian_id', $pertanian->id))
            ->with([
                'tanaman:id,nama_tanaman,jenis,jumlah,tanggal_tanam,status,tahap_pertumbuhan,kondisi_tanaman,pertanian_id,lahan_id',
                'tanaman.lahan:id,kode_lahan',
            ])
            ->orderBy('nama_kegiatan')
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get(['id', 'tanaman_id', 'nama_kegiatan', 'tanggal', 'deskripsi', 'status']);
    }

    /**
     * @return Collection<int, User>
     */
    private function pekerjaOptions(Pertanian $pertanian): Collection
    {
        $userIds = Membership::query()
            ->where('status', 'disetujui')
            ->where('pertanian_id', $pertanian->id)
            ->pluck('user_id');

        return User::query()
            ->whereIn('id', $userIds)
            ->where('role', 'pekerja')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validationRules(Request $request, Pertanian $pertanian, ?Tugas $tugas = null): array
    {
        $budidayaIds = $this->budidayaOptions($pertanian)->pluck('id')->all();
        $pekerjaIds = $this->pekerjaOptions($pertanian)->pluck('id')->all();

        return [
            'pertanian_id' => ['required', 'integer', Rule::in([$pertanian->id])],
            'budidaya_id' => ['required', Rule::exists('kegiatan_budidayas', 'id')->whereIn('id', $budidayaIds)],
            'ditugaskan_ke' => [
                'required',
                Rule::exists('users', 'id')->whereIn('id', $pekerjaIds),
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $budidaya = KegiatanBudidaya::query()
                        ->with('tanaman')
                        ->find($request->input('budidaya_id'));

                    $tergabung = $budidaya
                        && Membership::query()
                            ->where('user_id', $value)
                            ->where('pertanian_id', $budidaya->tanaman?->pertanian_id)
                            ->where('status', 'disetujui')
                            ->exists();

                    if (! $tergabung) {
                        $fail('Pekerja tidak tergabung di pertanian untuk kegiatan ini.');
                    }
                },
            ],
            'judul_tugas' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'prioritas' => ['required', Rule::in(array_keys(Tugas::PRIORITAS))],
            'jadwals_present' => ['sometimes', 'accepted'],
            'jadwals' => ['sometimes', 'nullable', 'array', 'max:20'],
            'jadwals.*' => ['required', 'array'],
            'jadwals.*.id' => $tugas
                ? ['nullable', 'integer', 'distinct', Rule::exists('jadwal_pekerjaans', 'id')->where('tugas_id', $tugas->id)]
                : ['prohibited'],
            'jadwals.*.tanggal' => ['nullable', 'date_format:Y-m-d'],
            'jadwals.*.waktu_mulai' => ['nullable', 'date_format:H:i'],
            'jadwals.*.waktu_selesai' => ['nullable', 'date_format:H:i'],
            'jadwals.*.keterangan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTaskData(Request $request, Pertanian $pertanian, ?Tugas $tugas = null): array
    {
        $validator = Validator::make(
            $request->all(),
            $this->validationRules($request, $pertanian, $tugas)
        );

        $validator->after(function (\Illuminate\Validation\Validator $validator) use ($request): void {
            $jadwals = $request->input('jadwals', []);

            if (! is_array($jadwals)) {
                return;
            }

            foreach ($jadwals as $index => $jadwal) {
                if (! is_array($jadwal)) {
                    continue;
                }

                $hasScheduleDetails = filled($jadwal['waktu_mulai'] ?? null)
                    || filled($jadwal['waktu_selesai'] ?? null)
                    || filled($jadwal['keterangan'] ?? null);

                if ($hasScheduleDetails && blank($jadwal['tanggal'] ?? null)) {
                    $validator->errors()->add(
                        "jadwals.{$index}.tanggal",
                        'Tanggal wajib diisi jika waktu atau keterangan jadwal diisi.'
                    );
                }
            }
        });

        return $validator->validate();
    }

    /**
     * @param  array<int, array{id?: int|string|null, tanggal?: string|null, waktu_mulai?: string|null, waktu_selesai?: string|null, keterangan?: string|null}>|null  $jadwals
     */
    private function syncJadwals(Tugas $tugas, ?array $jadwals): void
    {
        if ($jadwals === null) {
            return;
        }

        $savedIds = [];

        foreach ($jadwals as $dataJadwal) {
            if (blank($dataJadwal['tanggal'] ?? null)) {
                continue;
            }

            $jadwal = filled($dataJadwal['id'] ?? null)
                ? $tugas->jadwalPekerjaans()->findOrFail((int) $dataJadwal['id'])
                : new JadwalPekerjaan;

            $jadwal->fill([
                'tanggal' => $dataJadwal['tanggal'],
                'waktu_mulai' => filled($dataJadwal['waktu_mulai'] ?? null)
                    ? $dataJadwal['waktu_mulai'].':00'
                    : null,
                'waktu_selesai' => filled($dataJadwal['waktu_selesai'] ?? null)
                    ? $dataJadwal['waktu_selesai'].':00'
                    : null,
                'keterangan' => filled($dataJadwal['keterangan'] ?? null)
                    ? $dataJadwal['keterangan']
                    : null,
            ]);
            $tugas->jadwalPekerjaans()->save($jadwal);
            $savedIds[] = $jadwal->id;
        }

        $jadwalLama = $tugas->jadwalPekerjaans();

        if ($savedIds === []) {
            $jadwalLama->delete();

            return;
        }

        $jadwalLama->whereNotIn('id', $savedIds)->delete();
    }

    private function abortIfTidakDikelola(Request $request, Tugas $tugas): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertaniansForMandor($request)->contains('id', $tugas->budidaya?->tanaman?->pertanian_id),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $filters = $request->validate([
            'pertanian_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Tugas::STATUSES))],
            'prioritas' => ['nullable', Rule::in(array_keys(Tugas::PRIORITAS))],
        ]);
        $pertanians = $this->pertaniansForMandor($request);
        $selectedPertanian = $this->selectedPertanian(
            $pertanians,
            isset($filters['pertanian_id']) ? (int) $filters['pertanian_id'] : null
        );
        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? null;
        $prioritas = $filters['prioritas'] ?? null;
        $ringkasan = array_fill_keys(array_keys(Tugas::STATUSES), 0);
        $ringkasan['total'] = 0;
        $tugas = null;

        if ($selectedPertanian !== null) {
            $tugasPertanian = Tugas::query()
                ->whereHas('budidaya.tanaman', fn (Builder $query) => $query
                    ->where('pertanian_id', $selectedPertanian->id));

            $ringkasan = array_merge(
                $ringkasan,
                (clone $tugasPertanian)
                    ->selectRaw('status, COUNT(*) AS jumlah')
                    ->groupBy('status')
                    ->pluck('jumlah', 'status')
                    ->all()
            );
            $ringkasan['total'] = array_sum($ringkasan);

            $tugas = (clone $tugasPertanian)
                ->when($status !== null, fn (Builder $query) => $query->where('status', $status))
                ->when($prioritas !== null, fn (Builder $query) => $query->where('prioritas', $prioritas))
                ->when($search !== '', function (Builder $query) use ($search): void {
                    $query->where(function (Builder $query) use ($search): void {
                        $term = '%'.$search.'%';

                        $query->where('judul_tugas', 'like', $term)
                            ->orWhere('deskripsi', 'like', $term)
                            ->orWhereHas('budidaya', fn (Builder $query) => $query
                                ->where('nama_kegiatan', 'like', $term))
                            ->orWhereHas('budidaya.tanaman', fn (Builder $query) => $query
                                ->where('nama_tanaman', 'like', $term))
                            ->orWhereHas('ditugaskanKe', fn (Builder $query) => $query
                                ->where('name', 'like', $term));
                    });
                })
                ->with([
                    'budidaya.tanaman',
                    'ditugaskanKe:id,name',
                    'jadwalPekerjaans' => fn (HasMany $query) => $query
                        ->orderBy('tanggal')
                        ->orderBy('waktu_mulai'),
                ])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('mandor.tugas.index', [
            'pertanians' => $pertanians,
            'selectedPertanian' => $selectedPertanian,
            'tugas' => $tugas,
            'ringkasan' => $ringkasan,
            'search' => $search,
            'status' => $status,
            'prioritas' => $prioritas,
            'prioritasLabels' => Tugas::PRIORITAS,
            'statusLabels' => Tugas::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $filters = $request->validate([
            'pertanian_id' => ['nullable', 'integer'],
        ]);
        $pertanians = $this->pertaniansForMandor($request);
        $selectedPertanian = $this->selectedPertanian(
            $pertanians,
            isset($filters['pertanian_id']) ? (int) $filters['pertanian_id'] : null
        );

        return view('mandor.tugas.create', [
            'pertanians' => $pertanians,
            'selectedPertanian' => $selectedPertanian,
            'budidayas' => $selectedPertanian ? $this->budidayaOptions($selectedPertanian) : collect(),
            'pekerjas' => $selectedPertanian ? $this->pekerjaOptions($selectedPertanian) : collect(),
            'prioritas' => Tugas::PRIORITAS,
            'jadwals' => $this->jadwalFormData(),
        ]);
    }

    /**
     * @return array<int, array{id: int|string|null, tanggal: string, waktu_mulai: string, waktu_selesai: string, keterangan: string}>
     */
    private function jadwalFormData(?Tugas $tugas = null): array
    {
        $jadwals = old('jadwals');

        if (is_array($jadwals)) {
            $jadwals = array_map(fn (mixed $jadwal): array => [
                'id' => is_array($jadwal) ? ($jadwal['id'] ?? null) : null,
                'tanggal' => is_array($jadwal) ? (string) ($jadwal['tanggal'] ?? '') : '',
                'waktu_mulai' => is_array($jadwal) ? (string) ($jadwal['waktu_mulai'] ?? '') : '',
                'waktu_selesai' => is_array($jadwal) ? (string) ($jadwal['waktu_selesai'] ?? '') : '',
                'keterangan' => is_array($jadwal) ? (string) ($jadwal['keterangan'] ?? '') : '',
            ], $jadwals);

            if ($jadwals !== []) {
                return array_values($jadwals);
            }
        }

        $jadwals = $tugas?->jadwalPekerjaans
            ->map(fn (JadwalPekerjaan $jadwal): array => [
                'id' => $jadwal->id,
                'tanggal' => $jadwal->tanggal?->format('Y-m-d') ?? '',
                'waktu_mulai' => $jadwal->waktu_mulai ? substr($jadwal->waktu_mulai, 0, 5) : '',
                'waktu_selesai' => $jadwal->waktu_selesai ? substr($jadwal->waktu_selesai, 0, 5) : '',
                'keterangan' => $jadwal->keterangan ?? '',
            ])
            ->values()
            ->all() ?? [];

        return $jadwals !== []
            ? $jadwals
            : [['id' => null, 'tanggal' => '', 'waktu_mulai' => '', 'waktu_selesai' => '', 'keterangan' => '']];
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        $filters = $request->validate([
            'pertanian_id' => ['required', 'integer'],
        ]);
        $selectedPertanian = $this->selectedPertanian(
            $this->pertaniansForMandor($request),
            (int) $filters['pertanian_id']
        );
        abort_unless($selectedPertanian instanceof Pertanian, 404);

        $validated = $this->validateTaskData($request, $selectedPertanian);
        $jadwals = array_key_exists('jadwals', $validated) ? $validated['jadwals'] : null;

        if (array_key_exists('jadwals_present', $validated) && ! array_key_exists('jadwals', $validated)) {
            $jadwals = [];
        }

        unset($validated['jadwals'], $validated['jadwals_present']);
        unset($validated['pertanian_id']);
        $validated['dibuat_oleh'] = $request->user()->id;
        $validated['status'] = 'terjadwal';

        DB::transaction(function () use ($validated, $jadwals): void {
            $tugas = Tugas::create($validated);
            $this->syncJadwals($tugas, $jadwals);
        });

        return redirect()->route('mandor.tugas.index', ['pertanian_id' => $selectedPertanian->id])
            ->with('success', 'Tugas berhasil dibuat dan diberikan kepada pekerja.');
    }

    public function show(Request $request, Tugas $tugas): View
    {
        $this->abortIfTidakDikelola($request, $tugas);
        $tugas->load([
            'budidaya.tanaman.pertanian',
            'ditugaskanKe',
            'jadwalPekerjaans' => fn (HasMany $query) => $query
                ->orderBy('tanggal')
                ->orderBy('waktu_mulai'),
            'laporanPekerjaans' => fn (HasMany $query) => $query
                ->with('pekerja:id,name')
                ->orderByDesc('tanggal_laporan'),
        ]);
        $selectedPertanian = $tugas->budidaya?->tanaman?->pertanian;
        abort_unless($selectedPertanian instanceof Pertanian, 404);

        return view('mandor.tugas.show', [
            'tugas' => $tugas,
            'selectedPertanian' => $selectedPertanian,
            'statusLabels' => Tugas::STATUSES,
            'prioritasLabels' => Tugas::PRIORITAS,
        ]);
    }

    public function edit(Request $request, Tugas $tugas): View
    {
        $this->abortIfTidakDikelola($request, $tugas);
        $tugas->loadMissing([
            'budidaya.tanaman.pertanian',
            'jadwalPekerjaans' => fn (HasMany $query) => $query
                ->orderBy('tanggal')
                ->orderBy('waktu_mulai'),
        ]);
        $selectedPertanian = $tugas->budidaya?->tanaman?->pertanian;
        abort_unless($selectedPertanian instanceof Pertanian, 404);

        return view('mandor.tugas.edit', [
            'tugas' => $tugas,
            'selectedPertanian' => $selectedPertanian,
            'budidayas' => $this->budidayaOptions($selectedPertanian),
            'pekerjas' => $this->pekerjaOptions($selectedPertanian),
            'prioritas' => Tugas::PRIORITAS,
            'jadwals' => $this->jadwalFormData($tugas),
        ]);
    }

    public function update(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $tugas);

        $tugas->loadMissing('budidaya.tanaman.pertanian');
        $selectedPertanian = $tugas->budidaya?->tanaman?->pertanian;
        abort_unless($selectedPertanian instanceof Pertanian, 404);

        $validated = $this->validateTaskData($request, $selectedPertanian, $tugas);
        $jadwals = array_key_exists('jadwals', $validated) ? $validated['jadwals'] : null;

        if (array_key_exists('jadwals_present', $validated) && ! array_key_exists('jadwals', $validated)) {
            $jadwals = [];
        }

        unset($validated['jadwals'], $validated['jadwals_present']);
        unset($validated['pertanian_id']);

        DB::transaction(function () use ($tugas, $validated, $jadwals): void {
            $tugas->update($validated);
            $this->syncJadwals($tugas, $jadwals);
        });

        return redirect()->route('mandor.tugas.index', ['pertanian_id' => $selectedPertanian->id])
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $tugas);
        $tugas->loadMissing('budidaya.tanaman.pertanian');
        $selectedPertanian = $tugas->budidaya?->tanaman?->pertanian;
        abort_unless($selectedPertanian instanceof Pertanian, 404);

        $tugas->delete();

        return redirect()->route('mandor.tugas.index', ['pertanian_id' => $selectedPertanian->id])
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
