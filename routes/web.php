<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mandor\BudidayaController as MandorBudidayaController;
use App\Http\Controllers\Mandor\CuacaController as MandorCuacaController;
use App\Http\Controllers\Mandor\DashboardController as MandorDashboardController;
use App\Http\Controllers\Mandor\InformasiKeuanganController as MandorInformasiKeuanganController;
use App\Http\Controllers\Mandor\JadwalController as MandorJadwalController;
use App\Http\Controllers\Mandor\LaporanController as MandorLaporanController;
use App\Http\Controllers\Mandor\LaporanPertanianController as MandorLaporanPertanianController;
use App\Http\Controllers\Mandor\LowonganPekerjaController;
use App\Http\Controllers\Mandor\MonitoringController;
use App\Http\Controllers\Mandor\NotifikasiController as MandorNotifikasiController;
use App\Http\Controllers\Mandor\PanenController as MandorPanenController;
use App\Http\Controllers\Mandor\PengajuanController;
use App\Http\Controllers\Mandor\PenjualanController as MandorPenjualanController;
use App\Http\Controllers\Mandor\StokController as MandorStokController;
use App\Http\Controllers\Mandor\TugasController as MandorTugasController;
use App\Http\Controllers\Mandor\VerifikasiPekerjaController;
use App\Http\Controllers\Pekerja\DashboardController as PekerjaDashboardController;
use App\Http\Controllers\Pekerja\JadwalController as PekerjaJadwalController;
use App\Http\Controllers\Pekerja\LaporanController as PekerjaLaporanController;
use App\Http\Controllers\Pekerja\NotifikasiController as PekerjaNotifikasiController;
use App\Http\Controllers\Pekerja\PengajuanController as PekerjaPengajuanController;
use App\Http\Controllers\Pekerja\TugasController as PekerjaTugasController;
use App\Http\Controllers\Pemilik\BudidayaController;
use App\Http\Controllers\Pemilik\CuacaController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use App\Http\Controllers\Pemilik\InformasiKeuanganController;
use App\Http\Controllers\Pemilik\JadwalController;
use App\Http\Controllers\Pemilik\KeanggotaanController;
use App\Http\Controllers\Pemilik\KeuanganController;
use App\Http\Controllers\Pemilik\LaporanController;
use App\Http\Controllers\Pemilik\LaporanPertanianController;
use App\Http\Controllers\Pemilik\MonitoringPekerjaanController;
use App\Http\Controllers\Pemilik\NotifikasiController;
use App\Http\Controllers\Pemilik\PanenController;
use App\Http\Controllers\Pemilik\PengajuanMandorController;
use App\Http\Controllers\Pemilik\PenggunaController;
use App\Http\Controllers\Pemilik\PenjualanController;
use App\Http\Controllers\Pemilik\PertanianController;
use App\Http\Controllers\Pemilik\TanamanController;
use App\Http\Controllers\Pemilik\TugasController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman utama / Landing Page
Route::get('/', HomeController::class)->name('home');

