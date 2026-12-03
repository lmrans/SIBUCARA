<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    /**
     * Batasi data keanggotaan yang dimuat ke pertanian milik Pemilik.
     */
    private function muatKeanggotaanAktif(User $pemilik): Closure
    {
        return fn ($query) => $query
            ->where('status', 'disetujui')
            ->whereHas('pertanian', fn ($q) => $q->where('pemilik_id', $pemilik->id))
            ->with('pertanian:id,nama_pertanian');
    }

    /**
     * Batasi pengguna yang dapat dilihat Pemilik ke akun sendiri dan anggota pertaniannya.
     */
    private function canManage(User $pemilik, User $pengguna): bool
    {
        return $pengguna->id === $pemilik->id
            || $pengguna->keanggotaan()
                ->where('status', 'disetujui')
                ->whereHas('pertanian', fn ($query) => $query->where('pemilik_id', $pemilik->id))
                ->exists();
    }

    public function index(Request $request): View
    {
        $pemilik = $request->user();
        abort_unless($pemilik->isPemilik(), 403);

        $penggunas = User::query()
            ->where(function ($query) use ($pemilik) {
                $query->where('id', $pemilik->id)
                    ->orWhereHas('keanggotaan', function ($q) use ($pemilik) {
                        $q->where('status', 'disetujui')
                            ->whereHas('pertanian', fn ($p) => $p->where('pemilik_id', $pemilik->id));
                    });
            })
            ->with(['keanggotaan' => $this->muatKeanggotaanAktif($pemilik)])
            ->orderBy('name')
            ->paginate(10);

        return view('pemilik.pengguna.index', ['penggunas' => $penggunas]);
    }

    public function show(Request $request, User $pengguna): View
    {
        $pemilik = $request->user();
        abort_unless($pemilik->isPemilik(), 403);
        abort_unless($this->canManage($pemilik, $pengguna), 404);

        $pengguna->load(['keanggotaan' => $this->muatKeanggotaanAktif($pemilik)]);

        return view('pemilik.pengguna.show', ['user' => $pengguna]);
    }
}
