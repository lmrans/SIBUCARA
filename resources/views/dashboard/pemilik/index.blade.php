{{--
    Dashboard Pemilik (desain SIBUCARA PRO).
    Wajib dari controller : $ringkasan (sudah ada).
    Opsional (tampil otomatis jika dikirim controller):
      - $pertanians : koleksi Pertanian (nama_pertanian, lokasi, luas_lahan, satuan_luas, status)
      - $cuaca      : array cuaca (bentuk sama dengan halaman Cuaca)
      - $ringkasan['pemasukan'], $ringkasan['pengeluaran'] : angka keuangan
--}}
@php
    $r = $ringkasan ?? [];
    $num = fn ($v) => number_format((float) ($v ?? 0), 0, ',', '.');
    $rupiah = function ($v) {
        $v = (float) ($v ?? 0);
        $abs = abs($v);
        $sign = $v < 0 ? '-' : '';
        if ($abs >= 1_000_000_000) return $sign.'Rp '.number_format($abs / 1_000_000_000, 1, ',', '.').' M';
        if ($abs >= 1_000_000) return $sign.'Rp '.number_format($abs / 1_000_000, 1, ',', '.').' jt';
        return $sign.'Rp '.number_format($abs, 0, ',', '.');
    };

    $selesai = (int) ($r['tugas_selesai'] ?? 0);
    $berlangsung = (int) ($r['tugas_berlangsung'] ?? 0);
    $totalTugas = $selesai + $berlangsung;
    $persenSelesai = $totalTugas > 0 ? (int) round($selesai / $totalTugas * 100) : 0;

    $saldo = (float) ($r['saldo'] ?? 0);
    $firstName = \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first();
    $pertanianList = isset($pertanians) ? collect($pertanians)->take(4) : null;

    $route = fn (string $name) => Route::has($name) ? route($name) : null;
    $aksiCepat = collect([
        ['Tambah Pertanian', 'Buat data pertanian', 'fa-plus', 'pemilik.pertanian.create'],
        ['Tambah Tanaman', 'Kelola tanaman', 'fa-seedling', 'pemilik.tanaman.create'],
        ['Pantau Jadwal', 'Lihat jadwal dari tugas', 'fa-calendar-days', 'pemilik.jadwal.index'],
        ['Catat Panen', 'Tambahkan hasil panen', 'fa-wheat-awn', 'pemilik.panen.create'],
    ])->filter(fn ($a) => Route::has($a[3]));
@endphp

