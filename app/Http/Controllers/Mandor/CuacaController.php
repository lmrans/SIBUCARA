<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Concerns\AmbilPrakiraanCuaca;
use App\Http\Controllers\Controller;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CuacaController extends Controller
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

    private function pertanianDipilih(Request $request): ?Pertanian
    {
        $pertanianIds = $this->pertanianIds($request);

        if ($request->filled('pertanian_id')) {
            $pertanian = Pertanian::findOrFail($request->integer('pertanian_id'));
            abort_unless($pertanianIds->contains($pertanian->id), 404);

            return $pertanian;
        }

        return Pertanian::query()
            ->whereIn('id', $pertanianIds)
            ->whereNotNull('lokasi')
            ->orderBy('nama_pertanian')
            ->first();
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pertanianIds = $this->pertanianIds($request);

        $pertanians = Pertanian::query()
            ->whereIn('id', $pertanianIds)
            ->orderBy('nama_pertanian')
            ->get(['id', 'nama_pertanian']);
        $pertanian = $this->pertanianDipilih($request);

        $cuaca = $pertanian
            ? $this->ambilPrakiraanCuaca($pertanian)
            : [
                'status' => 'error',
                'pesan' => 'Belum ada pertanian dengan lokasi yang dapat digunakan.',
                'prakiraan' => [],
            ];

        return view('mandor.cuaca.index', [
            'pertanians' => $pertanians,
            'pertanianDipilih' => $pertanian,
            'cuaca' => $cuaca,
        ]);
    }
}
