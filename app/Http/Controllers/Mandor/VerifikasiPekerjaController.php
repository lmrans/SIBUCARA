<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class VerifikasiPekerjaController extends Controller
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

    private function abortIfTidakBisaDiverifikasi(Request $request, Membership $pengajuan): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $pengajuan->user?->isPekerja()
                && $pengajuan->status === 'menunggu'
                && $this->pertanianIds($request)->contains($pengajuan->pertanian_id),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pengajuans = Membership::query()
            ->where('status', 'menunggu')
            ->whereIn('pertanian_id', $this->pertanianIds($request))
            ->whereHas('user', fn ($q) => $q->where('role', 'pekerja'))
            ->with(['user', 'pertanian'])
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('mandor.verifikasi-pekerja.index', ['pengajuans' => $pengajuans]);
    }

    public function show(Request $request, Membership $verifikasiPekerja): View
    {
        $this->abortIfTidakBisaDiverifikasi($request, $verifikasiPekerja);

        return view('mandor.verifikasi-pekerja.show', [
            'pengajuan' => $verifikasiPekerja->load(['user', 'pertanian', 'divalidasiOleh']),
        ]);
    }

    public function update(Request $request, Membership $verifikasiPekerja): RedirectResponse
    {
        $this->abortIfTidakBisaDiverifikasi($request, $verifikasiPekerja);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
        ]);

        $verifikasiPekerja->update([
            'status' => $validated['status'],
            'divalidasi_oleh' => $request->user()->id,
            'tanggal_verifikasi' => now(),
        ]);

        return redirect()->route('mandor.verifikasi-pekerja.index')
            ->with('success', 'Pengajuan pekerja berhasil diverifikasi.');
    }
}
