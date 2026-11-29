<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MonitoringController extends Controller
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

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $query = Tugas::query()
            ->whereHas('budidaya.tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)));

        $ringkasan = [
            'semua' => (clone $query)->count(),
            'terjadwal' => (clone $query)->where('status', 'terjadwal')->count(),
            'berlangsung' => (clone $query)->where('status', 'berlangsung')->count(),
            'selesai' => (clone $query)->where('status', 'selesai')->count(),
        ];

        $tugas = $query
            ->with(['budidaya.tanaman.pertanian', 'ditugaskanKe', 'jadwalPekerjaans', 'laporanPekerjaans'])
            ->latest()
            ->paginate(10);

        return view('mandor.monitoring.index', [
            'ringkasan' => $ringkasan,
            'tugas' => $tugas,
        ]);
    }
}
