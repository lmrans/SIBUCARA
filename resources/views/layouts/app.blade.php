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
          x-data="{ sidebarOpen: false }"
          :class="sidebarOpen && 'overflow-hidden lg:overflow-auto'"
          @keydown.escape.window="sidebarOpen = false">
        @php
            $authUser = Auth::user();
            $roleLabel = \App\Models\User::ROLES[$authUser->role] ?? ucfirst((string) $authUser->role);
            $initials = collect(preg_split('/\s+/', trim((string) $authUser->name)))
                ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'U';
            $notifRoute = collect(['pemilik', 'mandor', 'pekerja'])
                ->map(fn ($r) => "{$r}.notifikasi.index")
                ->first(fn ($r) => Route::has($r) && str_starts_with($r, (string) $authUser->role.'.'));
        @endphp

        @include('layouts.navigation')

        <div class="flex min-h-screen min-w-0 flex-col lg:pl-64">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/95 backdrop-blur">
                <div class="flex h-16 items-center gap-3 px-4 sm:h-20 sm:px-6 lg:px-8">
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

                    <div class="ml-auto flex items-center gap-2 sm:gap-3">
                        @if ($notifRoute)
                            <a href="{{ route($notifRoute) }}" title="{{ __('Notifikasi') }}"
                               class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-green-200 hover:bg-green-50 hover:text-[#2e7d32] {{ request()->routeIs(str_replace('.index', '.*', $notifRoute)) ? 'border-green-200 bg-green-50 text-[#2e7d32]' : '' }}">
                                <span class="sr-only">{{ __('Notifikasi') }}</span>
                                <i class="fa-regular fa-bell" aria-hidden="true"></i>
                            </a>
                        @endif

                        <!-- Menu pengguna -->
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="flex items-center gap-3 rounded-xl p-1 pr-2 text-left transition hover:bg-slate-50">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-[#2e7d32]">{{ $initials }}</span>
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

            <main class="flex-1 pb-10">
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

                {{ $slot }}
            </main>

            <footer class="border-t border-slate-200/70 px-4 py-4 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
                SIBUCARA PRO • {{ __('Sistem Manajemen Pertanian Digital') }}
            </footer>
        </div>
    </body>
</html>
