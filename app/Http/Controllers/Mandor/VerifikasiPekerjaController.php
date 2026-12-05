<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
            'genders' => Membership::GENDERS,
        ]);
    }

    public function update(Request $request, Membership $verifikasiPekerja): RedirectResponse
    {
        $this->abortIfTidakBisaDiverifikasi($request, $verifikasiPekerja);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
        ]);

        $judul = $validated['status'] === 'disetujui'
            ? 'Lamaran Pekerja Disetujui'
            : 'Lamaran Pekerja Ditolak';
        $mandorId = $request->user()->id;

        DB::transaction(function () use ($verifikasiPekerja, $validated, $mandorId, $judul): void {
            $pertanian = Pertanian::query()
                ->lockForUpdate()
                ->findOrFail($verifikasiPekerja->pertanian_id);

            if ($validated['status'] === 'disetujui' && $pertanian->kuota_pekerja !== null) {
                $pekerjaAktif = Membership::query()
                    ->where('pertanian_id', $pertanian->id)
                    ->where('status', 'disetujui')
                    ->whereHas('user', fn ($query) => $query->where('role', 'pekerja'))
                    ->count();

                if ($pekerjaAktif >= $pertanian->kuota_pekerja) {
                    throw ValidationException::withMessages([
                        'status' => 'Kuota pekerja pertanian ini sudah penuh.',
                    ]);
                }
            }

            $verifikasiPekerja->update([
                'status' => $validated['status'],
                'divalidasi_oleh' => $mandorId,
                'tanggal_verifikasi' => now(),
            ]);

            Notifikasi::create([
                'user_id' => $verifikasiPekerja->user_id,
                'judul' => $judul,
                'pesan' => 'Lamaran Anda untuk bergabung ke pertanian '.$pertanian->nama_pertanian.' telah '.$validated['status'].'.',
                'jenis' => 'pengajuan_pekerja_'.$validated['status'],
                'status_baca' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('mandor.verifikasi-pekerja.index')
            ->with('success', 'Pengajuan pekerja berhasil diverifikasi.');
    }
}
