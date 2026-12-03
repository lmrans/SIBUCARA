<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Concerns\AmbilPrakiraanCuaca;
use App\Http\Controllers\Controller;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CuacaController extends Controller
{
    use AmbilPrakiraanCuaca;

    private function pertanianDipilih(Request $request): ?Pertanian
    {
        if ($request->filled('pertanian_id')) {
            $pertanian = Pertanian::findOrFail($request->integer('pertanian_id'));
            abort_unless($pertanian->pemilik_id === $request->user()->id, 404);

            return $pertanian;
        }

        return Pertanian::where('pemilik_id', $request->user()->id)
            ->whereNotNull('lokasi')
            ->orderBy('nama_pertanian')
            ->first();
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        $pertanians = Pertanian::where('pemilik_id', $request->user()->id)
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

        return view('pemilik.cuaca.index', [
            'pertanians' => $pertanians,
            'pertanianDipilih' => $pertanian,
            'cuaca' => $cuaca,
        ]);
    }
}
