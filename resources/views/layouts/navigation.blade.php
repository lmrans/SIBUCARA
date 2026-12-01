@php
    $user = Auth::user();

    /*
     * Struktur menu per peran.
     * - Item tunggal : ['label', 'route', 'pattern']
     * - Grup dropdown: ['label', 'items' => [ [...], [...] ]]
     * Route yang belum terdaftar otomatis disembunyikan (Route::has) agar tidak error.
     */
    $item = fn (string $label, string $route, ?string $pattern = null) => [
        'label' => $label,
        'route' => $route,
        'pattern' => $pattern ?? preg_replace('/\.index$/', '.*', $route),
    ];

    $menus = [$item('Dashboard', 'dashboard', 'dashboard')];

    if ($user->isPemilik()) {
        $menus = array_merge($menus, [
            ['label' => 'Lahan', 'items' => [
                $item('Pertanian', 'pemilik.pertanian.index'),
                $item('Tanaman', 'pemilik.tanaman.index'),
                $item('Budidaya', 'pemilik.budidaya.index'),
                $item('Jadwal', 'pemilik.jadwal.index'),
                $item('Monitoring', 'pemilik.monitoring-pekerjaan.index', 'pemilik.monitoring-pekerjaan.*|pemilik.tugas.*'),
            ]],
            ['label' => 'Panen & Keuangan', 'items' => [
                $item('Panen', 'pemilik.panen.index'),
                $item('Penjualan', 'pemilik.penjualan.index'),
                $item('Keuangan', 'pemilik.keuangan.index'),
                $item('Info Keuangan', 'pemilik.informasi-keuangan.index'),
            ]],
            ['label' => 'Laporan', 'items' => [
                $item('Laporan Kerja', 'pemilik.laporan.index'),
                $item('Laporan Pertanian', 'pemilik.laporan-pertanian.index'),
            ]],
            ['label' => 'Pengguna', 'items' => [
                $item('Data Pengguna', 'pemilik.pengguna.index'),
                $item('Pengajuan Mandor', 'pemilik.pengajuan-mandor.index'),
            ]],
            $item('Cuaca', 'pemilik.cuaca.index'),
        ]);
        $notifRoute = 'pemilik.notifikasi.index';
    } elseif ($user->isMandor()) {
        $menus = array_merge($menus, [
            ['label' => 'Lahan', 'items' => [
                $item('Tanaman', 'mandor.tanaman.index'),
                $item('Budidaya', 'mandor.kegiatan.index'),
                $item('Stok', 'mandor.stok.index'),
            ]],
            ['label' => 'Pekerjaan', 'items' => [
                $item('Tugas', 'mandor.tugas.index'),
                $item('Jadwal', 'mandor.jadwal.index'),
                $item('Monitoring', 'mandor.monitoring-pekerjaan.index'),
                $item('Laporan Kerja', 'mandor.laporan.index'),
            ]],
            ['label' => 'Panen & Keuangan', 'items' => [
                $item('Panen', 'mandor.panen.index'),
                $item('Penjualan', 'mandor.penjualan.index'),
                $item('Info Keuangan', 'mandor.informasi-keuangan.index'),
                $item('Laporan Pertanian', 'mandor.laporan-pertanian.index'),
            ]],
            ['label' => 'Keanggotaan', 'items' => [
                $item('Pengajuan Saya', 'mandor.pengajuan.index'),
                $item('Verifikasi Pekerja', 'mandor.verifikasi-pekerja.index'),
            ]],
            $item('Cuaca', 'mandor.cuaca.index'),
        ]);
        $notifRoute = 'mandor.notifikasi.index';
    } elseif ($user->isPekerja()) {
        $menus = array_merge($menus, [
            $item('Tugas', 'pekerja.tugas.index'),
            $item('Jadwal', 'pekerja.jadwal.index'),
            $item('Laporan Kerja', 'pekerja.laporan.index'),
            $item('Pengajuan', 'pekerja.pengajuan.index'),
        ]);
        $notifRoute = 'pekerja.notifikasi.index';
    }

    $notifRoute = isset($notifRoute) && Route::has($notifRoute) ? $notifRoute : null;

    // Buang route yang tidak ada & tandai yang aktif
    $isActive = fn (array $link) => request()->routeIs(...explode('|', $link['pattern']));
    $menus = collect($menus)->map(function ($menu) use ($isActive) {
        if (isset($menu['items'])) {
            $menu['items'] = collect($menu['items'])->filter(fn ($i) => Route::has($i['route']))
                ->map(fn ($i) => $i + ['active' => $isActive($i)])->values()->all();
            $menu['active'] = collect($menu['items'])->contains('active', true);
            return count($menu['items']) ? $menu : null;
        }
        return Route::has($menu['route']) ? $menu + ['active' => $isActive($menu)] : null;
    })->filter()->values();

    $deskLink = 'inline-flex items-center gap-1 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500';
    $deskActive = 'text-indigo-700 bg-indigo-50';
    $deskIdle = 'text-gray-600 hover:text-gray-900 hover:bg-gray-50';
