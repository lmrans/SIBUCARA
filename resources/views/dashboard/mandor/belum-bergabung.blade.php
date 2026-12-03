@php
    $pengajuan = $pengajuanTerbaru ?? null;
    $status = $pengajuan?->status;
    $statusLabel = $status ? ($statuses[$status] ?? ucfirst((string) $status)) : null;
    $firstName = \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first();
    $statusStyle = match ($status) {
        'menunggu' => [
            'badge' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            'icon' => 'fa-hourglass-half',
            'icon-box' => 'bg-amber-50 text-amber-600',
        ],
        'ditolak' => [
            'badge' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
            'icon' => 'fa-circle-xmark',
            'icon-box' => 'bg-rose-50 text-rose-600',
        ],
        'diputus' => [
            'badge' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
            'icon' => 'fa-user-slash',
            'icon-box' => 'bg-rose-50 text-rose-600',
        ],
        'disetujui' => [
            'badge' => 'bg-green-50 text-[#2e7d32] ring-1 ring-inset ring-green-200',
            'icon' => 'fa-circle-check',
            'icon-box' => 'bg-green-50 text-[#2e7d32]',
        ],
        default => [
            'badge' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
            'icon' => 'fa-user-plus',
            'icon-box' => 'bg-slate-100 text-slate-500',
        ],
    };
    $statusMessage = match ($status) {
        'menunggu' => __('Pengajuan Anda sedang menunggu persetujuan pemilik pertanian.'),
        'ditolak' => __('Pengajuan Anda belum disetujui. Anda dapat mengajukan ke pertanian lain.'),
        'diputus' => __('Kontrak Anda dengan pertanian ini telah diputus. Akun Anda tetap aktif dan Anda dapat mengajukan ke pertanian lain.'),
        default => __('Pantau status pengajuan Anda untuk melihat perkembangannya.'),
    };
@endphp

