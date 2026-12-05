<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengajuan Bergabung ke Pertanian') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <section class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('Riwayat Pengajuan') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('Status pengajuan bergabung Anda ke pertanian.') }}</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanggal Pengajuan') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($pengajuans as $pengajuan)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium text-gray-900">{{ $pengajuan->pertanian?->nama_pertanian ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $pengajuan->tanggal_pengajuan?->format('d M Y') ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $statuses[$pengajuan->status] ?? $pengajuan->status }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada pengajuan.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $pengajuans->links() }}
                </div>
            </section>

            <section class="flex flex-col gap-4" x-data="{
                kataKunci: '',
                filterLowongan: 'semua',
                tampilkanSemuaPertanian: false,
                dataPertanian: @js($pertanians->map(fn ($pertanian) => [
                    'id' => $pertanian->id,
                    'kataKunci' => \Illuminate\Support\Str::lower(implode(' ', array_filter([
                        $pertanian->nama_pertanian,
                        $pertanian->lokasi,
                        $pertanian->pemilik?->name,
                    ]))),
                    'lowonganTerbuka' => $pertanian->menerima_mandor,
                ])->values()),
                get pertanianTersaring() {
                    const kataKunci = this.kataKunci.trim().toLowerCase();

                    return this.dataPertanian
                        .filter(pertanian => (!kataKunci || pertanian.kataKunci.includes(kataKunci))
                            && (this.filterLowongan === 'semua' || pertanian.lowonganTerbuka));
                },
            }">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Kesempatan Bergabung sebagai Mandor') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Pertanian yang menutup lowongan tetap terlihat, tetapi pengajuan hanya dapat dikirim ke pertanian yang membuka lowongan.') }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Jumlah pelamar menghitung pengajuan Mandor yang masih menunggu keputusan.') }}</p>
                    </div>
                </div>

                @if ($pertanians->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                            <i class="fa-solid fa-seedling"></i>
                        </span>
                        <p class="mt-4 text-sm font-semibold text-gray-800">{{ __('Belum ada pertanian lain yang dapat diajukan saat ini.') }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Silakan cek kembali nanti.') }}</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 md:grid-cols-2">
                        <div>
                            <x-input-label for="kata_kunci_pertanian" :value="__('Cari pertanian')" />
                            <x-text-input id="kata_kunci_pertanian" type="search" x-model="kataKunci" class="mt-1 block w-full" :placeholder="__('Nama, lokasi, atau pemilik')" />
                        </div>
                        <div>
                            <x-input-label for="filter_lowongan" :value="__('Filter lowongan')" />
                            <select id="filter_lowongan" x-model="filterLowongan" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">
                                <option value="semua">{{ __('Semua pertanian') }}</option>
                                <option value="dibuka">{{ __('Lowongan tersedia') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p x-cloak class="text-sm text-gray-500">
                            <span x-text="pertanianTersaring.length">0</span> {{ __('pertanian ditemukan') }}
                        </p>
                        <button type="button" x-cloak x-show="kataKunci !== '' || filterLowongan !== 'semua'" x-on:click="kataKunci = ''; filterLowongan = 'semua'; tampilkanSemuaPertanian = false" class="text-sm font-semibold text-green-700 hover:text-green-800">
                            {{ __('Atur ulang filter') }}
                        </button>
                    </div>

                    <div id="semua-pertanian" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach ($pertanians as $pertanian)
                            <article class="flex h-full flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 transition hover:shadow-md" x-cloak x-show="pertanianTersaring.some(pertanian => pertanian.id === {{ $pertanian->id }}) && (tampilkanSemuaPertanian || kataKunci.trim() !== '' || filterLowongan !== 'semua' || {{ $loop->iteration <= 5 ? 'true' : 'false' }})" x-bind:style="'order: ' + pertanianTersaring.findIndex(pertanian => pertanian.id === {{ $pertanian->id }})">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="truncate text-base font-semibold text-gray-900">{{ $pertanian->nama_pertanian }}</h4>
                                        <p class="mt-1 flex min-w-0 items-center gap-1.5 text-sm text-gray-500">
                                            <i class="fa-solid fa-location-dot text-xs text-green-600"></i>
                                            <span class="truncate">{{ $pertanian->lokasi }}</span>
                                        </p>
                                    </div>
                                    @if ($pertanian->menerima_mandor)
                                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            {{ __('Lowongan Dibuka') }}
                                        </span>
                                    @else
                                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            {{ __('Lowongan Ditutup') }}
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-3 text-sm text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($pertanian->deskripsi ?: ($pertanian->menerima_mandor ? __('Pertanian ini membuka kesempatan untuk bergabung sebagai mandor.') : __('Pertanian ini belum membuka kesempatan untuk bergabung sebagai mandor.')), 110) }}
                                </p>

                                <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-sm">
                                    <div>
                                        <dt class="text-xs text-gray-400">{{ __('Luas Lahan') }}</dt>
                                        <dd class="mt-0.5 font-medium text-gray-700">{{ $pertanian->luasLahanTerformat() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-400">{{ __('Pemilik') }}</dt>
                                        <dd class="mt-0.5 truncate font-medium text-gray-700">{{ $pertanian->pemilik?->name ?? '-' }}</dd>
                                    </div>
                                </dl>

                                <div class="mt-4 flex items-center justify-between gap-3 rounded-xl bg-green-50 px-3 py-2.5">
                                    <span class="text-sm font-medium text-green-800">{{ __('Pelamar Menunggu') }}</span>
                                    <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-white px-2.5 py-1 text-sm font-semibold text-green-700">
                                        {{ $pertanian->pelamar_mandor_menunggu_count }} {{ __('orang') }}
                                    </span>
                                </div>

                                @if ($pertanian->menerima_mandor)
                                    <a href="{{ route('mandor.pengajuan.create', ['pertanian_id' => $pertanian->id]) }}" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-[#2e7d32] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                        <i class="fa-solid fa-paper-plane text-xs"></i>
                                        {{ __('Ajukan Bergabung') }}
                                    </a>
                                @else
                                    <button type="button" disabled class="mt-4 inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-500">
                                        {{ __('Lowongan Ditutup') }}
                                    </button>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    @if ($pertanians->count() > 5)
                        <div class="flex justify-center" x-show="pertanianTersaring.length > 5 && kataKunci.trim() === '' && filterLowongan === 'semua'">
                            <button type="button" x-on:click="tampilkanSemuaPertanian = !tampilkanSemuaPertanian" x-bind:aria-expanded="tampilkanSemuaPertanian.toString()" aria-controls="semua-pertanian" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-green-700 shadow-sm transition hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                <span x-show="!tampilkanSemuaPertanian">{{ __('Lihat Semua Pertanian') }}</span>
                                <span x-show="tampilkanSemuaPertanian" x-cloak>{{ __('Tampilkan Lebih Sedikit') }}</span>
                                <i class="fa-solid fa-chevron-down text-xs" x-show="!tampilkanSemuaPertanian"></i>
                                <i class="fa-solid fa-chevron-up text-xs" x-show="tampilkanSemuaPertanian" x-cloak></i>
                            </button>
                        </div>
                    @endif

                    <div x-cloak x-show="pertanianTersaring.length === 0" class="rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                        <p class="text-sm font-semibold text-gray-800">{{ __('Tidak ada pertanian yang sesuai dengan pencarian atau filter.') }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Coba kata kunci atau filter lainnya.') }}</p>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
