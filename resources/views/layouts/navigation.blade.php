{{--
    Sidebar aplikasi (desain SIBUCARA PRO).
    - Desktop (>= lg): sidebar tetap di kiri, lebar 16rem.
    - Mobile/tablet (< lg): sidebar jadi drawer, dibuka lewat tombol hamburger di topbar
      (state Alpine `sidebarOpen` ada di <body> pada layouts/app).
    Route yang belum terdaftar otomatis disembunyikan (Route::has) agar tidak error.
--}}
@php
    $user = Auth::user();

    $link = fn (string $label, string $route, string $icon, ?string $pattern = null) => [
        'label' => $label,
        'route' => $route,
        'icon' => $icon,
        'pattern' => $pattern ?? preg_replace('/\.index$/', '.*', $route),
    ];

    $sections = [];

    if ($user->isPemilik()) {
        $sections = [
            'Menu Utama' => [
                $link('Dashboard', 'dashboard', 'fa-house', 'dashboard'),
                $link('Pertanian', 'pemilik.pertanian.index', 'fa-leaf'),
                $link('Tanaman', 'pemilik.tanaman.index', 'fa-seedling'),
                $link('Budidaya', 'pemilik.budidaya.index', 'fa-tractor'),
                $link('Tugas', 'pemilik.monitoring-pekerjaan.index', 'fa-list-check', 'pemilik.monitoring-pekerjaan.*|pemilik.tugas.*'),
                $link('Jadwal', 'pemilik.jadwal.index', 'fa-calendar-days'),
                $link('Stok', 'pemilik.stok.index', 'fa-boxes-stacked'),
                $link('Panen', 'pemilik.panen.index', 'fa-basket-shopping'),
                $link('Penjualan', 'pemilik.penjualan.index', 'fa-cart-shopping'),
                $link('Keuangan', 'pemilik.keuangan.index', 'fa-wallet'),
                $link('Info Keuangan', 'pemilik.informasi-keuangan.index', 'fa-chart-line'),
                $link('Laporan Kerja', 'pemilik.laporan.index', 'fa-file-lines'),
                $link('Laporan Pertanian', 'pemilik.laporan-pertanian.index', 'fa-chart-simple'),
            ],
            'Keanggotaan' => [
                $link('Pengguna', 'pemilik.pengguna.index', 'fa-users'),
                $link('Pengajuan Mandor', 'pemilik.pengajuan-mandor.index', 'fa-user-clock'),
            ],
            'Sistem' => [
                $link('Cuaca', 'pemilik.cuaca.index', 'fa-cloud-sun'),
                $link('Notifikasi', 'pemilik.notifikasi.index', 'fa-bell'),
            ],
        ];
    } elseif ($user->isMandor()) {
        $sections = [
            'Menu Utama' => [
                $link('Dashboard', 'dashboard', 'fa-house', 'dashboard'),
                $link('Tanaman', 'mandor.tanaman.index', 'fa-seedling'),
                $link('Budidaya', 'mandor.kegiatan.index', 'fa-tractor'),
                $link('Tugas', 'mandor.tugas.index', 'fa-clipboard-check'),
                $link('Jadwal', 'mandor.jadwal.index', 'fa-calendar-days'),
                $link('Monitoring', 'mandor.monitoring-pekerjaan.index', 'fa-chart-pie'),
                $link('Pekerja', 'mandor.verifikasi-pekerja.index', 'fa-users'),
                $link('Stok', 'mandor.stok.index', 'fa-box'),
                $link('Panen', 'mandor.panen.index', 'fa-basket-shopping'),
                $link('Penjualan', 'mandor.penjualan.index', 'fa-cart-shopping'),
                $link('Info Keuangan', 'mandor.informasi-keuangan.index', 'fa-wallet'),
                $link('Laporan Kerja', 'mandor.laporan.index', 'fa-file-lines'),
                $link('Laporan Pertanian', 'mandor.laporan-pertanian.index', 'fa-chart-simple'),
            ],
            'Lainnya' => [
                $link('Pengajuan Saya', 'mandor.pengajuan.index', 'fa-paper-plane'),
                $link('Cuaca', 'mandor.cuaca.index', 'fa-cloud-sun'),
                $link('Notifikasi', 'mandor.notifikasi.index', 'fa-bell'),
            ],
        ];
    } elseif ($user->isPekerja()) {
        $sections = [
            'Menu Utama' => [
                $link('Dashboard', 'dashboard', 'fa-house', 'dashboard'),
                $link('Tugas Saya', 'pekerja.tugas.index', 'fa-clipboard-list'),
                $link('Jadwal Pekerjaan', 'pekerja.jadwal.index', 'fa-calendar-days'),
                $link('Laporan Saya', 'pekerja.laporan.index', 'fa-file-pen'),
                $link('Pengajuan', 'pekerja.pengajuan.index', 'fa-paper-plane'),
            ],
            'Sistem' => [
                $link('Notifikasi', 'pekerja.notifikasi.index', 'fa-bell'),
            ],
        ];
    } else {
        $sections = ['Menu Utama' => [$link('Dashboard', 'dashboard', 'fa-house', 'dashboard')]];
    }

    // Saring route yang tidak ada + tandai yang aktif
    $sections = collect($sections)
        ->map(fn ($items) => collect($items)
            ->filter(fn ($i) => Route::has($i['route']))
            ->map(fn ($i) => $i + ['active' => request()->routeIs(...explode('|', $i['pattern']))])
            ->values())
        ->filter(fn ($items) => $items->isNotEmpty());

    $roleLabel = \App\Models\User::ROLES[$user->role] ?? ucfirst((string) $user->role);
    $initials = collect(preg_split('/\s+/', trim((string) $user->name)))
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'U';
@endphp

