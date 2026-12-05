<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pertanian') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Nama Pertanian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pertanian->nama_pertanian }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Lokasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pertanian->lokasi }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Luas Lahan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pertanian->luasLahanTerformat() }}</dd>
                            <dd class="mt-1 text-xs text-gray-500">
                                {{ __('Setara') }} {{ implode(' · ', $pertanian->padananLuasLahan()) }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Lowongan Mandor') }}</dt>
                            <dd class="mt-1">
                                @if ($pertanian->menerima_mandor)
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">{{ __('Dibuka') }}</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ __('Ditutup') }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Deskripsi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $pertanian->deskripsi ?: '-' }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('pemilik.tanaman.index', ['pertanian_id' => $pertanian->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Lihat Tanaman') }}
                        </a>
                        <a href="{{ route('pemilik.budidaya.index', ['pertanian_id' => $pertanian->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Pantau Budidaya') }}
                        </a>
                        <a href="{{ route('pemilik.pertanian.edit', $pertanian) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Edit') }}
                        </a>
                        <a href="{{ route('pemilik.pertanian.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