@endphp

<nav x-data="{ open: false }" @keydown.escape.window="open = false" class="bg-white border-b border-gray-100 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 gap-4">
            <div class="flex min-w-0 items-center gap-6">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    <span class="hidden sm:inline lg:hidden xl:inline font-extrabold text-gray-800 tracking-tight">SIBUCARA<span class="text-green-700">PRO</span></span>
                </a>

                <!-- Navigation Links (desktop, mulai lg) -->
                <div class="hidden lg:flex lg:items-center lg:gap-1">
                    @foreach ($menus as $menu)
                        @if (isset($menu['items']))
                            <div class="relative" x-data="{ sub: false }" @click.outside="sub = false" @keydown.escape="sub = false">
                                <button type="button" @click="sub = ! sub" :aria-expanded="sub.toString()" aria-haspopup="true"
                                        class="{{ $deskLink }} {{ $menu['active'] ? $deskActive : $deskIdle }}">
                                    {{ __($menu['label']) }}
                                    <svg class="h-4 w-4 transition" :class="sub && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div x-show="sub" x-cloak x-transition.origin.top.left
                                     class="absolute left-0 z-50 mt-2 w-56 rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5">
                                    @foreach ($menu['items'] as $link)
                                        <a href="{{ route($link['route']) }}" @if ($link['active']) aria-current="page" @endif
                                           class="block px-4 py-2 text-sm {{ $link['active'] ? 'bg-indigo-50 font-semibold text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                            {{ __($link['label']) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ route($menu['route']) }}" @if ($menu['active']) aria-current="page" @endif
                               class="{{ $deskLink }} {{ $menu['active'] ? $deskActive : $deskIdle }}">
                                {{ __($menu['label']) }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <!-- Notifikasi -->
                @if ($notifRoute)
                    <a href="{{ route($notifRoute) }}" title="{{ __('Notifikasi') }}"
                       class="inline-flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs(str_replace('.index', '.*', $notifRoute)) ? 'bg-indigo-50 text-indigo-700' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700' }}">
                        <span class="sr-only">{{ __('Notifikasi') }}</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3C7.7 6.1 6 8.4 6 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </a>
                @endif

                <!-- Settings Dropdown -->
                <div class="hidden lg:flex lg:items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex max-w-[9rem] xl:max-w-[14rem] items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <span class="truncate">{{ $user->name }}</span>

                                <svg class="ms-1 h-4 w-4 shrink-0 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="truncate text-sm font-medium text-gray-800">{{ $user->name }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                    {{ __('Keluar') }}
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Hamburger (di bawah lg) -->
                <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="mobile-menu"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                    <span class="sr-only">{{ __('Buka menu') }}</span>
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (di bawah lg) -->
    <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity
         class="lg:hidden border-t border-gray-100 max-h-[calc(100vh-4rem)] overflow-y-auto">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($menus as $menu)
                @if (isset($menu['items']))
                    <div x-data="{ sub: {{ $menu['active'] ? 'true' : 'false' }} }">
                        <button type="button" @click="sub = ! sub" :aria-expanded="sub.toString()"
                                class="flex w-full items-center justify-between ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition {{ $menu['active'] ? 'border-indigo-400 text-indigo-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                            {{ __($menu['label']) }}
                            <svg class="h-5 w-5 transition" :class="sub && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="sub" x-cloak class="bg-gray-50 py-1">
                            @foreach ($menu['items'] as $link)
                                <a href="{{ route($link['route']) }}" @if ($link['active']) aria-current="page" @endif
                                   class="block ps-8 pe-4 py-2 text-sm {{ $link['active'] ? 'font-semibold text-indigo-700' : 'text-gray-600 hover:text-gray-900' }}">
                                    {{ __($link['label']) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <x-responsive-nav-link :href="route($menu['route'])" :active="$menu['active']">
                        {{ __($menu['label']) }}
                    </x-responsive-nav-link>
                @endif
            @endforeach
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 break-words">{{ $user->name }}</div>
                <div class="font-medium text-sm text-gray-500 break-all">{{ $user->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    {{ __('Profil') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none transition duration-150 ease-in-out">
                        {{ __('Keluar') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
