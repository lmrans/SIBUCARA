<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tanaman extends Model
{
    use HasFactory;

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
    ];

    /**
     * @var array<string, string>
     */
    public const GROWTH_STAGES = [
        'bibit' => 'Bibit',
        'vegetatif' => 'Vegetatif',
        'berbunga' => 'Berbunga',
        'berbuah' => 'Berbuah',
        'panen' => 'Panen',
    ];

    protected $table = 'tanamen';

    protected $fillable = [
        'pertanian_id',
        'lahan_id',
        'nama_tanaman',
        'jenis',
        'jumlah',
        'tanggal_tanam',
        'status',
        'foto',
        'tahap_pertumbuhan',
        'kondisi_tanaman',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tanam' => 'date',
        ];
    }

    public function pertanian(): BelongsTo
    {
        return $this->belongsTo(Pertanian::class, 'pertanian_id');
    }

    public function lahan(): BelongsTo
    {
        return $this->belongsTo(Lahan::class, 'lahan_id');
    }

    public function kegiatanBudidayas(): HasMany
    {
        return $this->hasMany(KegiatanBudidaya::class, 'tanaman_id');
    }

    public function panens(): HasMany
    {
        return $this->hasMany(Panen::class, 'tanaman_id');
    }

    public function umurDalamHari(): ?int
    {
        if ($this->tanggal_tanam === null || $this->tanggal_tanam->isFuture()) {
            return null;
        }

        return (int) $this->tanggal_tanam->diffInDays(today());
    }
}
