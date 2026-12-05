<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        if (! Auth::user()?->isPemilik()) {
            return view('layouts.app');
        }

        $navigasiPemilik = $this->navigasiPemilik();
        $lokasiPemilik = null;

        foreach ($navigasiPemilik as $kelompok => $menu) {
            foreach ($menu as $tautan) {
                if ($tautan['aktif']) {
                    $lokasiPemilik = $tautan + ['kelompok' => $kelompok];
                    break 2;
                }
            }
        }

        return view('layouts.app', compact('navigasiPemilik', 'lokasiPemilik'));
    }

    /**
     * @return array<string, list<array{label: string, route: string, icon: string, aktif: bool, kataKunci: string}>>
     */
    private function navigasiPemilik(): array
    {
        return [
            'Ringkasan' => [
                $this->tautan('Dashboard', 'pemilik.dashboard', 'fa-house', 'beranda', ['pemilik.dashboard', 'dashboard']),
            ],
            'Pertanian' => [
                $this->tautan('Data Pertanian', 'pemilik.pertanian.index', 'fa-leaf', 'kebun lahan'),
                $this->tautan('Tanaman', 'pemilik.tanaman.index', 'fa-seedling', 'petak bibit'),
                $this->tautan('Budidaya', 'pemilik.budidaya.index', 'fa-tractor', 'kegiatan pemeliharaan'),
                $this->tautan('Cuaca', 'pemilik.cuaca.index', 'fa-cloud-sun', 'prakiraan hujan'),
            ],
            'Pekerjaan' => [
                $this->tautan('Monitoring Tugas', 'pemilik.monitoring-pekerjaan.index', 'fa-list-check', 'pantau progres', ['pemilik.monitoring-pekerjaan.*', 'pemilik.tugas.*']),
                $this->tautan('Jadwal Pekerjaan', 'pemilik.jadwal.index', 'fa-calendar-days', 'agenda kalender'),
            ],
            'Panen & Keuangan' => [
                $this->tautan('Panen', 'pemilik.panen.index', 'fa-basket-shopping', 'hasil stok'),
                $this->tautan('Penjualan', 'pemilik.penjualan.index', 'fa-cart-shopping', 'jual pembeli'),
                $this->tautan('Transaksi Keuangan', 'pemilik.keuangan.index', 'fa-wallet', 'pemasukan pengeluaran'),
                $this->tautan('Ringkasan Keuangan', 'pemilik.informasi-keuangan.index', 'fa-chart-line', 'saldo info'),
            ],
            'Keanggotaan' => [
                $this->tautan('Pengguna', 'pemilik.pengguna.index', 'fa-users', 'anggota pekerja'),
                $this->tautan('Pengajuan Mandor', 'pemilik.pengajuan-mandor.index', 'fa-user-clock', 'lamaran persetujuan'),
            ],
            'Laporan' => [
                $this->tautan('Laporan Kerja', 'pemilik.laporan.index', 'fa-file-lines', 'validasi bukti'),
                $this->tautan('Laporan Pertanian', 'pemilik.laporan-pertanian.index', 'fa-chart-simple', 'rekap ekspor pdf excel'),
            ],
            'Akun' => [
                $this->tautan('Notifikasi', 'pemilik.notifikasi.index', 'fa-bell', 'pemberitahuan'),
                $this->tautan('Profil', 'profile.edit', 'fa-user', 'pengaturan akun'),
            ],
        ];
    }

    /**
     * @param  list<string>  $pola
     * @return array{label: string, route: string, icon: string, aktif: bool, kataKunci: string}
     */
    private function tautan(string $label, string $route, string $icon, string $kataKunci, array $pola = []): array
    {
        $pola = $pola ?: [Str::replaceEnd('.index', '.*', $route)];

        return [
            'label' => $label,
            'route' => $route,
            'icon' => $icon,
            'aktif' => request()->routeIs(...$pola),
            'kataKunci' => $kataKunci,
        ];
    }
}
