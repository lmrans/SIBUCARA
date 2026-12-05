<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Catat Hasil Panen') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Pilih tanaman dan catat hasil yang benar-benar dipanen agar data mudah ditelusuri hingga penjualan.') }}</p>
        </div>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="flex items-start gap-3 rounded-2xl border border-green-100 bg-green-50 p-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-green-700">
                        <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-green-900">{{ __('1. Pilih tanaman') }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-green-800">{{ __('Cocokkan jenis, pertanian, dan kode lahan.') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-sky-50 p-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-sky-700">
                        <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-sky-900">{{ __('2. Catat hasil') }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-sky-800">{{ __('Isi tanggal panen, jumlah, satuan, dan kualitas.') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl border border-amber-100 bg-amber-50 p-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-amber-700">
                        <i class="fa-solid fa-link" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-amber-900">{{ __('3. Siap ditelusuri') }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-amber-800">{{ __('Catatan panen dapat dipilih saat mencatat penjualan.') }}</p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
                <form method="POST" action="{{ route('mandor.panen.store') }}" class="flex flex-col gap-6 p-4 text-gray-900 sm:p-6">
                    @csrf

                    @include('mandor.panen._form', ['panen' => null])

                    <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                        @if ($tanamen->isEmpty())
                            <button type="submit" disabled class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-300 px-5 py-2.5 text-sm font-semibold text-white">
                                {{ __('Pilih Tanaman Terlebih Dahulu') }}
                            </button>
                        @else
                            <x-primary-button>{{ __('Simpan Data Panen') }}</x-primary-button>
                        @endif
                        <a href="{{ route('mandor.panen.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            {{ __('Kembali ke Daftar') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
