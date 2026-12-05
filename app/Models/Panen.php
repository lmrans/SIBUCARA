<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Panen extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanaman_id',
        'tanggal_panen',
        'jumlah',
        'satuan',
        'kualitas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date',
            'jumlah' => 'decimal:2',
        ];
    }

    public function tanaman(): BelongsTo
    {
        return $this->belongsTo(Tanaman::class, 'tanaman_id');
    }

    public function penjualans(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'panen_id');
    }

    public function jumlahTerjualTerkunci(?Penjualan $penjualan = null): float
    {
        return (float) $this->penjualans()
            ->when($penjualan, fn ($query) => $query->whereKeyNot($penjualan->id))
            ->lockForUpdate()
            ->sum('jumlah');
    }

    /** @param array<string, mixed> $data */
    public function perbaruiHasilPanen(array $data): void
    {
        DB::transaction(function () use ($data): void {
            $panen = self::query()->lockForUpdate()->findOrFail($this->id);
            $terjual = $panen->jumlahTerjualTerkunci();

            if ($terjual > 0) {
                if ($data['satuan'] !== $panen->satuan || (int) $data['tanaman_id'] !== $panen->tanaman_id) {
                    throw ValidationException::withMessages([
                        'satuan' => 'Satuan dan tanaman tidak dapat diubah setelah hasil panen terjual.',
                    ]);
                }

                if ((float) $data['jumlah'] < round($terjual, 2)) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Jumlah panen tidak boleh kurang dari jumlah yang sudah terjual.',
                    ]);
                }
            }

            $panen->update($data);
        }, attempts: 5);
    }

    public function hapusJikaBelumTerjual(): void
    {
        DB::transaction(function (): void {
            $panen = self::query()->lockForUpdate()->findOrFail($this->id);

            if ($panen->penjualans()->lockForUpdate()->first(['id']) !== null) {
                throw ValidationException::withMessages([
                    'panen_id' => 'Panen tidak dapat dihapus selama masih memiliki penjualan.',
                ]);
            }

            $panen->delete();
        }, attempts: 5);
    }
}
