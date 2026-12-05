{{--
    Dashboard Pekerja (desain SIBUCARA PRO).
    Dari controller (sudah ada): $tugasAktif, $tugasSelesai, $laporanPerluTindakLanjut,
    $notifikasiBelumDibaca, $jadwals, $pengajuanTerbaru, $statuses,
    $sudahBergabung, $lahanTersedia. Opsional: $cuaca (bentuk sama dengan halaman Cuaca).
--}}
@php
    $num = fn($v) => number_format((float) ($v ?? 0), 0, ',', '.');
    $route = fn(string $name) => Route::has($name) ? route($name) : null;
    $firstName = \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first();
    $daftarJadwal = collect($jadwals ?? [])->take(5);
    $pengajuan = $pengajuanTerbaru ?? null;
    $statusPengajuan = $pengajuan
        ? ($statuses ?? [])[$pengajuan->status] ?? ucfirst((string) $pengajuan->status)
        : null;
    $badgePengajuan = match ($pengajuan?->status) {
        'disetujui' => 'bg-green-100 text-[#2e7d32]',
        'ditolak', 'diputus' => 'bg-red-100 text-red-700',
        default => 'bg-yellow-100 text-yellow-800',
    };
    $pengajuanMenunggu = $pengajuan?->status === 'menunggu';
    $teksPencarianLahan = ($lahanTersedia ?? collect())->mapWithKeys(
        fn($lahan) => [$lahan->id => \Illuminate\Support\Str::lower(trim($lahan->nama_pertanian . ' ' . ($lahan->lokasi ?? '')))],
    );
    $ikonJadwal = ['fa-droplet', 'fa-seedling', 'fa-spa', 'fa-magnifying-glass', 'fa-leaf'];
@endphp

