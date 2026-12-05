<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Pertanian;
use App\Models\Tugas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    /**
     * @return Collection<int, Pertanian>
     */
    private function pertaniansForMandor(Request $request): Collection
    {
        return $request->user()->keanggotaan()
            ->where('status', 'disetujui')
            ->with('pertanian:id,nama_pertanian')
            ->get()
            ->pluck('pertanian')
            ->filter(fn ($pertanian) => $pertanian instanceof Pertanian)
            ->unique('id')
            ->sortBy('nama_pertanian')
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFilters(Request $request, bool $requirePertanian = false): array
    {
        return $request->validate([
            'pertanian_id' => [$requirePertanian ? 'required' : 'nullable', 'integer'],
            'status' => ['nullable', Rule::in(array_keys(LaporanPekerjaan::STATUS_VALIDASI))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
    }

    /**
     * @param  Collection<int, Pertanian>  $pertanians
     */
    private function abortIfPertanianTidakDikelola(Collection $pertanians, int $pertanianId): void
    {
        abort_unless($pertanians->contains('id', $pertanianId), 404);
    }

    /**
     * @param  Collection<int, Pertanian>  $pertanians
     * @param  array<string, mixed>  $filters
     * @return Builder<LaporanPekerjaan>
     */
    private function laporanQuery(Collection $pertanians, array $filters, bool $withEvidence = false): Builder
    {
        $pertanianIds = $pertanians->pluck('id');
        $query = LaporanPekerjaan::query()
            ->whereHas('tugas.budidaya.tanaman', fn (Builder $query) => $query
                ->whereIn('pertanian_id', $pertanianIds)
                ->when(
                    $filters['pertanian_id'] ?? null,
                    fn (Builder $query, int|string $pertanianId) => $query->where('pertanian_id', $pertanianId)
                ))
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, string $status) => $query->where('status_validasi', $status)
            )
            ->when(
                $filters['dari'] ?? null,
                fn (Builder $query, string $dari) => $query->whereDate('tanggal_laporan', '>=', $dari)
            )
            ->when(
                $filters['sampai'] ?? null,
                fn (Builder $query, string $sampai) => $query->whereDate('tanggal_laporan', '<=', $sampai)
            )
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $term = '%'.$search.'%';
                $query->where(fn (Builder $query) => $query
                    ->where('deskripsi', 'like', $term)
                    ->orWhereHas('pekerja', fn (Builder $query) => $query->where('name', 'like', $term))
                    ->orWhereHas('tugas', fn (Builder $query) => $query->where('judul_tugas', 'like', $term)));
            })
            ->with([
                'pekerja:id,name',
                'tugas:id,budidaya_id,ditugaskan_ke,judul_tugas',
                'tugas.budidaya:id,tanaman_id,nama_kegiatan',
                'tugas.budidaya.tanaman:id,pertanian_id,nama_tanaman,jenis',
                'tugas.budidaya.tanaman.pertanian:id,nama_pertanian',
                'divalidasiOleh:id,name',
            ])
            ->withCount('buktiPekerjaans')
            ->latest('tanggal_laporan');

        if ($withEvidence) {
            $query->with('buktiPekerjaans:id,laporan_id,nama_file');
        }

        return $query;
    }

    private function abortIfTidakDikelola(Request $request, LaporanPekerjaan $laporan): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertaniansForMandor($request)->contains(
                'id',
                $laporan->tugas?->budidaya?->tanaman?->pertanian_id
            ),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pertanians = $this->pertaniansForMandor($request);
        $filters = $this->validateFilters($request);
        if (filled($filters['pertanian_id'] ?? null)) {
            $this->abortIfPertanianTidakDikelola($pertanians, (int) $filters['pertanian_id']);
        }

        $query = $this->laporanQuery($pertanians, $filters);
        $jumlahPerStatus = (clone $query)
            ->reorder()
            ->select('status_validasi')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('status_validasi')
            ->pluck('jumlah', 'status_validasi');

        return view('mandor.laporan.index', [
            'laporans' => $query->paginate(10)->withQueryString(),
            'pertanians' => $pertanians,
            'filters' => $filters,
            'ringkasan' => [
                'total' => (int) $jumlahPerStatus->sum(),
                'menunggu' => (int) $jumlahPerStatus->get('menunggu', 0),
                'revisi' => (int) $jumlahPerStatus->get('revisi', 0),
                'disetujui' => (int) $jumlahPerStatus->get('disetujui', 0),
                'ditolak' => (int) $jumlahPerStatus->get('ditolak', 0),
            ],
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }

    public function show(Request $request, LaporanPekerjaan $laporan): View
    {
        $this->abortIfTidakDikelola($request, $laporan);

        return view('mandor.laporan.show', [
            'laporan' => $laporan->load([
                'pekerja',
                'buktiPekerjaans',
                'tugas.budidaya.tanaman.pertanian',
                'divalidasiOleh',
            ]),
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }

    public function update(Request $request, LaporanPekerjaan $laporan): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $laporan);
        abort_if($laporan->status_validasi !== 'menunggu', 409, 'Laporan ini sudah divalidasi.');

        $validated = $request->validate([
            'status_validasi' => ['required', Rule::in(['disetujui', 'ditolak', 'revisi'])],
            'catatan_validasi' => [
                'nullable',
                'string',
                'max:5000',
                'required_if:status_validasi,revisi,ditolak',
            ],
        ], [
            'catatan_validasi.required_if' => 'Catatan wajib diisi untuk permintaan revisi atau penolakan final.',
        ]);

        DB::transaction(function () use ($validated, $request, $laporan): void {
            $tugas = Tugas::query()->lockForUpdate()->findOrFail($laporan->tugas_id);
            abort_if($tugas->status === 'ditutup', 409, 'Tugas ini sudah ditutup.');

            $laporanTerkunci = LaporanPekerjaan::query()
                ->lockForUpdate()
                ->findOrFail($laporan->id);
            abort_if($laporanTerkunci->status_validasi !== 'menunggu', 409, 'Laporan ini sudah divalidasi.');

            $laporanTerkunci->update([
                'status_validasi' => $validated['status_validasi'],
                'catatan_validasi' => $validated['catatan_validasi'] ?? null,
                'divalidasi_oleh' => $request->user()->id,
                'tanggal_validasi' => now(),
            ]);

            if ($validated['status_validasi'] === 'disetujui') {
                $tugas->update([
                    'status' => 'selesai',
                    'selesai_pada' => $tugas->selesai_pada ?? $laporanTerkunci->created_at ?? now(),
                ]);
            } elseif ($validated['status_validasi'] === 'ditolak') {
                $tugas->update(['status' => 'ditutup', 'selesai_pada' => null]);

                Notifikasi::create([
                    'user_id' => $laporanTerkunci->pekerja_id,
                    'judul' => 'Tugas ditutup setelah penolakan laporan',
                    'pesan' => 'Laporan untuk tugas '.$tugas->judul_tugas.' ditolak final. Buka Laporan Saya untuk membaca catatan Mandor.',
                    'jenis' => 'laporan_ditolak',
                ]);
            }
        });

        $pesan = match ($validated['status_validasi']) {
            'disetujui' => 'Laporan diterima dan tugas ditandai selesai.',
            'revisi' => 'Catatan revisi berhasil dikirim kepada pekerja.',
            'ditolak' => 'Laporan ditolak secara final dan tugas ditutup. Buat tugas baru jika pekerjaan perlu diulang.',
        };

        return redirect()->route('mandor.laporan.index')
            ->with('success', $pesan);
    }

    public function pdf(Request $request): Response
    {
        abort_unless($request->user()->isMandor(), 403);

        $pertanians = $this->pertaniansForMandor($request);
        $filters = $this->validateFilters($request, requirePertanian: true);
        $pertanianId = (int) $filters['pertanian_id'];
        $this->abortIfPertanianTidakDikelola($pertanians, $pertanianId);
        $pertanian = $pertanians->firstWhere('id', $pertanianId);

        $laporans = $this->laporanQuery($pertanians, $filters, withEvidence: true)->get();
        $keanggotaanPerPekerja = Membership::query()
            ->where('pertanian_id', $pertanianId)
            ->whereIn('user_id', $laporans->pluck('pekerja_id')->unique())
            ->get(['user_id', 'status', 'no_hp'])
            ->keyBy('user_id');
        $baris = $laporans->map(function (LaporanPekerjaan $laporan) use ($keanggotaanPerPekerja): array {
            $keanggotaan = $keanggotaanPerPekerja->get($laporan->pekerja_id);

            return [
                'pekerja' => $laporan->pekerja?->name ?? '-',
                'no_hp' => $keanggotaan?->no_hp ?: '-',
                'status_pekerja' => $keanggotaan?->status === 'disetujui' ? 'Aktif' : 'Tidak aktif',
                'tugas' => $laporan->tugas?->judul_tugas ?? '-',
                'tanaman' => $laporan->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-',
                'jenis_tanaman' => $laporan->tugas?->budidaya?->tanaman?->jenis ?? '-',
                'kegiatan' => $laporan->tugas?->budidaya?->nama_kegiatan ?? '-',
                'tanggal' => $laporan->tanggal_laporan?->format('d/m/Y') ?? '-',
                'status_laporan' => LaporanPekerjaan::STATUS_VALIDASI[$laporan->status_validasi]
                    ?? $laporan->status_validasi,
                'deskripsi' => $laporan->deskripsi,
                'catatan' => $laporan->catatan_validasi ?: '-',
                'bukti' => $laporan->buktiPekerjaans->pluck('nama_file')->implode(', ') ?: '-',
            ];
        });

        $jumlahPekerjaAktif = Membership::query()
            ->where('pertanian_id', $pertanianId)
            ->where('status', 'disetujui')
            ->whereHas('user', fn (Builder $query) => $query->where('role', 'pekerja'))
            ->count();

        return Pdf::loadView('mandor.laporan.pdf', [
            'pertanian' => $pertanian,
            'periode' => ['dari' => $filters['dari'] ?? null, 'sampai' => $filters['sampai'] ?? null],
            'baris' => $baris,
            'jumlahLaporan' => $baris->count(),
            'jumlahPekerja' => $laporans->pluck('pekerja_id')->unique()->count(),
            'jumlahPekerjaAktif' => $jumlahPekerjaAktif,
        ])->setPaper('a4', 'landscape')
            ->download('catatan-kerja-'.str($pertanian->nama_pertanian)->slug().'-'.now()->format('Y-m-d').'.pdf');
    }
}
