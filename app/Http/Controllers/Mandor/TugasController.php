<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\KegiatanBudidaya;
use App\Models\Membership;
use App\Models\Tugas;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    /**
     * @return Collection<int, int>
     */
    private function pertanianIds(Request $request): Collection
    {
        return $request->user()->keanggotaan()
            ->where('status', 'disetujui')
            ->pluck('pertanian_id');
    }

    /**
     * @return Collection<int, KegiatanBudidaya>
     */
    private function budidayaOptions(Request $request): Collection
    {
        return KegiatanBudidaya::query()
            ->whereHas('tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with('tanaman.pertanian')
            ->orderBy('nama_kegiatan')
            ->get(['id', 'tanaman_id', 'nama_kegiatan']);
    }

    /**
     * @return Collection<int, User>
     */
    private function pekerjaOptions(Request $request): Collection
    {
        $userIds = Membership::query()
            ->where('status', 'disetujui')
            ->whereIn('pertanian_id', $this->pertanianIds($request))
            ->pluck('user_id');

        return User::query()
            ->whereIn('id', $userIds)
            ->where('role', 'pekerja')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(Request $request): array
    {
        $budidayaIds = $this->budidayaOptions($request)->pluck('id')->all();
        $pekerjaIds = $this->pekerjaOptions($request)->pluck('id')->all();

        return [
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
            'status' => ['required', Rule::in(array_keys(Tugas::STATUSES))],
        ];
    }

    private function abortIfTidakDikelola(Request $request, Tugas $tugas): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertanianIds($request)->contains($tugas->budidaya?->tanaman?->pertanian_id),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $tugas = Tugas::query()
            ->whereHas('budidaya.tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with(['budidaya.tanaman.pertanian', 'ditugaskanKe', 'jadwalPekerjaans'])
            ->latest()
            ->paginate(10);

        return view('mandor.tugas.index', [
            'tugas' => $tugas,
            'prioritasLabels' => Tugas::PRIORITAS,
            'statusLabels' => Tugas::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        return view('mandor.tugas.create', [
            'budidayas' => $this->budidayaOptions($request),
            'pekerjas' => $this->pekerjaOptions($request),
            'prioritas' => Tugas::PRIORITAS,
            'statuses' => Tugas::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        $validated = $request->validate($this->validationRules($request));
        $validated['dibuat_oleh'] = $request->user()->id;

        Tugas::create($validated);

        return redirect()->route('mandor.tugas.index')
            ->with('success', 'Tugas berhasil dibuat dan diberikan kepada pekerja.');
    }

    public function show(Request $request, Tugas $tugas): View
    {
        $this->abortIfTidakDikelola($request, $tugas);

        return view('mandor.tugas.show', [
            'tugas' => $tugas->load([
                'budidaya.tanaman.pertanian',
                'ditugaskanKe',
                'jadwalPekerjaans',
                'laporanPekerjaans',
            ]),
        ]);
    }

    public function edit(Request $request, Tugas $tugas): View
    {
        $this->abortIfTidakDikelola($request, $tugas);

        return view('mandor.tugas.edit', [
            'tugas' => $tugas,
            'budidayas' => $this->budidayaOptions($request),
            'pekerjas' => $this->pekerjaOptions($request),
            'prioritas' => Tugas::PRIORITAS,
            'statuses' => Tugas::STATUSES,
        ]);
    }

    public function update(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $tugas);

        $tugas->update($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $tugas);

        $tugas->delete();

        return redirect()->route('mandor.tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