<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col bg-[#0f3d2e] text-white shadow-xl transition-transform duration-200 ease-out lg:w-64 lg:translate-x-0 lg:shadow-none"
       :class="sidebarOpen && '!translate-x-0'"
       aria-label="{{ __('Navigasi utama') }}">

    <!-- Brand -->
    <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-lg text-green-300">
                <i class="fa-solid fa-leaf" aria-hidden="true"></i>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-lg font-bold leading-tight tracking-tight">SIBUCARA PRO</span>
                <span class="block truncate text-[11px] font-medium uppercase tracking-wider text-green-200/80">{{ $roleLabel }} • {{ __('Pertanian') }}</span>
            </span>
        </a>
        <button type="button" class="rounded-lg p-2 text-white/70 hover:bg-white/10 hover:text-white lg:hidden"
                @click="sidebarOpen = false" aria-label="{{ __('Tutup menu') }}">
            <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Menu -->
    <nav class="sidebar-scroll flex-1 overflow-y-auto px-3 py-5">
        @foreach ($sections as $title => $items)
            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.15em] text-green-300/80 {{ $loop->first ? '' : 'mt-6 border-t border-white/10 pt-5' }}">
                {{ __($title) }}
            </p>
            <ul class="space-y-1">
                @foreach ($items as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif
                           class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                                  {{ $item['active'] ? 'bg-[#2e7d32] text-white shadow-lg shadow-black/20' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid {{ $item['icon'] }} w-5 shrink-0 text-center text-[15px] {{ $item['active'] ? 'text-white' : 'text-white/80 group-hover:text-white' }}" aria-hidden="true"></i>
                            <span class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </nav>

    <!-- User -->
    <div class="flex shrink-0 items-center gap-3 border-t border-white/10 px-5 py-4">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-[#1b5e20]">{{ $initials }}</span>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
            <p class="truncate text-xs text-white/60">{{ $roleLabel }} • SIBUCARA</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="rounded-lg p-2 text-green-300 hover:bg-white/10 hover:text-white" title="{{ __('Pengaturan profil') }}">
            <span class="sr-only">{{ __('Pengaturan profil') }}</span>
            <i class="fa-solid fa-gear" aria-hidden="true"></i>
        </a>
    </div>
</aside>

<!-- Overlay drawer (mobile) -->
<div x-show="sidebarOpen" x-cloak x-transition.opacity
     class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
     @click="sidebarOpen = false" aria-hidden="true"></div>
