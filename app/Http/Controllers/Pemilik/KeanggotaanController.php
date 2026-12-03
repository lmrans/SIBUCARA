<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KeanggotaanController extends Controller
{
    public function destroy(Request $request, Membership $keanggotaan): RedirectResponse
    {
        abort_unless($request->user()->isPemilik(), 403);
        abort_unless($keanggotaan->pertanian?->pemilik_id === $request->user()->id, 404);
        abort_unless($keanggotaan->status === 'disetujui', 409, 'Hanya keanggotaan aktif yang dapat diputus.');

        $keanggotaan->update([
            'status' => 'diputus',
            'divalidasi_oleh' => $request->user()->id,
            'tanggal_verifikasi' => now()->toDateString(),
        ]);

        return redirect()->route('pemilik.pengguna.index')
            ->with('success', 'Kontrak keanggotaan berhasil diputus. Akun pengguna tetap aktif.');
    }
}
