<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lahan extends Model
{
    protected $fillable = [
        'pertanian_id',
        'kode_lahan',
    ];

    public function pertanian(): BelongsTo
    {
        return $this->belongsTo(Pertanian::class, 'pertanian_id');
    }

    public function tanamen(): HasMany
    {
        return $this->hasMany(Tanaman::class, 'lahan_id');
    }
}
