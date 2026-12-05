<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Transaksi Keuangan') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <form method="POST" action="{{ route('pemilik.keuangan.store') }}" class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    @csrf

                    @php($prasyaratKosong = $pertanians->isEmpty())
                    @if ($prasyaratKosong)
                        <x-prasyarat-form :href="route('pemilik.pertanian.create')" :label="__('Tambah pertanian')">
                            {{ __('Tambahkan pertanian sebelum mencatat transaksi.') }}
                        </x-prasyarat-form>
                    @endif

                    @include('pemilik.keuangan._form', ['transaksi' => null])

                    <div class="flex flex-wrap items-center gap-3">
                        <x-primary-button :disabled="$prasyaratKosong">{{ __('Simpan') }}</x-primary-button>
                        <a href="{{ route('pemilik.keuangan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
