@php
    $dashboard = $navigasiPemilik['Ringkasan'][0];
@endphp

<aside id="app-sidebar" x-ref="sidebar" x-effect="$el.inert = !desktop && !sidebarOpen"
    :role="sidebarOpen ? 'dialog' : null" :aria-modal="sidebarOpen ? 'true' : null"
    aria-label="{{ __('Menu Pemilik') }}" @keydown.tab="tahanFokusDrawer($event)"
    class="invisible fixed inset-y-0 left-0 z-50 flex w-[19rem] max-w-[88vw] -translate-x-full flex-col border-r border-emerald-950/10 bg-[#102f28] text-white shadow-xl transition-[transform,visibility] duration-200 motion-reduce:transition-none lg:visible lg:w-[17rem] lg:translate-x-0 lg:shadow-none"
    :class="sidebarOpen && '!visible !translate-x-0'">
    <div class="flex h-[4.5rem] shrink-0 items-center justify-between gap-2 border-b border-white/10 px-4 sm:px-5">
        <a href="{{ route('pemilik.dashboard') }}" class="flex min-w-0 items-center gap-3 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-200">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-200 text-[#102f28]">
                <i class="fa-solid fa-leaf text-lg" aria-hidden="true"></i>
            </span>
            <span class="min-w-0">
                <span class="block text-base font-semibold leading-tight tracking-tight">SIBUCARA <span class="text-emerald-200">PRO</span></span>
                <span class="block text-xs text-emerald-100/75">{{ __('Ruang Pemilik') }}</span>
            </span>
        </a>
        <button type="button" x-ref="tutupDrawer" @click="tutupMenu()"
            class="grid size-11 shrink-0 place-items-center rounded-xl text-emerald-50 transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-200 lg:hidden"
            aria-label="{{ __('Tutup menu') }}">
            <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
        </button>
    </div>

    <nav aria-label="{{ __('Navigasi utama Pemilik') }}" class="sidebar-scroll flex min-h-0 flex-1 flex-col gap-2 overflow-y-auto overscroll-contain px-3 py-4">
        <a href="{{ route($dashboard['route']) }}" @if ($dashboard['aktif']) aria-current="page" @endif
            @class([
                'flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-200',
                'bg-emerald-100 text-[#123c2c]' => $dashboard['aktif'],
                'text-emerald-50 hover:bg-white/10' => ! $dashboard['aktif'],
            ])>
            <i class="fa-solid {{ $dashboard['icon'] }} w-5 shrink-0 text-center" aria-hidden="true"></i>
            {{ __($dashboard['label']) }}
        </a>

        @foreach ($navigasiPemilik as $kelompok => $menu)
            @continue(in_array($kelompok, ['Ringkasan', 'Akun'], true))
            @php
                $kelompokAktif = ($lokasiPemilik['kelompok'] ?? null) === $kelompok;
                $terbuka = $kelompokAktif || ($dashboard['aktif'] && $kelompok === 'Pertanian');
                $punyaPengajuanBaru = $kelompok === 'Keanggotaan' && $jumlahPengajuanMandorBelumDilihat > 0;
            @endphp
            <details class="group rounded-xl open:bg-white/5" @if ($terbuka) open @endif>
                <summary @class([
                    'flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-200 [&::-webkit-details-marker]:hidden',
                    'text-emerald-200' => $kelompokAktif,
                    'text-emerald-50' => ! $kelompokAktif,
                ])>
                    <span class="flex-1">{{ __($kelompok) }}</span>
                    @if ($punyaPengajuanBaru)
                        <span class="size-2 shrink-0 rounded-full bg-amber-300" aria-hidden="true"></span>
                        <span class="sr-only">{{ __('Ada pengajuan Mandor baru') }}</span>
                    @endif
                    <i class="fa-solid fa-chevron-right shrink-0 text-[10px] text-emerald-100/70 transition-transform group-open:rotate-90 motion-reduce:transition-none" aria-hidden="true"></i>
                </summary>
                <ul class="mx-3 mb-2 flex flex-col gap-1 border-l border-emerald-100/20 pl-2">
                    @foreach ($menu as $tautan)
                        <li>
                            <a href="{{ route($tautan['route']) }}" @if ($tautan['aktif']) aria-current="{{ request()->routeIs($tautan['route']) ? 'page' : 'location' }}" @endif
                                @class([
                                    'flex min-h-10 items-center gap-2.5 rounded-lg px-2.5 py-2 text-[13px] leading-snug transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-200',
                                    'bg-emerald-100 font-semibold text-[#123c2c]' => $tautan['aktif'],
                                    'text-emerald-50/85 hover:bg-white/10 hover:text-white' => ! $tautan['aktif'],
                                ])>
                                <i class="fa-solid {{ $tautan['icon'] }} w-4 shrink-0 text-center" aria-hidden="true"></i>
                                <span class="min-w-0 flex-1">{{ __($tautan['label']) }}</span>
                                @if ($tautan['route'] === 'pemilik.pengajuan-mandor.index' && $jumlahPengajuanMandorBelumDilihat > 0)
                                    <span class="rounded-md bg-amber-200 px-1.5 py-0.5 text-xs font-semibold text-amber-950"
                                        aria-label="{{ __(':jumlah pengajuan belum dilihat', ['jumlah' => $jumlahPengajuanMandorBelumDilihat]) }}">
                                        {{ $jumlahPengajuanMandorBelumDilihat > 9 ? '9+' : $jumlahPengajuanMandorBelumDilihat }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
        @endforeach
    </nav>

    <nav aria-label="{{ __('Akun Pemilik') }}" class="grid shrink-0 grid-cols-2 gap-2 border-t border-white/10 p-3">
        @foreach ($navigasiPemilik['Akun'] as $tautan)
            <a href="{{ route($tautan['route']) }}" @if ($tautan['aktif']) aria-current="page" @endif
                @class([
                    'flex min-h-11 items-center justify-center gap-2 rounded-lg px-2 text-xs font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-200',
                    'bg-emerald-100 text-[#123c2c]' => $tautan['aktif'],
                    'text-emerald-50/80 hover:bg-white/10 hover:text-white' => ! $tautan['aktif'],
                ])>
                <i class="fa-solid {{ $tautan['icon'] }}" aria-hidden="true"></i>
                {{ __($tautan['label']) }}
            </a>
        @endforeach
    </nav>
</aside>

<div x-cloak x-show="sidebarOpen" x-transition.opacity.duration.200ms @click="tutupMenu()"
    class="fixed inset-0 z-40 bg-slate-950/55 lg:hidden" aria-hidden="true"></div>

<dialog id="pencarian-menu-pemilik" x-ref="dialogMenu" aria-labelledby="judul-pencarian-menu"
    @close="pencarianTerbuka = false" @keydown.escape.prevent.stop="tutupPencarian()" @click.self="tutupPencarian()"
    class="fixed inset-x-0 bottom-auto top-[min(12dvh,7rem)] mx-auto my-0 w-[calc(100%_-_2rem)] max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/55">
    <div class="flex max-h-[75dvh] flex-col">
        <header class="flex shrink-0 items-center gap-3 border-b border-slate-100 p-4 sm:p-5">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-800" aria-hidden="true">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <div class="min-w-0 flex-1">
                <label id="judul-pencarian-menu" for="input-pencarian-menu" class="block text-sm font-semibold">{{ __('Cari menu') }}</label>
                <input type="search" id="input-pencarian-menu" x-ref="kataPencarian" x-model="pencarian" autocomplete="off" autofocus
                    placeholder="{{ __('Panen, jadwal, atau laporan') }}"
                    @keydown.arrow-down.prevent="pindahHasil($event, 1)" @keydown.enter.prevent="bukaHasilPertama()"
                    class="min-h-9 w-full rounded-md border-0 bg-transparent px-1 py-0.5 text-base text-slate-900 placeholder:text-slate-500 focus:ring-2 focus:ring-emerald-600 sm:text-sm">
            </div>
            <button type="button" @click="tutupPencarian()" aria-label="{{ __('Tutup pencarian') }}"
                class="grid size-11 shrink-0 place-items-center rounded-xl text-slate-600 transition hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-700">
                <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
            </button>
        </header>
        <div class="min-h-0 overflow-y-auto overscroll-contain p-2 sm:p-3">
            <ul aria-label="{{ __('Hasil pencarian menu') }}">
                @foreach ($navigasiPemilik as $kelompok => $menu)
                    @foreach ($menu as $tautan)
                        <li>
                            <a href="{{ route($tautan['route']) }}" x-show="cocokMenu($el)"
                                data-pencarian-menu="{{ __($tautan['label']).' '.__($kelompok).' '.$tautan['kataKunci'] }}"
                                @keydown.arrow-down.prevent="pindahHasil($event, 1)" @keydown.arrow-up.prevent="pindahHasil($event, -1)"
                                class="flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-800 hover:bg-emerald-50 focus-visible:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-emerald-700">
                                <i class="fa-solid {{ $tautan['icon'] }} w-5 shrink-0 text-center text-emerald-700" aria-hidden="true"></i>
                                <span class="min-w-0 flex-1 font-medium">{{ __($tautan['label']) }}</span>
                                <span class="hidden text-right text-xs text-slate-500 sm:block">{{ __($kelompok) }}</span>
                            </a>
                        </li>
                    @endforeach
                @endforeach
            </ul>
            <p x-cloak x-show="hasilPencarian().length === 0" role="status" class="p-6 text-center text-sm text-slate-600">
                {{ __('Menu tidak ditemukan. Coba kata kunci lain.') }}
            </p>
        </div>
    </div>
</dialog>
