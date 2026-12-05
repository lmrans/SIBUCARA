<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Notifikasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengajuanMandorController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        $pengajuans = Membership::query()
            ->where('status', 'menunggu')
            ->whereHas('user', fn ($q) => $q->where('role', 'mandor'))
            ->whereHas('pertanian', fn ($q) => $q->where('pemilik_id', $request->user()->id))
            ->with(['user', 'pertanian'])
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('pemilik.pengajuan-mandor.index', ['pengajuans' => $pengajuans]);
    }

    public function show(Request $request, Membership $pengajuanMandor): View
    {
        abort_unless($request->user()->isPemilik(), 403);
        abort_unless($pengajuanMandor->pertanian?->pemilik_id === $request->user()->id, 404);
        abort_unless($pengajuanMandor->user?->isMandor(), 404);

        if ($pengajuanMandor->dilihat_pemilik_pada === null) {
            $pengajuanMandor->dilihat_pemilik_pada = now();
            $pengajuanMandor->save();
        }

        return view('pemilik.pengajuan-mandor.show', [
            'pengajuan' => $pengajuanMandor->load(['user', 'pertanian']),
        ]);
    }

    public function update(Request $request, Membership $pengajuanMandor): RedirectResponse
    {
        abort_unless($request->user()->isPemilik(), 403);
        abort_unless($pengajuanMandor->pertanian?->pemilik_id === $request->user()->id, 404);
        abort_unless($pengajuanMandor->user?->isMandor(), 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
        ]);

        $statusSebelumnya = $pengajuanMandor->status;
        $namaPertanian = $pengajuanMandor->pertanian?->nama_pertanian ?? 'pertanian';
        $pemilikId = $request->user()->id;

        DB::transaction(function () use ($pengajuanMandor, $validated, $statusSebelumnya, $namaPertanian, $pemilikId): void {
            $pengajuanMandor->update([
                'status' => $validated['status'],
                'divalidasi_oleh' => $pemilikId,
                'tanggal_verifikasi' => now()->toDateString(),
            ]);

            if ($validated['status'] === 'disetujui' && $statusSebelumnya !== 'disetujui') {
                Notifikasi::create([
                    'user_id' => $pengajuanMandor->user_id,
                    'judul' => 'Pengajuan Mandor Disetujui',
                    'pesan' => 'Pengajuan Anda untuk bergabung ke pertanian '.$namaPertanian.' telah disetujui.',
                    'jenis' => 'pengajuan_mandor_disetujui',
                    'status_baca' => 'belum_dibaca',
                ]);
            }
        });

        return redirect()->route('pemilik.pengajuan-mandor.index')
            ->with('success', 'Pengajuan Mandor berhasil '.$validated['status'].'.');
    }
}
