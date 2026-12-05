<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            // Judul tab: atribut title="..." pada <x-app-layout> (dipakai dashboard), atau teks slot header.
            $pageTitle = (isset($attributes) ? (string) $attributes->get('title', '') : '')
                ?: (isset($header) ? trim(preg_replace('/\s+/', ' ', strip_tags((string) $header))) : '');
            $isPemilik = isset($navigasiPemilik);
        @endphp
        <title>{{ $pageTitle !== '' ? $pageTitle.' | ' : '' }}{{ config('app.name', 'SIBUCARA PRO') }}</title>

        <!-- Fonts & Ikon -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer" />

        <style>
            [x-cloak] { display: none !important; }
            body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; }
            .sidebar-scroll { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.2) transparent; }
            .sidebar-scroll::-webkit-scrollbar { width: 6px; }
            .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.2); border-radius: 9999px; }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-[#f3f7f4] text-slate-800"
          @if ($isPemilik)
              x-data="navigasiPemilik"
              :class="(sidebarOpen || pencarianTerbuka) && 'overflow-hidden'"
              @resize.window="sesuaikanLayar()"
              @keydown.window="tanganiPintasan($event)"
          @else
              x-data="{ sidebarOpen: false }"
              :class="sidebarOpen && 'overflow-hidden lg:overflow-auto'"
              @keydown.escape.window="sidebarOpen = false"
          @endif
          >
        @php
            $authUser = Auth::user();
            $roleLabel = \App\Models\User::ROLES[$authUser->role] ?? ucfirst((string) $authUser->role);
            $initials = collect(preg_split('/\s+/', trim((string) $authUser->name)))
                ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'U';
            $notifRoute = collect(['pemilik', 'mandor', 'pekerja'])
                ->map(fn ($r) => "{$r}.notifikasi.index")
                ->first(fn ($r) => Route::has($r) && str_starts_with($r, (string) $authUser->role.'.'));
        @endphp

        @if ($isPemilik)
            @include('layouts.navigation-pemilik')
        @else
            @include('layouts.navigation')
        @endif

        <div class="flex min-h-screen min-w-0 flex-col {{ $isPemilik ? 'lg:pl-[17rem]' : 'lg:pl-64' }}"
            @if ($isPemilik) x-effect="$el.inert = sidebarOpen" @endif>
            @if ($isPemilik)
                <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-3 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-emerald-900 focus:outline focus:outline-2 focus:outline-emerald-700">
                    {{ __('Lewati ke konten utama') }}
                </a>
            @endif
            <!-- Topbar -->
            <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/95 backdrop-blur">
                <div class="flex h-16 items-center sm:px-6 lg:px-8 {{ $isPemilik ? 'gap-2 px-3 sm:gap-4 lg:h-[4.5rem]' : 'gap-3 px-4 sm:h-20' }}">
                    @if ($isPemilik)
                        <button type="button" x-ref="bukaDrawer" @click="bukaMenu()" aria-controls="app-sidebar"
                                aria-expanded="false" :aria-expanded="sidebarOpen.toString()" title="{{ __('Buka menu') }}"
                                class="grid size-11 shrink-0 place-items-center rounded-xl text-emerald-950 transition hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-700 lg:hidden">
                            <span class="sr-only">{{ __('Buka menu') }}</span>
                            <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                        </button>

                        <nav aria-label="{{ __('Lokasi halaman') }}" class="flex min-w-0 flex-1 flex-col justify-center gap-0.5">
                            <span class="truncate text-[11px] font-medium text-emerald-800 sm:text-xs">{{ __($lokasiPemilik['kelompok'] ?? 'Ruang Pemilik') }}</span>
                            @if ($lokasiPemilik && ! request()->routeIs($lokasiPemilik['route']))
                                <a href="{{ route($lokasiPemilik['route']) }}" class="flex min-w-0 items-center gap-1.5 rounded text-sm font-semibold text-slate-900 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-700 sm:text-base"
                                    title="{{ __('Kembali ke :menu', ['menu' => __($lokasiPemilik['label'])]) }}">
                                    <i class="fa-solid fa-arrow-left shrink-0 text-[11px] text-emerald-700" aria-hidden="true"></i>
                                    <span class="truncate">{{ __($lokasiPemilik['label']) }}</span>
                                </a>
                            @else
                                <span class="truncate text-sm font-semibold text-slate-900 sm:text-base" aria-current="page">
                                    {{ isset($lokasiPemilik) ? __($lokasiPemilik['label']) : ($pageTitle ?: __('Pemilik')) }}
                                </span>
                            @endif
                        </nav>
                    @else
                        <button type="button" @click="sidebarOpen = true" aria-controls="app-sidebar" :aria-expanded="sidebarOpen.toString()"
                                class="-ml-1 rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                            <span class="sr-only">{{ __('Buka menu') }}</span>
                            <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                        </button>

                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 lg:hidden">
                            <i class="fa-solid fa-leaf text-[#2e7d32]" aria-hidden="true"></i>
                            <span class="text-base font-bold text-slate-900">SIBUCARA<span class="text-[#2e7d32]"> PRO</span></span>
                        </a>

                        <p class="hidden text-sm text-slate-500 lg:block">
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </p>
                    @endif

                    <div class="ml-auto flex shrink-0 items-center sm:gap-3 {{ $isPemilik ? 'gap-1.5' : 'gap-2' }}">
                        @if ($isPemilik)
                            <button type="button" @click="bukaPencarian()" aria-label="{{ __('Cari menu') }}"
                                aria-haspopup="dialog" aria-controls="pencarian-menu-pemilik" aria-keyshortcuts="Control+K Meta+K"
                                class="flex size-11 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-700 sm:w-auto sm:gap-2.5 sm:px-3">
                                <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                                <span class="hidden text-sm font-medium sm:inline">{{ __('Cari menu') }}</span>
                                <kbd class="hidden rounded-md border border-slate-200 bg-white px-1.5 py-0.5 font-sans text-[11px] text-slate-500 md:inline" aria-hidden="true">Ctrl K</kbd>
                            </button>
                        @endif
                        @if ($notifRoute)
                            @if ($authUser->isPemilik())
                                <div class="relative" x-data="{ open: false }" @keydown.escape="if (open) { open = false; $refs.pemicuPengajuan.focus() }" @click.outside="open = false">
                                    <button type="button" x-ref="pemicuPengajuan" title="{{ __('Pengajuan Mandor') }}"
                                            aria-label="{{ __('Pengajuan Mandor') }}" aria-expanded="false"
                                            aria-controls="pemilik-unread-applications"
                                            @click="open = !open" :aria-expanded="open.toString()"
                                            class="relative grid size-11 place-items-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-700 {{ request()->routeIs('pemilik.pengajuan-mandor.*') ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'bg-white' }}">
                                        <i class="fa-solid fa-user-clock text-sm" aria-hidden="true"></i>
                                        @if ($jumlahPengajuanMandorBelumDilihat > 0)
                                            <span class="absolute -right-1 -top-1 flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold leading-none text-white">
                                                {{ $jumlahPengajuanMandorBelumDilihat > 9 ? '9+' : $jumlahPengajuanMandorBelumDilihat }}
                                            </span>
                                        @endif
                                    </button>

                                    <div id="pemilik-unread-applications" x-cloak x-show="open" x-transition
                                         class="fixed inset-x-3 top-[4.25rem] z-50 max-h-[calc(100dvh-5rem)] overflow-y-auto overscroll-contain rounded-xl border border-slate-200 bg-white shadow-xl sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80">
                                        <div class="border-b border-slate-100 px-4 py-3">
                                            <p class="text-sm font-semibold text-slate-900">{{ __('Pengajuan Mandor') }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $jumlahPengajuanMandorBelumDilihat }} {{ __('pengajuan belum dilihat') }}</p>
                                        </div>

                                        @forelse ($pengajuanMandorBelumDilihat as $pengajuan)
                                            <a href="{{ route('pemilik.pengajuan-mandor.show', $pengajuan) }}"
                                               class="block border-b border-slate-100 px-4 py-3 transition hover:bg-green-50">
                                                <span class="block truncate text-sm font-medium text-slate-800">{{ $pengajuan->user->name }}</span>
                                                <span class="mt-1 block truncate text-xs text-slate-500">{{ $pengajuan->pertanian->nama_pertanian }}</span>
                                            </a>
                                        @empty
                                            <p class="px-4 py-5 text-center text-sm text-slate-500">{{ __('Tidak ada pengajuan baru.') }}</p>
                                        @endforelse

                                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                                            <a href="{{ route('pemilik.pengajuan-mandor.index') }}"
                                               class="text-xs font-semibold text-[#2e7d32] hover:underline">
                                                {{ __('Lihat semua pengajuan') }}
                                            </a>
                                            <a href="{{ route($notifRoute) }}"
                                               class="text-xs font-medium text-slate-500 hover:text-slate-700">
                                               {{ __('Buka notifikasi') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($authUser->isMandor() || $authUser->isPekerja())
                                @php
                                    $notifikasiUpdateRoute = $authUser->isMandor()
                                        ? 'mandor.notifikasi.update'
                                        : 'pekerja.notifikasi.update';
                                @endphp
                                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
                                    <button type="button" title="{{ __('Notifikasi') }}"
                                            aria-label="{{ __('Notifikasi') }}" aria-expanded="false"
                                            aria-controls="role-unread-notifications" aria-haspopup="true"
                                            @click="open = !open" :aria-expanded="open.toString()"
                                            class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-green-200 hover:bg-green-50 hover:text-[#2e7d32] {{ request()->routeIs($authUser->role.'.notifikasi.*') ? 'border-green-200 bg-green-50 text-[#2e7d32]' : '' }}">
                                        <span class="sr-only">{{ __('Notifikasi') }}</span>
                                        <i class="fa-regular fa-bell" aria-hidden="true"></i>
                                        @if ($jumlahNotifikasiBelumDibaca > 0)
                                            <span class="absolute -right-1 -top-1 flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold leading-none text-white">
                                                {{ $jumlahNotifikasiBelumDibaca > 9 ? '9+' : $jumlahNotifikasiBelumDibaca }}
                                            </span>
                                        @endif
                                    </button>

                                    <div id="role-unread-notifications" x-cloak x-show="open" x-transition
                                         class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                                        <div class="border-b border-slate-100 px-4 py-3">
                                            <p class="text-sm font-semibold text-slate-900">{{ __('Notifikasi') }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $jumlahNotifikasiBelumDibaca }} {{ __('belum dibaca') }}</p>
                                        </div>

                                        @forelse ($notifikasisBelumDibaca as $notifikasi)
                                            <form method="POST" action="{{ route($notifikasiUpdateRoute, $notifikasi) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="block w-full border-b border-slate-100 px-4 py-3 text-left transition hover:bg-green-50">
                                                    <span class="block truncate text-sm font-medium text-slate-800">{{ $notifikasi->judul }}</span>
                                                    <span class="mt-1 block text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($notifikasi->pesan, 100) }}</span>
                                                    <span class="mt-2 block text-xs font-semibold text-[#2e7d32]">{{ __('Tandai dibaca') }}</span>
                                                </button>
                                            </form>
                                        @empty
                                            <p class="px-4 py-5 text-center text-sm text-slate-500">{{ __('Tidak ada notifikasi baru.') }}</p>
                                        @endforelse

                                        <div class="px-4 py-3 text-right">
                                            <a href="{{ route($notifRoute) }}" class="text-xs font-semibold text-[#2e7d32] hover:underline">
                                                {{ __('Lihat semua notifikasi') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route($notifRoute) }}" title="{{ __('Notifikasi') }}"
                                   class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-green-200 hover:bg-green-50 hover:text-[#2e7d32] {{ request()->routeIs(str_replace('.index', '.*', $notifRoute)) ? 'border-green-200 bg-green-50 text-[#2e7d32]' : '' }}">
                                    <span class="sr-only">{{ __('Notifikasi') }}</span>
                                    <i class="fa-regular fa-bell" aria-hidden="true"></i>
                                </a>
                            @endif
                        @endif

                        <!-- Menu pengguna -->
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" @if ($isPemilik)
                                        aria-label="{{ __('Menu akun') }}" aria-expanded="false" :aria-expanded="open.toString()"
                                        @keydown.escape.window="if (open) { open = false; $el.focus() }"
                                        @endif
                                        class="flex items-center rounded-xl text-left transition hover:bg-slate-50 {{ $isPemilik ? 'min-h-11 min-w-11 justify-center gap-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-700 sm:p-1 sm:pr-2.5' : 'gap-3 p-1 pr-2' }}">
                                    <span class="flex shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-[#2e7d32] {{ $isPemilik ? 'size-9' : 'h-10 w-10' }}">{{ $initials }}</span>
                                    <span class="hidden min-w-0 sm:block">
                                        <span class="block max-w-[10rem] truncate text-sm font-semibold text-slate-900">{{ $authUser->name }}</span>
                                        <span class="block text-xs text-slate-500">{{ $roleLabel }}</span>
                                    </span>
                                    <i class="fa-solid fa-chevron-down hidden text-xs text-slate-400 sm:block" aria-hidden="true"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="border-b border-slate-100 px-4 py-3">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $authUser->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $authUser->email }}</p>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')">
                                    <i class="fa-regular fa-user me-2 w-4 text-slate-400" aria-hidden="true"></i>{{ __('Profil') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 transition hover:bg-red-50 focus:bg-red-50 focus:outline-none">
                                        <i class="fa-solid fa-arrow-right-from-bracket me-2 w-4" aria-hidden="true"></i>{{ __('Keluar') }}
                                    </button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </header>

            <main @if ($isPemilik) id="konten-utama" tabindex="-1" @endif class="flex-1 pb-10 {{ $isPemilik ? 'scroll-mt-20 focus:outline-none' : '' }}">
                <!-- Judul halaman -->
                @isset($header)
                    <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
                        <div class="break-words [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:leading-tight [&_h2]:text-slate-900 sm:[&_h2]:text-[1.75rem]">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <!-- Flash Message (global) -->
                @if (collect(['success', 'error', 'warning', 'info'])->contains(fn ($k) => session()->has($k)))
                    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 pt-5 sm:px-6 lg:px-8">
                        <x-flash />
                    </div>
                @endif

                <x-ringkasan-validasi />
                {{ $slot }}
            </main>

            <footer class="border-t border-slate-200/70 px-4 py-4 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
                SIBUCARA PRO • {{ __('Sistem Manajemen Pertanian Digital') }}
            </footer>
        </div>
    </body>
</html>
