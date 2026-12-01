<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\LaporanPekerjaan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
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

    private function abortIfTidakDikelola(Request $request, LaporanPekerjaan $laporan): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertanianIds($request)->contains($laporan->tugas?->budidaya?->tanaman?->pertanian_id),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $laporans = LaporanPekerjaan::query()
            ->whereHas('tugas.budidaya.tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with(['pekerja', 'tugas.budidaya.tanaman.pertanian'])
            ->latest('tanggal_laporan')
            ->paginate(10);

        return view('mandor.laporan.index', [
            'laporans' => $laporans,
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
            'opsiValidasi' => Arr::except(LaporanPekerjaan::STATUS_VALIDASI, ['menunggu']),
        ]);
    }

    public function update(Request $request, LaporanPekerjaan $laporan): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $laporan);
        abort_if($laporan->status_validasi !== 'menunggu', 409, 'Laporan ini sudah divalidasi.');

        $validated = $request->validate([
            'status_validasi' => ['required', Rule::in(['disetujui', 'ditolak', 'revisi'])],
            'catatan_validasi' => ['nullable', 'string'],
        ]);

        $laporan->update([
            'status_validasi' => $validated['status_validasi'],
            'catatan_validasi' => $validated['catatan_validasi'] ?? null,
            'divalidasi_oleh' => $request->user()->id,
            'tanggal_validasi' => now(),
        ]);

        return redirect()->route('mandor.laporan.index')
            ->with('success', 'Hasil pekerjaan berhasil divalidasi.');
    }
}
