{{--
    Dashboard Mandor (desain SIBUCARA PRO).
    Wajib dari controller : $ringkasan (kegiatan, tugas, stok, panen, penjualan, pemasukan) — sudah ada.
    Opsional (tampil otomatis jika dikirim controller):
      - $tugasHariIni : koleksi Tugas (judul_tugas, status, ditugaskanKe, budidaya.tanaman)
      - $cuaca        : array cuaca (bentuk sama dengan halaman Cuaca)
      - $ringkasan['tugas_selesai'] : jumlah tugas selesai (untuk progress)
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
    $route = fn (string $name) => Route::has($name) ? route($name) : null;

    $totalTugas = (int) ($r['tugas'] ?? 0);
    $adaProgress = array_key_exists('tugas_selesai', $r) && $totalTugas > 0;
    $tugasSelesai = (int) ($r['tugas_selesai'] ?? 0);
    $persen = $adaProgress ? min(100, (int) round($tugasSelesai / $totalTugas * 100)) : 0;

    $statusStyle = [
        'selesai'     => ['bg-green-50', 'bg-green-100 text-[#2e7d32]', 'text-[#2e7d32]', 'fa-circle-check'],
        'berlangsung' => ['bg-blue-50', 'bg-blue-100 text-blue-700', 'text-blue-600', 'fa-seedling'],
        'terjadwal'   => ['bg-orange-50', 'bg-orange-100 text-orange-700', 'text-orange-600', 'fa-clock'],
    ];
    $statusLabel = class_exists(\App\Models\Tugas::class) && defined(\App\Models\Tugas::class.'::STATUSES')
        ? \App\Models\Tugas::STATUSES : [];
    $daftarTugas = isset($tugasHariIni) ? collect($tugasHariIni)->take(5) : null;
@endphp

<x-app-layout title="Dashboard Mandor">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 pt-6 sm:gap-6 sm:px-6 sm:pt-8 lg:px-8">

        <!-- Judul + aksi -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm text-slate-500">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
                <h2 class="mt-1 text-2xl font-bold leading-tight text-[#0f3d2e] sm:text-[1.75rem]">{{ __('Dashboard Mandor') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Pantau pekerjaan lapangan dan koordinasi pekerja.') }}</p>
            </div>
            @if (Route::has('mandor.tugas.create'))
                <a href="{{ route('mandor.tugas.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#2e7d32] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> {{ __('Buat Tugas') }}
                </a>
            @endif
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
            <x-dash.stat-card :label="__('Kegiatan Budidaya')" :value="$num($r['kegiatan'] ?? 0)" icon="fa-leaf"
                :note="__('Kegiatan tercatat')" :href="$route('mandor.kegiatan.index')" />
            <x-dash.stat-card :label="__('Tugas Pekerja')" :value="$num($totalTugas)" icon="fa-clipboard-check" tone="orange"
                :note="$adaProgress ? $num(max(0, $totalTugas - $tugasSelesai)).' '.__('belum selesai') : __('Total tugas')"
                :href="$route('mandor.tugas.index')" />
            <x-dash.stat-card :label="__('Stok')" :value="$num($r['stok'] ?? 0)" icon="fa-box" tone="yellow"
                :note="__('Item stok')" note-tone="slate" :href="$route('mandor.stok.index')" />
            <x-dash.stat-card :label="__('Panen')" :value="$num($r['panen'] ?? 0)" icon="fa-basket-shopping" tone="blue"
                :note="__('Data panen')" note-tone="slate" :href="$route('mandor.panen.index')" />
        </div>

        <!-- Tugas + Cuaca -->
        <div class="grid grid-cols-1 gap-5 sm:gap-6 xl:grid-cols-3">
            <x-dash.panel class="xl:col-span-2" :title="__('Tugas Hari Ini')" :subtitle="__('Pantau pekerjaan pekerja')"
                :action-label="__('Lihat Semua')" :action-href="$route('mandor.tugas.index')">
                @if ($daftarTugas && $daftarTugas->isNotEmpty())
                    <ul class="flex flex-col gap-3">
                        @foreach ($daftarTugas as $tugas)
                            @php
                                [$bg, $badge, $iconColor, $icon] = $statusStyle[$tugas->status] ?? ['bg-slate-50', 'bg-slate-100 text-slate-600', 'text-slate-500', 'fa-clipboard'];
                                $pekerja = $tugas->ditugaskanKe?->name;
                                $tanaman = $tugas->budidaya?->tanaman?->nama_tanaman;
                            @endphp
                            <li>
                                <a href="{{ Route::has('mandor.tugas.show') ? route('mandor.tugas.show', $tugas) : '#' }}"
                                   class="flex items-center gap-3 rounded-xl p-3 transition hover:ring-1 hover:ring-slate-200 sm:gap-4 sm:p-4 {{ $bg }}">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white {{ $iconColor }}">
                                        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-slate-900">{{ $tugas->judul_tugas }}</span>
                                        <span class="block truncate text-xs text-slate-500">{{ collect([$pekerja, $tanaman])->filter()->implode(' • ') ?: '-' }}</span>
                                        <span class="mt-1.5 inline-block rounded-full px-2 py-0.5 text-[11px] font-medium sm:hidden {{ $badge }}">
                                            {{ $statusLabel[$tugas->status] ?? ucfirst((string) $tugas->status) }}
                                        </span>
                                    </span>
                                    <span class="hidden shrink-0 rounded-full px-2.5 py-1 text-xs font-medium sm:inline-block {{ $badge }}">
                                        {{ $statusLabel[$tugas->status] ?? ucfirst((string) $tugas->status) }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-dash.empty icon="fa-clipboard-check" :message="__('Lihat dan kelola tugas pekerja di halaman Tugas.')"
                        :action-label="__('Buka daftar tugas')" :action-href="$route('mandor.tugas.index')" />
                @endif
            </x-dash.panel>

            <x-dash.panel :title="__('Informasi Cuaca')" :subtitle="__('Kondisi hari ini')">
                <x-dash.weather :cuaca="$cuaca ?? null" :href="$route('mandor.cuaca.index')" />
            </x-dash.panel>
        </div>

        <!-- Progress / ringkasan usaha -->
        @if ($adaProgress)
            <x-dash.panel :title="__('Perkembangan Pekerjaan')" :subtitle="__('Progres penyelesaian tugas')"
                :action-label="__('Monitoring')" :action-href="$route('mandor.monitoring-pekerjaan.index')">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-slate-600">{{ __('Tugas selesai') }}</span>
                    <span class="text-xl font-bold text-[#2e7d32]">{{ $persen }}%</span>
                </div>
                <div class="mt-2 h-3 w-full overflow-hidden rounded-full bg-slate-100" role="progressbar"
                     aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-[#2e7d32]" style="width: {{ $persen }}%"></div>
                </div>
                <div class="mt-2 flex justify-between text-xs text-slate-500">
                    <span>{{ $num($tugasSelesai) }} {{ __('selesai') }}</span>
                    <span>{{ $num(max(0, $totalTugas - $tugasSelesai)) }} {{ __('belum selesai') }}</span>
                </div>
            </x-dash.panel>
        @endif

        <x-dash.panel :title="__('Ringkasan Usaha')" :subtitle="__('Hasil panen dan penjualan')"
            :action-label="__('Laporan Pertanian')" :action-href="$route('mandor.laporan-pertanian.index')">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-600"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">{{ __('Transaksi Penjualan') }}</p>
                        <p class="text-lg font-bold text-slate-900">{{ $num($r['penjualan'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-green-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#2e7d32]"><i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="text-xs text-[#2e7d32]">{{ __('Pemasukan') }}</p>
                        <p class="break-words text-lg font-bold text-[#1b5e20]">{{ $rupiah($r['pemasukan'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-yellow-600"><i class="fa-solid fa-wheat-awn" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">{{ __('Data Panen') }}</p>
                        <p class="text-lg font-bold text-slate-900">{{ $num($r['panen'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </x-dash.panel>
    </div>
</x-app-layout>
