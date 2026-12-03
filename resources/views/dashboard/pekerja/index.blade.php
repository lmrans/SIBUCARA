{{--
    Dashboard Pekerja (desain SIBUCARA PRO).
    Dari controller (sudah ada): $tugasAktif, $tugasSelesai, $laporanPerluTindakLanjut,
    $notifikasiBelumDibaca, $jadwals, $pengajuanTerbaru, $statuses.
    Opsional: $cuaca (bentuk sama dengan halaman Cuaca).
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
    $ikonJadwal = ['fa-droplet', 'fa-seedling', 'fa-spa', 'fa-magnifying-glass', 'fa-leaf'];
@endphp

<x-app-layout title="Dashboard Pekerja">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 pt-6 sm:gap-6 sm:px-6 sm:pt-8 lg:px-8">

        <div>
            <h2 class="text-2xl font-bold leading-tight text-slate-900 sm:text-[1.75rem]">{{ __('Dashboard Pekerja') }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Pantau tugas dan pekerjaan pertanian Anda') }}</p>
        </div>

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
                                $waktu =
                                    substr((string) $jadwal->waktu_mulai, 0, 5) .
                                    ($jadwal->waktu_selesai ? ' - ' . substr($jadwal->waktu_selesai, 0, 5) : '');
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
                                        {{ $waktu }} •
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
    </div>
</x-app-layout>
