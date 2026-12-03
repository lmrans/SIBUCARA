<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AmbilPrakiraanCuaca;
use App\Models\Pertanian;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    use AmbilPrakiraanCuaca;

    public function __invoke(): View
    {
        $pertanians = Pertanian::query()
            ->withCount([
                'memberships as anggota_terdaftar_count' => fn ($query) => $query->where('status', 'disetujui'),
            ])
            ->latest()
            ->limit(4)
            ->get(['id', 'nama_pertanian', 'lokasi', 'luas_lahan', 'satuan_luas', 'deskripsi']);

        $totalLuasMeterPersegi = Pertanian::query()
            ->get(['luas_lahan', 'satuan_luas'])
            ->sum(fn (Pertanian $pertanian): float => $pertanian->luasLahanMeterPersegi());

        $pertanianCuaca = Pertanian::query()
            ->whereNotNull('lokasi')
            ->where('lokasi', '!=', '')
            ->latest()
            ->first(['id', 'nama_pertanian', 'lokasi']);

        $cuaca = $pertanianCuaca
            ? $this->ambilPrakiraanCuaca($pertanianCuaca)
            : [
                'status' => 'error',
                'pesan' => 'Belum ada lahan dengan lokasi yang dapat digunakan untuk prakiraan cuaca.',
                'prakiraan' => [],
            ];

        if (($cuaca['status'] ?? 'error') !== 'ok') {
            $cuaca['pesan'] = $pertanianCuaca
                ? 'Prakiraan cuaca belum tersedia untuk lokasi lahan saat ini.'
                : 'Belum ada lahan dengan lokasi yang dapat digunakan untuk prakiraan cuaca.';
        }

        return view('welcome', [
            'pertanians' => $pertanians,
            'statistik' => [
                'jumlah_lahan' => Pertanian::count(),
                'total_luas_hektar' => $totalLuasMeterPersegi / 10000,
            ],
            'cuaca' => $cuaca,
            'cuacaHarian' => $this->ringkasanCuacaHarian($cuaca),
        ]);
    }

    /**
     * @param  array<string, mixed>  $cuaca
     * @return array<int, array{tanggal: string, label: string, suhu: int|null, ikon: string}>
     */
    private function ringkasanCuacaHarian(array $cuaca): array
    {
        if (($cuaca['status'] ?? 'error') !== 'ok') {
            return [];
        }

        return collect($cuaca['prakiraan'] ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['waktu'] ?? null))
            ->map(function (array $item): array {
                $waktu = CarbonImmutable::parse($item['waktu'], 'UTC')->setTimezone('Asia/Makassar');

                return [
                    'tanggal' => $waktu->toDateString(),
                    'label' => $waktu->locale('id')->isoFormat('ddd'),
                    'suhu' => isset($item['suhu']) ? (int) round((float) $item['suhu']) : null,
                    'ikon' => $this->ikonCuaca(
                        $item['kondisi'] ?? null,
                        isset($item['curah_hujan']) ? (float) $item['curah_hujan'] : null,
                    ),
                ];
            })
            ->groupBy('tanggal')
            ->take(3)
            ->map(fn (Collection $items): array => $items->first())
            ->values()
            ->all();
    }

    private function ikonCuaca(?string $kondisi, ?float $curahHujan): string
    {
        return match (Str::lower((string) $kondisi)) {
            'cerah' => 'fa-sun',
            'berawan' => 'fa-cloud-sun',
            'hujan', 'gerimis' => 'fa-cloud-rain',
            'hujan petir' => 'fa-cloud-bolt',
            'berkabut' => 'fa-smog',
            default => ($curahHujan ?? 0) > 0 ? 'fa-cloud-rain' : 'fa-cloud-sun',
        };
    }
}
