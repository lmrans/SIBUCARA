<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Data Penjualan') }}</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 pb-6 pt-5 sm:px-6 sm:pt-6 lg:px-8">
        <div class="flex flex-col gap-6 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 sm:p-6">
            <x-daftar-penjualan :penjualans="$penjualans" :filters="$filters" role="mandor" />
        </div>
    </div>
</x-app-layout>