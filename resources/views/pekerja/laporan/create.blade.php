<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Kirim Laporan Hasil Pekerjaan') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @include('pekerja.laporan._form')
        </div>
    </div>
</x-app-layout>
