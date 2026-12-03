<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Concerns\AmbilPrakiraanCuaca;
use App\Http\Controllers\Controller;
use App\Models\KegiatanBudidaya;
use App\Models\Membership;
use App\Models\Panen;
use App\Models\Penjualan;
use App\Models\Pertanian;
use App\Models\Stok;
use App\Models\TransaksiKeuangan;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    use AmbilPrakiraanCuaca;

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

        if ($pertanianIds->isEmpty()) {
            return view('dashboard.mandor.belum-bergabung', [
                'pengajuanTerbaru' => $request->user()->keanggotaan()
                    ->with('pertanian:id,nama_pertanian,lokasi')
                    ->latest('tanggal_pengajuan')
                    ->latest('id')
                    ->first(),
                'statuses' => Membership::STATUSES,
            ]);
        }

        $ringkasan = [
            'kegiatan' => KegiatanBudidaya::query()
                ->whereHas('tanaman', fn ($q) => $q->whereIn('pertanian_id', $pertanianIds))
                ->count(),
            'tugas' => Tugas::query()
                ->whereHas('budidaya.tanaman', fn ($q) => $q->whereIn('pertanian_id', $pertanianIds))
                ->count(),
            'stok' => Stok::query()
                ->whereIn('pertanian_id', $pertanianIds)
                ->count(),
            'panen' => Panen::query()
                ->whereHas('tanaman', fn ($q) => $q->whereIn('pertanian_id', $pertanianIds))
                ->count(),
            'penjualan' => Penjualan::query()
                ->whereHas('panen.tanaman', fn ($q) => $q->whereIn('pertanian_id', $pertanianIds))
                ->count(),
            'pemasukan' => (float) TransaksiKeuangan::query()
                ->whereIn('pertanian_id', $pertanianIds)
                ->where('jenis', 'pemasukan')
                ->sum('jumlah'),
            'pengeluaran' => (float) TransaksiKeuangan::query()
                ->whereIn('pertanian_id', $pertanianIds)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah'),
        ];

        $pertanianCuaca = Pertanian::query()
            ->whereIn('id', $pertanianIds)
            ->whereNotNull('lokasi')
            ->orderBy('nama_pertanian')
            ->first();

        $cuaca = $pertanianCuaca
            ? $this->ambilPrakiraanCuaca($pertanianCuaca)
            : [
                'status' => 'error',
                'pesan' => 'Belum ada pertanian dengan lokasi yang dapat digunakan.',
                'prakiraan' => [],
            ];

        return view('dashboard.mandor.index', [
            'ringkasan' => $ringkasan,
            'cuaca' => $cuaca,
        ]);
    }
}
