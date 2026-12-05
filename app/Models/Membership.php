<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    use HasFactory;

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'diputus' => 'Diputus',
    ];

    /**
     * @var array<string, string>
     */
    public const GENDERS = [
        'laki_laki' => 'Laki-laki',
        'perempuan' => 'Perempuan',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'pertanian_id',
        'user_id',
        'gender',
        'usia',
        'no_hp',
        'foto',
        'riwayat_pendidikan',
        'cv',
        'pengalaman_kerja',
        'alamat',
        'divalidasi_oleh',
        'status',
        'tanggal_pengajuan',
        'tanggal_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_verifikasi' => 'date',
            'dilihat_pemilik_pada' => 'datetime',
            'usia' => 'integer',
        ];
    }

    public function pertanian(): BelongsTo
    {
        return $this->belongsTo(Pertanian::class, 'pertanian_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function divalidasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'divalidasi_oleh');
    }
}
