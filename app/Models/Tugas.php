<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Tugas extends Model
{
    use HasFactory;

    /**
     * @var array<string, string>
     */
    public const PRIORITAS = [
        'rendah' => 'Rendah',
        'sedang' => 'Sedang',
        'tinggi' => 'Tinggi',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        'terjadwal' => 'Terjadwal',
        'berlangsung' => 'Berlangsung',
        'selesai' => 'Selesai',
        'ditutup' => 'Ditutup',
    ];

    protected $fillable = [
        'budidaya_id',
        'dibuat_oleh',
        'ditugaskan_ke',
        'judul_tugas',
        'deskripsi',
        'prioritas',
        'status',
        'selesai_pada',
    ];

    protected function casts(): array
    {
        return [
            'selesai_pada' => 'datetime',
        ];
    }

    public function budidaya(): BelongsTo
    {
        return $this->belongsTo(KegiatanBudidaya::class, 'budidaya_id');
    }

    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function ditugaskanKe(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditugaskan_ke');
    }

    public function jadwalPekerjaans(): HasMany
    {
        return $this->hasMany(JadwalPekerjaan::class, 'tugas_id');
    }

    public function laporanPekerjaans(): HasMany
    {
        return $this->hasMany(LaporanPekerjaan::class, 'tugas_id');
    }

    public function batasWaktuPenyelesaian(): ?Carbon
    {
        $jadwalTerakhir = $this->jadwalPekerjaans
            ->filter(fn (JadwalPekerjaan $jadwal): bool => $jadwal->tanggal !== null)
            ->sortBy(fn (JadwalPekerjaan $jadwal): string => $jadwal->tanggal->format('Y-m-d').' '.($jadwal->waktu_selesai ?: '23:59:59'))
            ->last();

        if (! $jadwalTerakhir) {
            return null;
        }

        $batasWaktu = $jadwalTerakhir->tanggal->copy();
        if (! $jadwalTerakhir->waktu_selesai) {
            return $batasWaktu->endOfDay();
        }

        [$jam, $menit, $detik] = array_pad(explode(':', $jadwalTerakhir->waktu_selesai), 3, '0');

        return $batasWaktu->setTime((int) $jam, (int) $menit, (int) $detik);
    }

    public function isSelesaiTerlambat(): bool
    {
        $batasWaktu = $this->batasWaktuPenyelesaian();

        return $this->status === 'selesai'
            && $this->selesai_pada !== null
            && $batasWaktu !== null
            && $this->selesai_pada->greaterThan($batasWaktu);
    }

    public function isSelesaiTepatWaktu(): bool
    {
        $batasWaktu = $this->batasWaktuPenyelesaian();

        return $this->status === 'selesai'
            && $this->selesai_pada !== null
            && $batasWaktu !== null
            && $this->selesai_pada->lessThanOrEqualTo($batasWaktu);
    }
}
