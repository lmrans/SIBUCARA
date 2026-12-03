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
                ->whereDoesntHave('memberships', fn ($query) => $query
                    ->where('user_id', $userId)
                    ->whereIn('status', ['menunggu', 'disetujui']))
                ->withCount([
                    'memberships as anggota_count' => fn ($query) => $query->where('status', 'disetujui'),
                ])
                ->orderBy('nama_pertanian')
                ->limit(6)
                ->get(['id', 'nama_pertanian', 'lokasi', 'luas_lahan', 'satuan_luas', 'deskripsi']);

        $tugasQuery = Tugas::query()
            ->where('ditugaskan_ke', $userId)
            ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                ->where('user_id', $userId)
                ->where('status', 'disetujui'));

        $jadwals = JadwalPekerjaan::query()
            ->whereHas('tugas', fn ($query) => $query
                ->where('ditugaskan_ke', $userId)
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
                ->whereIn('status_validasi', ['ditolak', 'revisi'])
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
