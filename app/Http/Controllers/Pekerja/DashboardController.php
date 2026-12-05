<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\JadwalPekerjaan;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Pertanian;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        $userId = $request->user()->id;

        $sudahBergabung = Membership::query()
            ->where('user_id', $userId)
            ->where('status', 'disetujui')
            ->exists();

        $lahanTersedia = $sudahBergabung
            ? collect()
            : Pertanian::query()
                ->where('menerima_pekerja', true)
                ->whereDoesntHave('memberships', fn ($query) => $query
                    ->where('user_id', $userId)
                    ->whereIn('status', ['menunggu', 'disetujui']))
                ->withCount([
                    'memberships as anggota_count' => fn ($query) => $query->where('status', 'disetujui'),
                    'memberships as pekerja_aktif_count' => fn ($query) => $query
                        ->where('status', 'disetujui')
                        ->whereHas('user', fn ($query) => $query->where('role', 'pekerja')),
                ])
                ->orderBy('nama_pertanian')
                ->get([
                    'id',
                    'nama_pertanian',
                    'lokasi',
                    'luas_lahan',
                    'satuan_luas',
                    'deskripsi',
                    'kuota_pekerja',
                    'usia_pekerja_min',
                    'usia_pekerja_max',
                ])
                ->filter(fn (Pertanian $pertanian): bool => $pertanian->kuota_pekerja === null
                    || $pertanian->pekerja_aktif_count < $pertanian->kuota_pekerja)
                ->take(6)
                ->values();

        $tugasQuery = Tugas::query()
            ->where('ditugaskan_ke', $userId)
            ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                ->where('user_id', $userId)
                ->where('status', 'disetujui'));

        $jadwals = JadwalPekerjaan::query()
            ->whereHas('tugas', fn ($query) => $query
                ->where('ditugaskan_ke', $userId)
                ->whereIn('status', ['terjadwal', 'berlangsung'])
                ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($memberQuery) => $memberQuery
                    ->where('user_id', $userId)
                    ->where('status', 'disetujui')))
            ->with('tugas.budidaya.tanaman')
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->take(5)
            ->get();

        return view('dashboard.pekerja.index', [
            'tugasAktif' => (clone $tugasQuery)->whereIn('status', ['terjadwal', 'berlangsung'])->count(),
            'tugasSelesai' => (clone $tugasQuery)->where('status', 'selesai')->count(),
            'laporanPerluTindakLanjut' => LaporanPekerjaan::query()
                ->where('pekerja_id', $userId)
                ->where('status_validasi', 'revisi')
                ->count(),
            'notifikasiBelumDibaca' => Notifikasi::query()
                ->where('user_id', $userId)
                ->where('status_baca', 'belum_dibaca')
                ->count(),
            'pengajuanTerbaru' => Membership::query()
                ->where('user_id', $userId)
                ->with('pertanian')
                ->latest('tanggal_pengajuan')
                ->first(),
            'statuses' => Membership::STATUSES,
            'jadwals' => $jadwals,
            'sudahBergabung' => $sudahBergabung,
            'lahanTersedia' => $lahanTersedia,
        ]);
    }
}
