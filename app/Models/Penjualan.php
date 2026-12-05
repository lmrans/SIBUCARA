<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'panen_id',
        'tanggal_penjualan',
        'pembeli',
        'jumlah',
        'harga_satuan',
        'total_harga',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penjualan' => 'date',
            'jumlah' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function panen(): BelongsTo
    {
        return $this->belongsTo(Panen::class, 'panen_id');
    }

    public function transaksiKeuangans(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'penjualan_id');
    }

    /** @param array{search?: ?string, bulan?: ?string} $filters */
    public function scopeFilter(Builder $query, array $filters): void
    {
        if (filled($filters['search'] ?? null)) {
            $term = '%'.$filters['search'].'%';
            $query->where(fn (Builder $query) => $query
                ->where('pembeli', 'like', $term)
                ->orWhereHas('panen.tanaman', fn (Builder $query) => $query->where('nama_tanaman', 'like', $term)));
        }

        if (filled($filters['bulan'] ?? null)) {
            $awalBulan = Carbon::parse($filters['bulan'].'-01');
            $query->whereBetween('tanggal_penjualan', [
                $awalBulan->toDateString(),
                $awalBulan->copy()->endOfMonth()->format('Y-m-d H:i:s.u'),
            ]);
        }
    }
}
