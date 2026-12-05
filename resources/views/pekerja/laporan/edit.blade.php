<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Perbaiki Laporan Pekerjaan') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto flex max-w-4xl flex-col gap-5 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-rotate mt-1 text-amber-700" aria-hidden="true"></i>
                    <div>
                        <h3 class="font-semibold text-amber-950">{{ __('Laporan perlu diperbaiki') }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-amber-900">{{ __('Perbaiki sesuai catatan mandor, lalu kirim ulang untuk diperiksa kembali.') }}</p>
                        <p class="mt-3 whitespace-pre-line rounded-xl bg-white/70 p-3 text-sm text-amber-950">{{ $laporan->catatan_validasi }}</p>
                    </div>
                </div>
            </div>

            @include('pekerja.laporan._form')
        </div>
    </div>
</x-app-layout>