<x-app-layout title="Belum Bergabung ke Pertanian">
    <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 pb-8 pt-5 sm:gap-5 sm:px-6 sm:pb-10 sm:pt-8 lg:px-8">
        <div class="grid gap-4 sm:gap-5 xl:grid-cols-[minmax(0,1.35fr)_minmax(320px,0.65fr)]">
            <section class="relative isolate flex min-h-0 flex-col overflow-hidden rounded-[1.75rem] bg-[#0f3d2e] p-5 text-white shadow-xl shadow-green-900/10 sm:min-h-[27rem] sm:rounded-[2rem] sm:p-9 lg:p-10">
                <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-green-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-28 -left-20 h-72 w-72 rounded-full bg-emerald-300/10 blur-3xl"></div>
                <i class="fa-solid fa-wheat-awn pointer-events-none absolute -bottom-12 -right-8 rotate-[-12deg] text-[13rem] text-white/5" aria-hidden="true"></i>

                <div class="relative flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 text-green-200 ring-1 ring-inset ring-white/15">
                            <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                        </span>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-green-300/80">SIBUCARA</p>
                            <p class="text-sm font-semibold text-white/90">{{ __('Portal Mandor') }}</p>
                        </div>
                    </div>
                    <p class="hidden text-xs font-medium text-green-100/70 sm:block">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                </div>

                <div class="relative mt-8 max-w-2xl sm:mt-12">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-green-100 ring-1 ring-inset ring-white/15">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-300"></span>
                        {{ __('Langkah pertama Anda') }}
                    </span>
                    <p class="mt-4 text-sm font-medium text-green-200">{{ __('Selamat datang') }}, {{ $firstName }} 👋</p>
                    <h2 class="mt-2 text-[1.75rem] font-bold leading-[1.15] tracking-tight sm:text-4xl sm:leading-tight lg:text-[2.75rem]">
                        {{ __('Daftar ke pertanian') }}
                        <span class="text-green-300">{{ __('terlebih dahulu') }}</span>
                    </h2>
                    <p class="mt-4 max-w-xl text-sm leading-6 text-green-50/80 sm:text-base sm:leading-7">
                        {{ __('Dashboard mandor akan terbuka setelah Anda bergabung dan disetujui oleh pemilik pertanian. Mulai dengan memilih pertanian yang membuka rekrutmen mandor.') }}
                    </p>
                </div>

                <div class="relative mt-auto flex flex-col gap-5 pt-6 sm:flex-row sm:items-center sm:pt-8">
                    <a href="{{ route('mandor.pengajuan.index') }}" class="group inline-flex w-full items-center justify-center gap-3 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#1b5e20] shadow-lg shadow-black/10 transition hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#0f3d2e] sm:w-fit">
                        {{ __('Daftar Sekarang') }}
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100 text-[#2e7d32] transition group-hover:translate-x-0.5">
                            <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                        </span>
                    </a>
                    <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-green-100/70">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-halved text-green-300" aria-hidden="true"></i>
                            {{ __('Verifikasi pemilik') }}
                        </span>
                        <span class="h-1 w-1 rounded-full bg-green-300/50"></span>
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-lock-open text-green-300" aria-hidden="true"></i>
                            {{ __('Akses setelah disetujui') }}
                        </span>
                    </div>
                </div>
            </section>

            <aside class="flex min-w-0 flex-col gap-4">
                <section class="relative flex flex-1 flex-col overflow-hidden rounded-3xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#2e7d32] via-green-400 to-emerald-300"></div>

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Status Keanggotaan') }}</p>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">{{ __('Pengajuan Anda') }}</h3>
                        </div>
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $statusStyle['icon-box'] }}">
                            <i class="fa-solid {{ $statusStyle['icon'] }}" aria-hidden="true"></i>
                        </span>
                    </div>

                    @if ($pengajuan)
                        <div class="mt-5 rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $pengajuan->pertanian?->nama_pertanian ?? '-' }}</p>
                                    @if ($pengajuan->pertanian?->lokasi)
                                        <p class="mt-1 flex min-w-0 items-center gap-1.5 text-xs text-slate-500">
                                            <i class="fa-solid fa-location-dot text-[10px] text-[#2e7d32]" aria-hidden="true"></i>
                                            <span class="truncate">{{ $pengajuan->pertanian->lokasi }}</span>
                                        </p>
                                    @endif
                                </div>
                                <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $statusStyle['badge'] }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            <p class="mt-3 text-xs leading-5 text-slate-500">{{ $statusMessage }}</p>

                            @if ($pengajuan->tanggal_pengajuan)
                                <div class="mt-3 flex items-center gap-1.5 border-t border-slate-200/70 pt-3 text-[11px] text-slate-400">
                                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                    {{ __('Diajukan') }} {{ $pengajuan->tanggal_pengajuan->locale('id')->translatedFormat('d M Y') }}
                                </div>
                            @endif
                        </div>

                        @if ($status === 'menunggu')
                            <div class="mt-5">
                                <div class="flex items-center justify-between text-[11px] font-medium text-slate-400">
                                    <span class="text-[#2e7d32]">{{ __('Diajukan') }}</span>
                                    <span class="text-amber-600">{{ __('Verifikasi') }}</span>
                                    <span>{{ __('Aktif') }}</span>
                                </div>
                                <div class="mt-2 flex gap-1.5">
                                    <span class="h-1.5 flex-1 rounded-full bg-[#2e7d32]"></span>
                                    <span class="h-1.5 flex-1 rounded-full bg-amber-400"></span>
                                    <span class="h-1.5 flex-1 rounded-full bg-slate-200"></span>
                                </div>
                            </div>
                        @elseif ($status === 'ditolak')
                            <div class="mt-5 rounded-xl bg-rose-50 p-3 text-xs leading-5 text-rose-700">
                                {{ __('Silakan pilih pertanian lain dan ajukan kembali saat Anda siap.') }}
                            </div>
                        @elseif ($status === 'diputus')
                            <div class="mt-5 rounded-xl bg-rose-50 p-3 text-xs leading-5 text-rose-700">
                                {{ __('Silakan pilih pertanian lain dan ajukan kembali kapan saja tanpa membuat akun baru.') }}
                            </div>
                        @endif
                    @else
                        <div class="mt-5 flex flex-1 flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-8 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm">
                                <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
                            </span>
                            <p class="mt-3 text-sm font-semibold text-slate-800">{{ __('Belum ada pengajuan') }}</p>
                            <p class="mt-1 max-w-xs text-xs leading-5 text-slate-500">{{ __('Pilih pertanian yang tersedia untuk memulai proses bergabung.') }}</p>
                        </div>
                    @endif

                    <div class="mt-auto pt-5">
                        <a href="{{ route('mandor.pengajuan.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-green-200 hover:bg-green-50 hover:text-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                            {{ $pengajuan ? __('Lihat Semua Pengajuan') : __('Lihat Pertanian Tersedia') }}
                            <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>

                <div class="flex items-start gap-3 rounded-2xl border border-green-100 bg-green-50/70 p-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#2e7d32] shadow-sm">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    </span>
                    <p class="text-xs leading-5 text-green-900/80">
                        {{ __('Dashboard akan terbuka otomatis setelah pengajuan Anda disetujui.') }}
                    </p>
                </div>
            </aside>
        </div>

        <section class="rounded-3xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#2e7d32]">{{ __('Alur Bergabung') }}</p>
                    <h3 class="mt-1 text-xl font-bold text-slate-900">{{ __('Tiga langkah menuju dashboard mandor') }}</h3>
                </div>
                <p class="max-w-sm text-sm leading-6 text-slate-500">{{ __('Prosesnya singkat dan transparan. Anda bisa memantau status kapan saja.') }}</p>
            </div>

            <ol class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <li class="group relative overflow-hidden rounded-2xl border border-slate-200/70 bg-slate-50/60 p-4 transition hover:-translate-y-0.5 hover:border-green-200 hover:bg-white hover:shadow-md">
                    <span class="pointer-events-none absolute right-3 top-2 text-4xl font-black text-slate-200/80">01</span>
                    <span class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#2e7d32] shadow-sm">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                    </span>
                    <h4 class="relative mt-4 text-sm font-bold text-slate-900">{{ __('Ajukan Bergabung') }}</h4>
                    <p class="relative mt-1 text-xs leading-5 text-slate-500">{{ __('Pilih pertanian yang membuka rekrutmen mandor.') }}</p>
                </li>
                <li class="group relative overflow-hidden rounded-2xl border border-slate-200/70 bg-slate-50/60 p-4 transition hover:-translate-y-0.5 hover:border-green-200 hover:bg-white hover:shadow-md">
                    <span class="pointer-events-none absolute right-3 top-2 text-4xl font-black text-slate-200/80">02</span>
                    <span class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm">
                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                    </span>
                    <h4 class="relative mt-4 text-sm font-bold text-slate-900">{{ __('Menunggu Verifikasi') }}</h4>
                    <p class="relative mt-1 text-xs leading-5 text-slate-500">{{ __('Pemilik pertanian akan meninjau pengajuan Anda.') }}</p>
                </li>
                <li class="group relative overflow-hidden rounded-2xl border border-slate-200/70 bg-slate-50/60 p-4 transition hover:-translate-y-0.5 hover:border-green-200 hover:bg-white hover:shadow-md">
                    <span class="pointer-events-none absolute right-3 top-2 text-4xl font-black text-slate-200/80">03</span>
                    <span class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm">
                        <i class="fa-solid fa-lock-open" aria-hidden="true"></i>
                    </span>
                    <h4 class="relative mt-4 text-sm font-bold text-slate-900">{{ __('Dashboard Terbuka') }}</h4>
                    <p class="relative mt-1 text-xs leading-5 text-slate-500">{{ __('Setelah disetujui, semua fitur dashboard mandor tersedia.') }}</p>
                </li>
            </ol>
        </section>
    </div>
</x-app-layout>
