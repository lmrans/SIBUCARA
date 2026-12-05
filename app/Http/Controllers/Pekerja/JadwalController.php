<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\JadwalPekerjaan;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * @return Builder<JadwalPekerjaan>
     */
    private function jadwalSaya(Request $request): Builder
    {
        return JadwalPekerjaan::query()
            ->whereHas('tugas', fn ($query) => $query
                ->where('ditugaskan_ke', $request->user()->id)
                ->whereIn('status', ['terjadwal', 'berlangsung'])
                ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($memberQuery) => $memberQuery
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'disetujui')));
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.jadwal.index', [
            'jadwals' => $this->jadwalSaya($request)
                ->with('tugas.budidaya.tanaman')
                ->orderBy('tanggal')
                ->orderBy('waktu_mulai')
                ->paginate(10),
        ]);
    }

    public function show(Request $request, JadwalPekerjaan $jadwal): View
    {
        abort_unless($request->user()->isPekerja(), 403);
        abort_unless($this->jadwalSaya($request)->whereKey($jadwal->id)->exists(), 404);

        return view('pekerja.jadwal.show', [
            'jadwal' => $jadwal->load('tugas.budidaya.tanaman'),
        ]);
    }
}
