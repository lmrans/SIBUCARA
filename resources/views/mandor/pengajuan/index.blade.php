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
                        @if ($pertanianTersedia->isNotEmpty())
                            <a href="{{ route('mandor.pengajuan.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Ajukan Bergabung') }}
                            </a>
                        @endif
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

            <section class="flex flex-col gap-4">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Pertanian yang Membuka Rekrutmen Mandor') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Beberapa pertanian yang masih membuka kesempatan untuk bergabung.') }}</p>
                    </div>
                    @if ($pertanianTersedia->count() > 3)
                        <a href="#semua-pertanian" class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-800">
                            {{ __('Lihat Semua Pertanian') }}
                            <i class="fa-solid fa-arrow-down text-xs"></i>
                        </a>
                    @endif
                </div>

                @if ($pertanianTersedia->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                            <i class="fa-solid fa-seedling"></i>
                        </span>
                        <p class="mt-4 text-sm font-semibold text-gray-800">{{ __('Belum ada pertanian yang membuka rekrutmen mandor saat ini.') }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Silakan cek kembali nanti.') }}</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach ($pertanianTersedia->take(3) as $pertanian)
                            <article class="group flex h-full flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:shadow-md">
                                <div class="h-1.5 w-full bg-gradient-to-r from-[#2e7d32] via-green-500 to-emerald-400"></div>
                                <div class="flex flex-1 flex-col gap-4 p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                                            <i class="fa-solid fa-seedling"></i>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            {{ __('Tersedia') }}
                                        </span>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <h4 class="text-base font-semibold text-gray-900">{{ $pertanian->nama_pertanian }}</h4>
                                        <p class="flex items-center gap-1.5 text-sm text-gray-500">
                                            <i class="fa-solid fa-location-dot text-xs text-green-600"></i>
                                            <span>{{ $pertanian->lokasi }}</span>
                                        </p>
                                    </div>

                                    <p class="text-sm text-gray-600">
                                        {{ \Illuminate\Support\Str::limit($pertanian->deskripsi ?: __('Pertanian ini membuka kesempatan untuk bergabung sebagai mandor.'), 110) }}
                                    </p>

                                    <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">{{ __('Pemilik') }}</p>
                                            <p class="truncate text-sm font-medium text-gray-700">{{ $pertanian->pemilik?->name ?? '-' }}</p>
                                        </div>
                                        <a href="#semua-pertanian" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-green-700 hover:text-green-800">
                                            {{ __('Lihat Selengkapnya') }}
                                            <i class="fa-solid fa-arrow-down text-xs"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            @if ($pertanianTersedia->isNotEmpty())
                <section id="semua-pertanian" class="flex scroll-mt-24 flex-col gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Semua Pertanian Tersedia') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Pilih pertanian yang ingin Anda ajukan untuk bergabung sebagai mandor.') }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach ($pertanianTersedia as $pertanian)
                            <article class="flex h-full flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 transition hover:shadow-md">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="truncate text-base font-semibold text-gray-900">{{ $pertanian->nama_pertanian }}</h4>
                                        <p class="mt-1 flex min-w-0 items-center gap-1.5 text-sm text-gray-500">
                                            <i class="fa-solid fa-location-dot text-xs text-green-600"></i>
                                            <span class="truncate">{{ $pertanian->lokasi }}</span>
                                        </p>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        {{ __('Tersedia') }}
                                    </span>
                                </div>

                                <p class="mt-3 text-sm text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($pertanian->deskripsi ?: __('Pertanian ini membuka kesempatan untuk bergabung sebagai mandor.'), 110) }}
                                </p>

                                <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-sm">
                                    <div>
                                        <dt class="text-xs text-gray-400">{{ __('Luas Lahan') }}</dt>
                                        <dd class="mt-0.5 font-medium text-gray-700">{{ number_format((float) $pertanian->luas_lahan, 2, ',', '.') }} ha</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-400">{{ __('Pemilik') }}</dt>
                                        <dd class="mt-0.5 truncate font-medium text-gray-700">{{ $pertanian->pemilik?->name ?? '-' }}</dd>
                                    </div>
                                </dl>

                                <a href="{{ route('mandor.pengajuan.create', ['pertanian_id' => $pertanian->id]) }}" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-[#2e7d32] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                    <i class="fa-solid fa-paper-plane text-xs"></i>
                                    {{ __('Ajukan Bergabung') }}
                                </a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
