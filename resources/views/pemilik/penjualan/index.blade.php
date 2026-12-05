<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Data Penjualan Hasil Panen') }}</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 pb-6 pt-5 sm:px-6 sm:pt-6 lg:px-8">
        <div class="flex flex-col gap-6 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 sm:p-6">
            <div class="flex justify-end">
                <a href="{{ route('pemilik.penjualan.create') }}" class="inline-flex rounded-xl bg-[#2e7d32] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                    {{ __('Tambah Penjualan') }}
                </a>
            </div>

            <x-daftar-penjualan :penjualans="$penjualans" :filters="$filters" role="pemilik" />
        </div>
    </div>
</x-app-layout>