// Dashboard berdasarkan role
Route::middleware(['auth'])->group(function () {

    // Pengarah dashboard setelah login
    Route::get('/dashboard', function (Request $request) {

        $user = $request->user();

        return match ($user->role) {
            'pemilik' => redirect()->route('pemilik.dashboard'),
            'mandor' => redirect()->route('mandor.dashboard'),
            'pekerja' => redirect()->route('pekerja.dashboard'),
            default => abort(403),
        };
    })->name('dashboard');

    // Dashboard Pemilik
    Route::prefix('pemilik')
        ->name('pemilik.')
        ->middleware('role:pemilik')
        ->group(function () {
            Route::get('/dashboard', [PemilikDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('pengguna', PenggunaController::class)
                ->only(['index', 'show']);

            Route::delete('/keanggotaan/{keanggotaan}', [KeanggotaanController::class, 'destroy'])
                ->name('keanggotaan.destroy');

            Route::resource('pertanian', PertanianController::class);

            Route::resource('pengajuan-mandor', PengajuanMandorController::class)
                ->only(['index', 'show', 'update']);

            Route::resource('tanaman', TanamanController::class);

            Route::resource('budidaya', BudidayaController::class)
                ->except(['destroy']);

            Route::resource('jadwal', JadwalController::class)
                ->only(['index', 'show']);

            Route::resource('tugas', TugasController::class)
                ->parameters(['tugas' => 'tugas'])
                ->only(['show']);

            Route::get('/monitoring-pekerjaan', [MonitoringPekerjaanController::class, 'index'])
                ->name('monitoring-pekerjaan.index');

            Route::get('/cuaca', [CuacaController::class, 'index'])
                ->name('cuaca.index');

            Route::resource('laporan', LaporanController::class)
                ->only(['index', 'show']);

            Route::get('/laporan-pertanian', [LaporanPertanianController::class, 'index'])
                ->name('laporan-pertanian.index');
            Route::get('/laporan-pertanian/pdf', [LaporanPertanianController::class, 'pdf'])
                ->name('laporan-pertanian.pdf');
            Route::get('/laporan-pertanian/excel', [LaporanPertanianController::class, 'excel'])
                ->name('laporan-pertanian.excel');

            Route::resource('panen', PanenController::class);

            Route::resource('penjualan', PenjualanController::class);

            Route::resource('keuangan', KeuanganController::class);

            Route::get('/informasi-keuangan', [InformasiKeuanganController::class, 'index'])
                ->name('informasi-keuangan.index');

            Route::post('/notifikasi/tandai-semua-dibaca', [NotifikasiController::class, 'tandaiSemuaDibaca'])
                ->name('notifikasi.tandai-semua-dibaca');
            Route::resource('notifikasi', NotifikasiController::class)
                ->only(['index', 'update']);
        });

    // Dashboard Mandor
    Route::prefix('mandor')
        ->name('mandor.')
        ->middleware('role:mandor')
        ->group(function () {
            Route::get('/dashboard', [MandorDashboardController::class, 'index'])
                ->name('dashboard');

            // FR-07: pengajuan bergabung ke pertanian
            Route::resource('pengajuan', PengajuanController::class)
                ->only(['index', 'create', 'store']);

            Route::get('/lowongan-pekerja', [LowonganPekerjaController::class, 'index'])
                ->name('lowongan-pekerja.index');
            Route::put('/lowongan-pekerja/{pertanian}', [LowonganPekerjaController::class, 'update'])
                ->name('lowongan-pekerja.update');

            // FR-10: verifikasi pendaftaran pekerja
            Route::resource('verifikasi-pekerja', VerifikasiPekerjaController::class)
                ->only(['index', 'show', 'update']);

            Route::get('/budidaya', [MandorBudidayaController::class, 'index'])
                ->name('budidaya.index');
            Route::get('/budidaya/{tanaman}', [MandorBudidayaController::class, 'show'])
                ->name('budidaya.show');

            // FR-13 dan FR-14: tugas dan kalender jadwal pekerjaan
            Route::resource('tugas', MandorTugasController::class)
                ->parameters(['tugas' => 'tugas']);

            Route::resource('jadwal', MandorJadwalController::class)
                ->only(['index', 'show']);

            // FR-20 dan FR-21: laporan pekerjaan dan validasinya
            Route::get('/laporan/pdf', [MandorLaporanController::class, 'pdf'])
                ->name('laporan.pdf');
            Route::resource('laporan', MandorLaporanController::class)
                ->only(['index', 'show', 'update']);

            // FR-22 dan FR-23: cuaca dan stok pertanian
            Route::get('/cuaca', [MandorCuacaController::class, 'index'])
                ->name('cuaca.index');

            Route::resource('stok', MandorStokController::class);

            // FR-24 sampai FR-29: panen, penjualan, keuangan, dan laporan
            Route::resource('panen', MandorPanenController::class);

            Route::resource('penjualan', MandorPenjualanController::class)
                ->only(['index', 'show']);

            Route::get('/informasi-keuangan', [MandorInformasiKeuanganController::class, 'index'])
                ->name('informasi-keuangan.index');

            Route::get('/laporan-pertanian', [MandorLaporanPertanianController::class, 'index'])
                ->name('laporan-pertanian.index');
            Route::get('/laporan-pertanian/pdf', [MandorLaporanPertanianController::class, 'pdf'])
                ->name('laporan-pertanian.pdf');
            Route::get('/laporan-pertanian/excel', [MandorLaporanPertanianController::class, 'excel'])
                ->name('laporan-pertanian.excel');

            // FR-30 sampai FR-32: monitoring, notifikasi, dan informasi terintegrasi
            Route::get('/monitoring-pekerjaan', [MonitoringController::class, 'index'])
                ->name('monitoring-pekerjaan.index');

            Route::post('/notifikasi/tandai-semua-dibaca', [MandorNotifikasiController::class, 'tandaiSemuaDibaca'])
                ->name('notifikasi.tandai-semua-dibaca');
            Route::resource('notifikasi', MandorNotifikasiController::class)
                ->only(['index', 'update']);
        });

    // Dashboard Pekerja
    Route::prefix('pekerja')
        ->name('pekerja.')
        ->middleware('role:pekerja')
        ->group(function () {
            Route::get('/dashboard', [PekerjaDashboardController::class, 'index'])
                ->name('dashboard');

            // FR-09: pengajuan bergabung ke pertanian
            Route::resource('pengajuan', PekerjaPengajuanController::class)
                ->only(['index', 'create', 'store']);

            // FR-15 dan FR-17: detail tugas dan pembaruan status oleh pekerja
            Route::resource('tugas', PekerjaTugasController::class)
                ->only(['index', 'show'])
                ->parameters(['tugas' => 'tugas']);
            Route::put('/tugas/{tugas}/status', [PekerjaTugasController::class, 'updateStatus'])
                ->name('tugas.status');

            // FR-16: jadwal pekerjaan
            Route::resource('jadwal', PekerjaJadwalController::class)
                ->only(['index', 'show']);

            // FR-18 dan FR-19: laporan hasil pekerjaan dan bukti
            Route::resource('laporan', PekerjaLaporanController::class)
                ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

            // FR-31: notifikasi terkait tugas dan perubahan status
            Route::post('/notifikasi/tandai-semua-dibaca', [PekerjaNotifikasiController::class, 'tandaiSemuaDibaca'])
                ->name('notifikasi.tandai-semua-dibaca');
            Route::resource('notifikasi', PekerjaNotifikasiController::class)
                ->only(['index', 'update']);
        });
});

require __DIR__.'/auth.php';
