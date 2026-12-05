<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\LaporanPekerjaan;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    /**
     * @return Collection<int, Tugas>
     */
    private function tugasOptions(Request $request): Collection
    {
        return Tugas::query()
            ->where('ditugaskan_ke', $request->user()->id)
            ->where('status', '!=', 'ditutup')
            ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->where('status', 'disetujui'))
            ->whereDoesntHave('laporanPekerjaans')
            ->with('budidaya.tanaman.pertanian')
            ->orderBy('judul_tugas')
            ->get(['id', 'judul_tugas', 'budidaya_id']);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(Request $request, ?LaporanPekerjaan $laporan = null): array
    {
        $tugasIds = $laporan
            ? [$laporan->tugas_id]
            : $this->tugasOptions($request)->pluck('id')->all();

        return [
            'tugas_id' => ['required', Rule::exists('tugas', 'id')->whereIn('id', $tugasIds)],
            'tanggal_laporan' => ['required', 'date'],
            'deskripsi' => ['required', 'string'],
            'bukti' => ['nullable', 'array'],
            'bukti.*' => [
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ];
    }

    private function abortIfBukanMilikSaya(Request $request, LaporanPekerjaan $laporan): void
    {
        abort_unless($request->user()->isPekerja(), 403);
        abort_unless($laporan->pekerja_id === $request->user()->id, 404);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.laporan.index', [
            'laporans' => LaporanPekerjaan::query()
                ->where('pekerja_id', $request->user()->id)
                ->with(['tugas.budidaya.tanaman'])
                ->latest('tanggal_laporan')
                ->paginate(10),
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.laporan.create', [
            'tugasOptions' => $this->tugasOptions($request),
            'laporan' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPekerja(), 403);

        $validated = $request->validate($this->validationRules($request));

        $laporan = DB::transaction(function () use ($validated, $request): LaporanPekerjaan {
            $tugas = Tugas::query()->lockForUpdate()->findOrFail($validated['tugas_id']);

            if ($tugas->ditugaskan_ke !== $request->user()->id || $tugas->status === 'ditutup'
                || $tugas->laporanPekerjaans()->exists()) {
                throw ValidationException::withMessages(['tugas_id' => 'Tugas ini tidak dapat menerima laporan baru.']);
            }

            $laporan = LaporanPekerjaan::create([
                'tugas_id' => $validated['tugas_id'],
                'pekerja_id' => $request->user()->id,
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            foreach ($request->file('bukti', []) as $bukti) {
                $path = $bukti->store('bukti-pekerjaan', 'public');

                $laporan->buktiPekerjaans()->create([
                    'nama_file' => $bukti->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $bukti->getClientMimeType(),
                ]);
            }

            return $laporan;
        });

        return redirect()->route('pekerja.laporan.show', $laporan)
            ->with('success', 'Laporan hasil pekerjaan berhasil dikirim.');
    }

    public function show(Request $request, LaporanPekerjaan $laporan): View
    {
        $this->abortIfBukanMilikSaya($request, $laporan);

        return view('pekerja.laporan.show', [
            'laporan' => $laporan->load([
                'tugas.budidaya.tanaman.pertanian',
                'buktiPekerjaans',
                'divalidasiOleh',
            ]),
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }

    public function edit(Request $request, LaporanPekerjaan $laporan): View
    {
        $this->abortIfBukanMilikSaya($request, $laporan);
        abort_if($laporan->status_validasi !== 'revisi', 409, 'Laporan ini tidak sedang menunggu revisi.');
        abort_unless(
            Tugas::query()
                ->whereKey($laporan->tugas_id)
                ->where('ditugaskan_ke', $request->user()->id)
                ->where('status', '!=', 'ditutup')
                ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'disetujui'))
                ->exists(),
            404
        );

        return view('pekerja.laporan.edit', [
            'laporan' => $laporan->load([
                'tugas.budidaya.tanaman.pertanian',
                'buktiPekerjaans',
            ]),
            'tugasOptions' => collect(),
        ]);
    }

    public function update(Request $request, LaporanPekerjaan $laporan): RedirectResponse
    {
        $this->abortIfBukanMilikSaya($request, $laporan);
        abort_if($laporan->status_validasi !== 'revisi', 409, 'Laporan ini tidak sedang menunggu revisi.');

        abort_unless(
            Tugas::query()
                ->whereKey($laporan->tugas_id)
                ->where('ditugaskan_ke', $request->user()->id)
                ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'disetujui'))
                ->exists(),
            404
        );

        $validated = $request->validate($this->validationRules($request, $laporan));

        DB::transaction(function () use ($validated, $laporan): void {
            $tugas = Tugas::query()->lockForUpdate()->findOrFail($laporan->tugas_id);
            abort_if($tugas->status === 'ditutup', 409, 'Tugas ini sudah ditutup.');

            $laporanTerkunci = LaporanPekerjaan::query()
                ->lockForUpdate()
                ->findOrFail($laporan->id);
            abort_if($laporanTerkunci->status_validasi !== 'revisi', 409, 'Laporan ini tidak sedang menunggu revisi.');

            $laporanTerkunci->update([
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'deskripsi' => $validated['deskripsi'],
                'status_validasi' => 'menunggu',
                'catatan_validasi' => null,
                'divalidasi_oleh' => null,
                'tanggal_validasi' => null,
            ]);

            foreach ($validated['bukti'] ?? [] as $bukti) {
                $path = $bukti->store('bukti-pekerjaan', 'public');

                $laporanTerkunci->buktiPekerjaans()->create([
                    'nama_file' => $bukti->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $bukti->getClientMimeType(),
                    'ditambahkan_saat_revisi' => true,
                ]);
            }
        });

        return redirect()->route('pekerja.laporan.show', $laporan)
            ->with('success', 'Laporan berhasil dikirim ulang dan menunggu validasi mandor.');
    }
}
