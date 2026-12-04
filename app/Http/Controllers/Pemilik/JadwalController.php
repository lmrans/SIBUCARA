<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\JadwalPekerjaan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    private function abortIfNotOwned(Request $request, JadwalPekerjaan $jadwal): void
    {
        abort_unless($request->user()->isPemilik(), 403);
        abort_unless(
            $jadwal->tugas?->budidaya?->tanaman?->pertanian?->pemilik_id === $request->user()->id,
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        $jadwals = JadwalPekerjaan::query()
            ->whereHas('tugas.budidaya.tanaman.pertanian', fn ($q) => $q->where('pemilik_id', $request->user()->id))
            ->with('tugas.budidaya.tanaman.pertanian')
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->paginate(10);

        return view('pemilik.jadwal.index', ['jadwals' => $jadwals]);
    }

    public function show(Request $request, JadwalPekerjaan $jadwal): View
    {
        $this->abortIfNotOwned($request, $jadwal);

        return view('pemilik.jadwal.show', [
            'jadwal' => $jadwal->load('tugas.budidaya.tanaman.pertanian'),
        ]);
    }
}
