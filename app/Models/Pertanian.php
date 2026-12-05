<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertanian extends Model
{
    use HasFactory;

    public const DEFAULT_SATUAN_LUAS = 'hektar';

    /**
     * Satuan luas yang didukung beserta faktor konversinya ke meter persegi.
     *
     * @var array<string, array{label: string, simbol: string, faktor_meter_persegi: int}>
     */
    public const SATUAN_LUAS = [
        'hektar' => [
            'label' => 'Hektar',
            'simbol' => 'ha',
            'faktor_meter_persegi' => 10000,
        ],
        'meter_persegi' => [
            'label' => 'Meter persegi',
            'simbol' => 'm²',
            'faktor_meter_persegi' => 1,
        ],
        'dekameter_persegi' => [
            'label' => 'Dekameter persegi',
            'simbol' => 'dam²',
            'faktor_meter_persegi' => 100,
        ],
    ];

    protected $fillable = [
        'pemilik_id',
        'nama_pertanian',
        'lokasi',
        'luas_lahan',
        'satuan_luas',
        'deskripsi',
        'menerima_mandor',
        'menerima_pekerja',
        'kuota_pekerja',
        'usia_pekerja_min',
        'usia_pekerja_max',
    ];

    protected function casts(): array
    {
        return [
            'luas_lahan' => 'decimal:2',
            'menerima_mandor' => 'boolean',
            'menerima_pekerja' => 'boolean',
            'kuota_pekerja' => 'integer',
            'usia_pekerja_min' => 'integer',
            'usia_pekerja_max' => 'integer',
        ];
    }

    /**
     * @return array{label: string, simbol: string, faktor_meter_persegi: int}
     */
    public function satuanLuas(): array
    {
        return self::SATUAN_LUAS[$this->satuan_luas] ?? self::SATUAN_LUAS[self::DEFAULT_SATUAN_LUAS];
    }

    public function luasLahanMeterPersegi(): float
    {
        return (float) $this->luas_lahan * $this->satuanLuas()['faktor_meter_persegi'];
    }

    public function luasLahanTerformat(): string
    {
        return number_format((float) $this->luas_lahan, 2, ',', '.').' '.$this->satuanLuas()['simbol'];
    }

    /**
     * Padanan luas lahan dalam setiap satuan yang didukung.
     *
     * @return array<string, string>
     */
    public function padananLuasLahan(): array
    {
        $meterPersegi = $this->luasLahanMeterPersegi();

        return array_map(
            fn (array $satuan): string => number_format(
                $meterPersegi / $satuan['faktor_meter_persegi'],
                2,
                ',',
                '.'
            ).' '.$satuan['simbol'],
            self::SATUAN_LUAS
        );
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class, 'pertanian_id');
    }

    public function tanamen(): HasMany
    {
        return $this->hasMany(Tanaman::class, 'pertanian_id');
    }

    public function lahans(): HasMany
    {
        return $this->hasMany(Lahan::class, 'pertanian_id');
    }

    public function stoks(): HasMany
    {
        return $this->hasMany(Stok::class, 'pertanian_id');
    }

    public function transaksiKeuangans(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'pertanian_id');
    }
}
