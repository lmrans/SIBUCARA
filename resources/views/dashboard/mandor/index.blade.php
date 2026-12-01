<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Mandor') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <p>{{ __('Selamat datang, Mandor. Kelola kegiatan budidaya di lahan Anda.') }}</p>

                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4">
                        <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Kegiatan') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['kegiatan'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Tugas') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['tugas'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Stok') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['stok'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Panen') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['panen'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Penjualan') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['penjualan'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Pemasukan') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ number_format($ringkasan['pemasukan'], 2, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('mandor.kegiatan.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kelola Kegiatan') }}
                        </a>
                        <a href="{{ route('mandor.tugas.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Tugas Pekerja') }}
                        </a>
                        <a href="{{ route('mandor.monitoring-pekerjaan.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Monitoring Pekerjaan') }}
                        </a>
                        <a href="{{ route('mandor.laporan-pertanian.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Laporan Pertanian') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