<x-app-layout title="Dashboard Pekerja">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 pt-6 sm:gap-6 sm:px-6 sm:pt-8 lg:px-8">

        <div>
            <h2 class="text-2xl font-bold leading-tight text-slate-900 sm:text-[1.75rem]">{{ __('Dashboard Pekerja') }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Pantau tugas dan pekerjaan pertanian Anda') }}</p>
        </div>

        @if (! $sudahBergabung)
            <section
                class="overflow-hidden rounded-2xl border border-amber-200 bg-gradient-to-br from-amber-50 via-white to-green-50/60 shadow-sm">
                <div class="flex flex-col gap-5 p-5 sm:p-7">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-lg text-amber-700">
                            <i class="fa-solid fa-user-clock" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">
                                {{ __('Status Keanggotaan') }}</p>
                            <h3 class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">
                                {{ __('Anda belum terdaftar di pertanian manapun') }}</h3>
                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                {{ __('Data tugas, jadwal, dan laporan akan muncul setelah pengajuan Anda disetujui oleh Mandor pertanian.') }}
                            </p>
                        </div>
                    </div>

                    @if ($pengajuanMenunggu && $pengajuan?->pertanian)
                        <div
                            class="flex flex-col gap-3 rounded-xl border border-blue-200 bg-blue-50/80 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-clock mt-0.5 text-blue-600" aria-hidden="true"></i>
                                <p class="text-sm text-blue-900">
                                    {{ __('Pengajuan Anda ke') }}
                                    <span class="font-semibold">{{ $pengajuan->pertanian->nama_pertanian }}</span>
                                    {{ __('sedang menunggu verifikasi Mandor.') }}
                                </p>
                            </div>
                            <a href="{{ route('pekerja.pengajuan.index') }}"
                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-white px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                                {{ __('Lihat Status Pengajuan') }}
                            </a>
                        </div>
                    @endif

                    <div class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5"
                        x-data="{ pencarian: '', daftar: @js($teksPencarianLahan) }">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-slate-900">{{ __('Lahan yang bisa Anda ajukan') }}</h4>
                                    @if ($lahanTersedia->isNotEmpty())
                                        <span
                                            class="rounded-full bg-green-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#2e7d32]">
                                            {{ $lahanTersedia->count() }} {{ __('lahan') }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ __('Pilih lahan yang sesuai, lalu kirim pengajuan bergabung.') }}</p>
                            </div>

                            @if ($lahanTersedia->isNotEmpty())
                                <label class="relative block w-full shrink-0 sm:w-72">
                                    <span class="sr-only">{{ __('Cari lahan') }}</span>
                                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"
                                        aria-hidden="true"></i>
                                    <input type="search" x-model="pencarian" placeholder="{{ __('Cari nama atau lokasi lahan...') }}"
                                        class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-9 pr-9 text-sm text-slate-700 placeholder:text-slate-400 focus:border-green-600 focus:bg-white focus:ring-green-600">
                                    <button type="button" x-show="pencarian" x-cloak @click="pencarian = ''"
                                        class="absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-200 hover:text-slate-600"
                                        aria-label="{{ __('Hapus pencarian') }}">
                                        <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
                                    </button>
                                </label>
                            @endif
                        </div>

                        @if ($lahanTersedia->isNotEmpty())
                            <ul class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
                                @foreach ($lahanTersedia as $lahan)
                                    <li class="min-w-0"
                                        x-show="! pencarian || daftar[{{ $lahan->id }}].includes(pencarian.toLowerCase())"
                                        x-transition.opacity.duration.150ms>
                                        <a href="{{ route('pekerja.pengajuan.create', ['pertanian_id' => $lahan->id]) }}"
                                            class="group flex h-full min-w-0 flex-col rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-green-300 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-green-600 focus-visible:ring-offset-2">
                                            <div class="flex items-start justify-between gap-3">
                                                <span
                                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-green-100 to-lime-50 text-lg text-[#2e7d32] ring-1 ring-green-100">
                                                    <i class="fa-solid fa-leaf" aria-hidden="true"></i>
                                                </span>
                                                <span
                                                    class="rounded-full bg-green-50 px-2.5 py-1 text-[11px] font-semibold text-[#2e7d32]">
                                                    {{ __('Tersedia') }}
                                                </span>
                                            </div>

                                            <div class="mt-3 min-w-0">
                                                <h5 class="truncate text-base font-bold text-slate-900">
                                                    {{ $lahan->nama_pertanian }}</h5>
                                                <p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                                                    <i class="fa-solid fa-location-dot text-[#2e7d32]"
                                                        aria-hidden="true"></i>
                                                    <span class="truncate">{{ $lahan->lokasi ?: __('Lokasi belum diisi') }}</span>
                                                </p>
                                            </div>

                                            @if (filled($lahan->deskripsi))
                                                <p class="mt-3 text-xs leading-relaxed text-slate-500">
                                                    {{ \Illuminate\Support\Str::limit($lahan->deskripsi, 110) }}</p>
                                            @endif

                                            <div class="mt-3 mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-2.5 py-1.5">
                                                    <i class="fa-solid fa-expand text-slate-400" aria-hidden="true"></i>
                                                    {{ $lahan->luasLahanTerformat() }}
                                                </span>
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-2.5 py-1.5">
                                                    <i class="fa-solid fa-users text-slate-400" aria-hidden="true"></i>
                                                    {{ $lahan->anggota_count ?? 0 }} {{ __('anggota') }}
                                                </span>
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 px-2.5 py-1.5 text-green-700">
                                                    <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                                    {{ $lahan->kuota_pekerja === null ? __('Tanpa batas') : max($lahan->kuota_pekerja - $lahan->pekerja_aktif_count, 0).' '.__('lowongan') }}
                                                </span>
                                            </div>
                                            <p class="mb-4 text-xs text-slate-500">
                                                {{ __('Rentang usia') }}: {{ $lahan->usia_pekerja_min }}–{{ $lahan->usia_pekerja_max }} {{ __('tahun') }}
                                            </p>

                                            <div
                                                class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                                <span class="text-xs font-semibold text-[#2e7d32]">
                                                    {{ __('Lamar lahan ini') }}</span>
                                                <span
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50 text-[#2e7d32] transition group-hover:bg-[#2e7d32] group-hover:text-white">
                                                    <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <div x-cloak
                                x-show="pencarian !== '' && !Object.values(daftar).some(teks => teks.includes(pencarian.toLowerCase()))"
                                class="mt-4 flex flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-8 text-center">
                                <i class="fa-solid fa-magnifying-glass text-xl text-slate-300" aria-hidden="true"></i>
                                <p class="text-sm font-medium text-slate-600">{{ __('Lahan tidak ditemukan') }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ __('Coba gunakan nama atau lokasi lahan yang lain.') }}</p>
                            </div>
                        @else
                            <div
                                class="mt-4 flex flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-6 text-center">
                                <i class="fa-solid fa-seedling text-xl text-slate-300" aria-hidden="true"></i>
                                <p class="text-sm text-slate-500">
                                    {{ __('Belum ada lowongan pekerja yang tersedia untuk diajukan saat ini.') }}</p>
                            </div>
                        @endif

                        <div
                            class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-500">
                                {{ __('Setiap pengajuan akan diverifikasi oleh Mandor pertanian.') }}</p>
                            <a href="{{ $lahanTersedia->isNotEmpty() ? route('pekerja.pengajuan.create') : route('pekerja.pengajuan.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2e7d32] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5e20]">
                                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                {{ $lahanTersedia->isNotEmpty() ? __('Ajukan Bergabung') : __('Lihat Pengajuan Saya') }}
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @else
            <!-- Banner -->
            <section
                class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2e7d32] to-[#43a047] px-5 py-6 text-white shadow-sm sm:px-7 sm:py-7">
            <i class="fa-solid fa-seedling pointer-events-none absolute -right-2 -top-4 text-[7rem] text-white/10"
                aria-hidden="true"></i>
            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="text-xl font-bold sm:text-2xl">{{ __('Selamat datang') }}, {{ $firstName }} 👋</h3>
                    <p class="mt-1 text-sm text-green-50/90">
                        {{ __('Kelola tugas dan pantau pekerjaan Anda di pertanian.') }}</p>
                </div>
                <div class="shrink-0 text-sm sm:text-right">
                    <p>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                    @if ($pengajuan?->status === 'disetujui' && $pengajuan->pertanian)
                        <p class="mt-0.5 font-semibold">{{ $pengajuan->pertanian->nama_pertanian }}</p>
                    @endif
                </div>
            </div>
        </section>

        <!-- Statistik -->
        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
            <x-dash.stat-card :label="__('Tugas Aktif')" :value="$num($tugasAktif ?? 0)" icon="fa-clipboard-list" :note="__('Tugas yang harus dikerjakan')"
                note-tone="slate" :href="$route('pekerja.tugas.index')" />
            <x-dash.stat-card :label="__('Selesai')" :value="$num($tugasSelesai ?? 0)" icon="fa-check" :note="__('Tugas telah selesai')" note-tone="slate" />
            <x-dash.stat-card :label="__('Laporan Perlu Revisi')" :value="$num($laporanPerluTindakLanjut ?? 0)" icon="fa-file-pen" :tone="($laporanPerluTindakLanjut ?? 0) > 0 ? 'orange' : 'green'"
                :note="__('Perlu tindak lanjut')" note-tone="slate" :href="$route('pekerja.laporan.index')" />
            <x-dash.stat-card :label="__('Notifikasi')" :value="$num($notifikasiBelumDibaca ?? 0)" icon="fa-bell" tone="yellow" :note="__('Belum dibaca')"
                note-tone="slate" :href="$route('pekerja.notifikasi.index')" />
        </div>

        <div class="grid grid-cols-1 gap-5 sm:gap-6 xl:grid-cols-3">
            <!-- Jadwal -->
            <x-dash.panel class="xl:col-span-2" :title="__('Jadwal Mendatang')" :subtitle="__('Pekerjaan yang dijadwalkan untuk Anda')" :action-label="__('Lihat Semua')"
                :action-href="$route('pekerja.jadwal.index')">
                @if ($daftarJadwal->isNotEmpty())
                    <ul class="flex flex-col divide-y divide-slate-100">
                        @foreach ($daftarJadwal as $jadwal)
                            @php
                                $tanggal = $jadwal->tanggal;
                                $isToday = $tanggal && $tanggal->isToday();
                                $link =
                                    $jadwal->tugas && Route::has('pekerja.tugas.show')
                                        ? route('pekerja.tugas.show', $jadwal->tugas)
                                        : null;
                            @endphp
                            <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0 sm:gap-4">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#2e7d32]">
                                    <i class="fa-solid {{ $ikonJadwal[$loop->index % count($ikonJadwal)] }}"
                                        aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    @if ($link)
                                        <a href="{{ $link }}"
                                            class="block truncate text-sm font-semibold text-slate-900 hover:text-[#2e7d32]">{{ $jadwal->tugas?->judul_tugas ?? '-' }}</a>
                                    @else
                                        <p class="truncate text-sm font-semibold text-slate-900">
                                            {{ $jadwal->tugas?->judul_tugas ?? '-' }}</p>
                                    @endif
                                    <p class="truncate text-xs text-slate-500">
                                        <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" /> •
                                        {{ $jadwal->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}
                                    </p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $isToday ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $isToday ? __('Hari ini') : $tanggal?->locale('id')->translatedFormat('d M') ?? '-' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-dash.empty icon="fa-calendar-days" :message="__('Belum ada jadwal mendatang.')" :action-label="__('Lihat tugas saya')" :action-href="$route('pekerja.tugas.index')" />
                @endif
            </x-dash.panel>

            <div class="flex min-w-0 flex-col gap-5 sm:gap-6">
                <!-- Keanggotaan -->
                <x-dash.panel :title="__('Status Keanggotaan')" :subtitle="__('Pengajuan bergabung terbaru')" :action-label="__('Kelola')" :action-href="$route('pekerja.pengajuan.index')">
                    @if ($pengajuan)
                        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#2e7d32]">
                                <i class="fa-solid fa-leaf" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-900">
                                    {{ $pengajuan->pertanian?->nama_pertanian ?? '-' }}</p>
                                <span
                                    class="mt-1 inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgePengajuan }}">{{ $statusPengajuan }}</span>
                            </div>
                        </div>
                    @else
                        <x-dash.empty icon="fa-user-plus" :message="__('Anda belum mengajukan bergabung ke pertanian.')" :action-label="__('Ajukan sekarang')" :action-href="$route('pekerja.pengajuan.index')" />
                    @endif
                </x-dash.panel>

                @isset($cuaca)
                    <x-dash.panel :title="__('Cuaca Hari Ini')">
                        <x-dash.weather :cuaca="$cuaca" />
                    </x-dash.panel>
                @endisset
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
