<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Pertanian;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

trait AmbilPrakiraanCuaca
{
    /**
     * @return array<string, mixed>
     */
    protected function ambilPrakiraanCuaca(Pertanian $pertanian): array
    {
        $lokasi = trim((string) $pertanian->lokasi);
        $cacheKey = 'cuaca.pertanian.'.$pertanian->id.'.'.md5(Str::lower($lokasi));

        return Cache::remember($cacheKey, 600, function () use ($lokasi): array {
            $apiKey = config('services.openweathermap.key');

            if (! filled($apiKey)) {
                return $this->cuacaGalat('API key OpenWeatherMap belum dikonfigurasi.');
            }

            if ($lokasi === '') {
                return $this->cuacaGalat('Lokasi pertanian belum diisi.');
            }

            $titik = $this->titikLokasiDikenal($lokasi);

            if ($titik !== null) {
                return $this->ambilPrakiraanKoordinat($titik['lat'], $titik['lon'], $titik['label'], $apiKey);
            }

            try {
                $prakiraan = $this->ambilPrakiraanKota($lokasi, $apiKey);
            } catch (ConnectionException) {
                return $this->cuacaGalat('Informasi cuaca belum dapat ditampilkan.');
            }

            if ($prakiraan !== null) {
                return $prakiraan;
            }

            $koordinat = $this->cariKoordinat($lokasi, $apiKey);

            if ($koordinat === null) {
                return $this->cuacaGalat('Informasi cuaca belum dapat ditampilkan.');
            }

            return $this->ambilPrakiraanKoordinat($koordinat['lat'], $koordinat['lon'], $koordinat['label'], $apiKey);
        });
    }

    /**
     * @return array<string, mixed>|null
     */
    private function ambilPrakiraanKota(string $lokasi, string $apiKey): ?array
    {
        $response = $this->klienCuaca(config('services.openweathermap.base_url'))
            ->get('/forecast', [
                'q' => $lokasi,
                'appid' => $apiKey,
                'units' => 'metric',
            ]);

        if (! $response->successful()) {
            return null;
        }

        return $this->formatPrakiraan($response, $lokasi);
    }

    /**
     * @return array<string, mixed>
     */
    private function ambilPrakiraanKoordinat(float $lat, float $lon, string $label, string $apiKey): array
    {
        try {
            $response = $this->klienCuaca(config('services.openweathermap.base_url'))
                ->get('/forecast', [
                    'lat' => $lat,
                    'lon' => $lon,
                    'appid' => $apiKey,
                    'units' => 'metric',
                ]);
        } catch (ConnectionException) {
            return $this->cuacaGalat('Informasi cuaca belum dapat ditampilkan.');
        }

        if (! $response->successful()) {
            return $this->cuacaGalat('Informasi cuaca belum dapat ditampilkan.');
        }

        return $this->formatPrakiraan($response, $label);
    }

    /**
     * @return array{lat: float, lon: float, label: string}|null
     */
    private function cariKoordinat(string $lokasi, string $apiKey): ?array
    {
        try {
            $response = $this->klienCuaca(config('services.openweathermap.geocoding_url'))
                ->get('/direct', [
                    'q' => $lokasi,
                    'limit' => 1,
                    'appid' => $apiKey,
                ]);
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $hasil = collect($response->json())->first();

        if (! is_array($hasil) || ! isset($hasil['lat'], $hasil['lon'])) {
            return null;
        }

        $label = collect([$hasil['name'] ?? null, $hasil['state'] ?? null])
            ->filter()
            ->implode(', ');

        return [
            'lat' => (float) $hasil['lat'],
            'lon' => (float) $hasil['lon'],
            'label' => $label !== '' ? $label : $lokasi,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPrakiraan(Response $response, string $lokasi): array
    {
        $prakiraan = collect($response->json('list', []))
            ->take(15)
            ->map(fn (array $item): array => [
                'waktu' => $item['dt_txt'] ?? null,
                'suhu' => $item['main']['temp'] ?? null,
                'kelembapan' => $item['main']['humidity'] ?? null,
                'curah_hujan' => $item['rain']['3h'] ?? null,
                'kondisi' => $this->kondisiCuaca($item['weather'][0]['main'] ?? null),
            ])
            ->all();

        return [
            'status' => 'ok',
            'lokasi' => $lokasi,
            'prakiraan' => $prakiraan,
        ];
    }

    private function kondisiCuaca(?string $kondisi): ?string
    {
        return match ($kondisi) {
            'Clear' => 'Cerah',
            'Clouds' => 'Berawan',
            'Rain' => 'Hujan',
            'Drizzle' => 'Gerimis',
            'Thunderstorm' => 'Hujan Petir',
            'Snow' => 'Salju',
            'Mist', 'Fog', 'Haze', 'Smoke' => 'Berkabut',
            default => null,
        };
    }

    /**
     * @return array{lat: float, lon: float, label: string}|null
     */
    private function titikLokasiDikenal(string $lokasi): ?array
    {
        $daftarLokasi = config('cuaca.lokasi', []);
        $kunci = $this->normalisasiLokasi($lokasi);

        if (isset($daftarLokasi[$kunci])) {
            return $this->formatTitik($daftarLokasi[$kunci]);
        }

        $bagianPertama = $this->normalisasiLokasi(Str::before($lokasi, ','));

        if ($bagianPertama !== $kunci && isset($daftarLokasi[$bagianPertama])) {
            return $this->formatTitik($daftarLokasi[$bagianPertama]);
        }

        return null;
    }

    private function normalisasiLokasi(string $lokasi): string
    {
        $lokasi = preg_replace('/\b(kabupaten|kab|kota|provinsi|prov)\b\.?/i', ' ', $lokasi);
        $lokasi = preg_replace('/[^a-z0-9]+/i', ' ', (string) $lokasi);

        return Str::lower(Str::squish((string) $lokasi));
    }

    /**
     * @param  array{lat: float|int|string, lon: float|int|string, label: string}  $titik
     * @return array{lat: float, lon: float, label: string}
     */
    private function formatTitik(array $titik): array
    {
        return [
            'lat' => (float) $titik['lat'],
            'lon' => (float) $titik['lon'],
            'label' => $titik['label'],
        ];
    }

    private function klienCuaca(string $baseUrl): PendingRequest
    {
        return Http::baseUrl($baseUrl)
            ->connectTimeout(3)
            ->timeout(5)
            ->retry(2, 200, function (Throwable $exception): bool {
                return $exception instanceof ConnectionException
                    || ($exception instanceof RequestException
                        && ($exception->response->serverError() || $exception->response->status() === 429));
            }, throw: false);
    }

    /**
     * @return array{status: string, pesan: string, prakiraan: array<int, mixed>}
     */
    private function cuacaGalat(string $pesan): array
    {
        return [
            'status' => 'error',
            'pesan' => $pesan,
            'prakiraan' => [],
        ];
    }
}