<x-app-layout title="Dashboard Pemilik">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 pt-6 sm:gap-6 sm:px-6 sm:pt-8 lg:px-8">

        <!-- Judul -->
        <div>
            <h2 class="text-2xl font-bold leading-tight text-slate-900 sm:text-[1.75rem]">{{ __('Dashboard Pemilik') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Kontrol dan pemantauan seluruh aktivitas pertanian') }}</p>
        </div>

        <!-- Banner sambutan -->
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0f3d2e] to-[#236b45] px-5 py-6 text-white shadow-sm sm:px-7 sm:py-7">
            <i class="fa-solid fa-leaf pointer-events-none absolute -right-4 -top-6 text-[8rem] text-white/5" aria-hidden="true"></i>
            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="text-xl font-bold sm:text-2xl">{{ __('Selamat Datang') }}, {{ $firstName }} 👋</h3>
                    <p class="mt-1 text-sm text-green-100/90">{{ __('Pantau dan kelola seluruh kegiatan pertanian Anda dalam satu sistem.') }}</p>
                </div>
                <div class="shrink-0 sm:text-right">
                    <p class="text-sm font-semibold">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
                    <p class="mt-0.5 text-xs text-green-100/80">{{ __('Pemilik Pertanian') }}</p>
                </div>
            </div>
        </section>

        <!-- Statistik utama -->
        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
            <x-dash.stat-card :label="__('Total Pertanian')" :value="$num($r['total_pertanian'] ?? 0)" icon="fa-map-location-dot"
                :note="$num($r['lahan_aktif'] ?? 0).' '.__('pertanian dengan anggota aktif')" :href="$route('pemilik.pertanian.index')" />
            <x-dash.stat-card :label="__('Tanaman Aktif')" :value="$num($r['total_tanaman'] ?? 0)" icon="fa-seedling"
                :note="__('Sedang dibudidayakan')" :href="$route('pemilik.tanaman.index')" />
            <x-dash.stat-card :label="__('Kegiatan Budidaya')" :value="$num($r['total_kegiatan'] ?? 0)" icon="fa-list-check"
                :note="$num($berlangsung).' '.__('tugas berlangsung')" :href="$route('pemilik.budidaya.index')" />
            <x-dash.stat-card :label="__('Data Panen')" :value="$num($r['total_panen'] ?? 0)" icon="fa-wheat-awn"
                :note="$num($r['total_penjualan'] ?? 0).' '.__('penjualan')" :href="$route('pemilik.panen.index')" />
        </div>

        <!-- Pertanian saya + Aksi cepat -->
        <div class="grid grid-cols-1 gap-5 sm:gap-6 xl:grid-cols-5">
            <x-dash.panel class="xl:col-span-3" :title="__('Pertanian Saya')" :subtitle="__('Daftar pertanian yang sedang dikelola')"
                :action-label="__('Lihat Semua')" :action-href="$route('pemilik.pertanian.index')">
                @if ($pertanianList && $pertanianList->isNotEmpty())
                    <ul class="flex flex-col divide-y divide-slate-100">
                        @foreach ($pertanianList as $pertanian)
                            <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#2e7d32]">
                                    <i class="fa-solid fa-leaf" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $pertanian->nama_pertanian }}</p>
                                    <p class="truncate text-xs text-slate-500">
                                        {{ $pertanian->lokasi ?: '-' }}
                                        @if ($pertanian->luas_lahan) • {{ $pertanian->luasLahanTerformat() }} @endif
                                    </p>
                                </div>
                                @if (! empty($pertanian->status))
                                    <span class="shrink-0 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-[#2e7d32]">{{ ucfirst($pertanian->status) }}</span>
                                @endif
                                @if (Route::has('pemilik.pertanian.show'))
                                    <a href="{{ route('pemilik.pertanian.show', $pertanian) }}" class="shrink-0 rounded-lg p-2 text-slate-400 hover:bg-slate-50 hover:text-[#2e7d32]" title="{{ __('Detail') }}">
                                        <span class="sr-only">{{ __('Detail') }}</span>
                                        <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="grid flex-1 grid-cols-2 gap-3">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs text-slate-500">{{ __('Total pertanian') }}</p>
                            <p class="mt-1 text-xl font-bold text-slate-900">{{ $num($r['total_pertanian'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl bg-green-50 p-4">
                            <p class="text-xs text-[#2e7d32]">{{ __('Pertanian dengan anggota aktif') }}</p>
                            <p class="mt-1 text-xl font-bold text-[#1b5e20]">{{ $num($r['lahan_aktif'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs text-slate-500">{{ __('Pekerja aktif (unik)') }}</p>
                            <p class="mt-1 text-xl font-bold text-slate-900">{{ $num($r['total_pekerja'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs text-slate-500">{{ __('Data stok') }}</p>
                            <p class="mt-1 text-xl font-bold text-slate-900">{{ $num($r['total_stok'] ?? 0) }}</p>
                        </div>
                    </div>
                @endif
            </x-dash.panel>

            <x-dash.panel class="xl:col-span-2" :title="__('Aksi Cepat')" :subtitle="__('Kelola data pertanian')">
                @if ($aksiCepat->isEmpty())
                    <x-dash.empty icon="fa-bolt" :message="__('Belum ada aksi cepat yang tersedia.')" />
                @endif
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($aksiCepat as [$judul, $ket, $ikon, $rute])
                        <a href="{{ route($rute) }}" class="group flex min-w-0 flex-col rounded-xl border border-slate-200 p-3 transition hover:border-green-300 hover:bg-green-50/50 sm:p-4">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-[#2e7d32] transition group-hover:bg-[#2e7d32] group-hover:text-white">
                                <i class="fa-solid {{ $ikon }} text-sm" aria-hidden="true"></i>
                            </span>
                            <span class="mt-3 text-sm font-semibold text-slate-900">{{ __($judul) }}</span>
                            <span class="mt-0.5 text-xs text-slate-500">{{ __($ket) }}</span>
                        </a>
                    @endforeach
                </div>
            </x-dash.panel>
        </div>

        <!-- Perkembangan pekerjaan + Cuaca -->
        <div class="grid grid-cols-1 gap-5 sm:gap-6 xl:grid-cols-5">
            <x-dash.panel class="xl:col-span-3" :title="__('Perkembangan Pekerjaan')" :subtitle="__('Monitoring pekerjaan pertanian')"
                :action-label="__('Monitoring')" :action-href="$route('pemilik.monitoring-pekerjaan.index')">
                @if ($totalTugas > 0)
                    <div class="flex items-end justify-between gap-3">
                        <p class="text-sm text-slate-600">{{ __('Tugas selesai') }}</p>
                        <p class="text-2xl font-bold text-[#2e7d32]">{{ $persenSelesai }}%</p>
                    </div>
                    <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100" role="progressbar"
                         aria-valuenow="{{ $persenSelesai }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="h-full rounded-full bg-[#2e7d32] transition-all" style="width: {{ $persenSelesai }}%"></div>
                    </div>

                    <div class="mt-6 space-y-4">
                        @foreach ([[__('Selesai'), $selesai, 'bg-[#2e7d32]'], [__('Sedang berlangsung'), $berlangsung, 'bg-blue-500']] as [$label, $jumlah, $warna])
                            @php $p = (int) round($jumlah / $totalTugas * 100); @endphp
                            <div>
                                <div class="mb-1.5 flex items-center justify-between text-xs sm:text-sm">
                                    <span class="text-slate-700">{{ $label }} <span class="text-slate-400">({{ $num($jumlah) }})</span></span>
                                    <span class="font-semibold text-slate-900">{{ $p }}%</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $warna }}" style="width: {{ $p }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-dash.empty icon="fa-list-check" :message="__('Belum ada tugas yang berjalan.')"
                        :action-label="__('Lihat monitoring')" :action-href="$route('pemilik.monitoring-pekerjaan.index')" />
                @endif
            </x-dash.panel>

            <x-dash.panel class="xl:col-span-2" :title="__('Kondisi Cuaca')" :subtitle="__('Informasi pendukung kegiatan pertanian')">
                <x-dash.weather :cuaca="$cuaca ?? null" :href="$route('pemilik.cuaca.index')" />
            </x-dash.panel>
        </div>

        <!-- Ringkasan keuangan -->
        <x-dash.panel :title="__('Ringkasan Keuangan')" :subtitle="__('Kondisi keuangan usaha pertanian')"
            :action-label="__('Lihat Keuangan')" :action-href="$route('pemilik.keuangan.index')">
            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
                @if (array_key_exists('pemasukan', $r))
                    <x-dash.stat-card :label="__('Pemasukan')" :value="$rupiah($r['pemasukan'])" icon="fa-arrow-trend-up" />
                @endif
                @if (array_key_exists('pengeluaran', $r))
                    <x-dash.stat-card :label="__('Pengeluaran')" :value="$rupiah($r['pengeluaran'])" icon="fa-arrow-trend-down" tone="orange" />
                @endif
                <x-dash.stat-card :label="__('Saldo')" :value="$rupiah($saldo)" icon="fa-wallet" :tone="$saldo < 0 ? 'red' : 'green'" />
                <x-dash.stat-card :label="__('Transaksi Penjualan')" :value="$num($r['total_penjualan'] ?? 0)" icon="fa-cart-shopping" tone="blue" />
                <x-dash.stat-card :label="__('Status Keuangan')" :value="$saldo >= 0 ? __('Baik') : __('Perlu Perhatian')"
                    icon="fa-chart-line" :tone="$saldo >= 0 ? 'green' : 'red'" />
                @if (! array_key_exists('pemasukan', $r) && ! array_key_exists('pengeluaran', $r))
                    <x-dash.stat-card :label="__('Notifikasi Baru')" :value="$num($r['notifikasi_belum_dibaca'] ?? 0)"
                        icon="fa-bell" tone="yellow" :href="$route('pemilik.notifikasi.index')" />
                @endif
            </div>
        </x-dash.panel>
    </div>
</x-app-layout>
