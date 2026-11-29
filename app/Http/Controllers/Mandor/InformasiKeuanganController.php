<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\TransaksiKeuangan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class InformasiKeuanganController extends Controller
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

        $pertanianIds = $this->pertanianIds($request);

        $pemasukan = (float) TransaksiKeuangan::query()
            ->whereIn('pertanian_id', $pertanianIds)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');
        $pengeluaran = (float) TransaksiKeuangan::query()
            ->whereIn('pertanian_id', $pertanianIds)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $transaksis = TransaksiKeuangan::query()
            ->whereIn('pertanian_id', $pertanianIds)
            ->with('pertanian')
            ->latest('tanggal_transaksi')
            ->paginate(10);

        return view('mandor.informasi-keuangan.index', [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'transaksis' => $transaksis,
        ]);
    }
}
