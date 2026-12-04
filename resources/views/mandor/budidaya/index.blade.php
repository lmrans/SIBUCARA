<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Budidaya') }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ __('Pantau informasi dan perkembangan tanaman pertanian.') }}</p>
        </div>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('mandor.budidaya.index') }}" class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 sm:p-6">
                <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                        <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                            <option value="">{{ __('Pilih pertanian') }}</option>
                            @foreach ($pertanians as $pertanian)
                                <option value="{{ $pertanian->id }}" @selected($selectedPertanian?->id === $pertanian->id)>
                                    {{ $pertanian->nama_pertanian }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="search" :value="__('Cari tanaman')" />
                        <x-text-input id="search" name="search" type="search" class="mt-1 block w-full" :value="$search" :placeholder="__('Nama tanaman')" />
                    </div>
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                            <option value="">{{ __('Semua status') }}</option>
                            @foreach (\App\Models\Tanaman::STATUSES as $statusValue => $statusLabel)
                                <option value="{{ $statusValue }}" @selected($status === $statusValue)>{{ __($statusLabel) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <x-primary-button>{{ __('Terapkan') }}</x-primary-button>
                </div>
            </form>

            @if ($pertanians->isEmpty())
                <section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                    <i class="fa-solid fa-seedling text-3xl text-green-700" aria-hidden="true"></i>
                    <h3 class="mt-3 font-semibold text-slate-900">{{ __('Belum ada pertanian dengan keanggotaan aktif.') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Data budidaya akan tersedia setelah keanggotaan Mandor disetujui.') }}</p>
                </section>
            @elseif ($selectedPertanian === null)
                <section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                    <i class="fa-solid fa-map-location-dot text-3xl text-green-700" aria-hidden="true"></i>
                    <h3 class="mt-3 font-semibold text-slate-900">{{ __('Pilih pertanian untuk melihat data budidaya.') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Data dari beberapa pertanian tidak digabungkan.') }}</p>
                </section>
            @else
                <section aria-label="{{ __('Ringkasan budidaya') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                        <p class="text-sm font-medium text-slate-500">{{ __('Total Budidaya') }}</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($ringkasan['total']) }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $selectedPertanian->nama_pertanian }}</p>
                    </div>
                    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                        <p class="text-sm font-medium text-slate-500">{{ __('Budidaya Aktif') }}</p>
                        <p class="mt-2 text-3xl font-bold text-green-700">{{ number_format($ringkasan['aktif']) }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Tanaman berstatus aktif') }}</p>
                    </div>
                </section>

                @if ($tanamen->isEmpty())
                    <section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                        <i class="fa-solid fa-seedling text-3xl text-green-700" aria-hidden="true"></i>
                        <h3 class="mt-3 font-semibold text-slate-900">
                            {{ $search !== '' || $status !== null ? __('Tanaman tidak ditemukan.') : __('Belum ada data budidaya pada pertanian ini.') }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Data tanaman didaftarkan oleh Pemilik Pertanian.') }}</p>
                    </section>
                @else
                    <section aria-label="{{ __('Daftar Budidaya') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($tanamen as $tanaman)
                            <article class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
                                <div class="flex h-36 items-center justify-center bg-green-50 text-green-700">
                                    @if ($tanaman->foto)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($tanaman->foto) }}" alt="{{ __('Foto') }} {{ $tanaman->nama_tanaman }}" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <div class="text-center">
                                            <i class="fa-solid fa-seedling text-3xl" aria-hidden="true"></i>
                                            <p class="mt-2 text-xs font-medium">{{ __('Foto belum tersedia') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col gap-4 p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h3 class="truncate text-lg font-semibold text-slate-900">{{ $tanaman->nama_tanaman }}</h3>
                                            <p class="mt-1 text-sm text-slate-500">{{ $tanaman->pertanian?->nama_pertanian ?? __('Pertanian belum tersedia') }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $tanaman->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ __(App\Models\Tanaman::STATUSES[$tanaman->status] ?? $tanaman->status) }}
                                        </span>
                                    </div>

                                    <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                                        <div>
                                            <dt class="text-slate-500">{{ __('Luas pertanian') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ $tanaman->pertanian?->luasLahanTerformat() ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Petak') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ $tanaman->lahan?->kode_lahan ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Jumlah tanaman') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ number_format($tanaman->jumlah) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Tanggal tanam') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ $tanaman->tanggal_tanam?->format('d M Y') ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Umur tanaman') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">
                                                @if ($tanaman->umurDalamHari() !== null)
                                                    {{ number_format($tanaman->umurDalamHari()) }} {{ __('hari') }}
                                                @else
                                                    {{ __('Belum tersedia') }}
                                                @endif
                                            </dd>
                                        </div>
                                        <div class="col-span-2">
                                            <dt class="text-slate-500">{{ __('Tahap pertumbuhan') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ App\Models\Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div class="col-span-2">
                                            <dt class="text-slate-500">{{ __('Kondisi tanaman saat ini') }}</dt>
                                            <dd class="mt-1 whitespace-pre-line font-medium text-slate-800">{{ $tanaman->kondisi_tanaman ?: __('Belum tersedia') }}</dd>
                                        </div>
                                    </dl>

                                    <a href="{{ route('mandor.budidaya.show', ['tanaman' => $tanaman, 'pertanian_id' => $selectedPertanian->id]) }}"
                                       class="mt-auto inline-flex items-center gap-2 font-semibold text-green-700 hover:text-green-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-600">
                                        {{ __('Lihat Detail') }}
                                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <div>{{ $tanamen->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
