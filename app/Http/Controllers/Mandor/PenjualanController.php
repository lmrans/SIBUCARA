<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PenjualanController extends Controller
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

        $penjualans = Penjualan::query()
            ->whereHas('panen.tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with('panen.tanaman.pertanian')
            ->latest('tanggal_penjualan')
            ->paginate(10);

        return view('mandor.penjualan.index', ['penjualans' => $penjualans]);
    }

    public function show(Request $request, Penjualan $penjualan): View
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertanianIds($request)->contains($penjualan->panen?->tanaman?->pertanian_id),
            404
        );

        return view('mandor.penjualan.show', [
            'penjualan' => $penjualan->load('panen.tanaman.pertanian'),
        ]);
    }
}
