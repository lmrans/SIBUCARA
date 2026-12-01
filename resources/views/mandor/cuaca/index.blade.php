<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Informasi Cuaca') }}</h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <form method="GET" action="{{ route('mandor.cuaca.index') }}" class="p-4 sm:p-6 text-gray-900 flex flex-wrap items-end gap-4">
                    <div class="w-full sm:w-64">
                        <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                        <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">{{ __('Pilih Pertanian') }}</option>
                            @foreach ($pertanians as $pertanian)
                                <option value="{{ $pertanian->id }}" {{ (request('pertanian_id') ?: $pertanianDipilih?->id) == $pertanian->id ? 'selected' : '' }}>
                                    {{ $pertanian->nama_pertanian }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <x-secondary-button type="submit">{{ __('Lihat Cuaca') }}</x-secondary-button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    @if (($cuaca['status'] ?? 'error') === 'error')
                        <div class="rounded-md bg-yellow-50 p-4 text-sm text-yellow-700">
                            {{ $cuaca['pesan'] ?? __('Informasi cuaca belum tersedia.') }}
                        </div>
                    @else
                        <p class="text-sm text-gray-600">
                            {{ __('Lokasi') }}: {{ $cuaca['lokasi'] ?? $pertanianDipilih?->lokasi ?? '-' }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @forelse (($cuaca['prakiraan'] ?? []) as $prakiraan)
                                <div class="min-w-0 rounded-lg border border-gray-200 p-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $prakiraan['waktu'] ?? '-' }}</p>
                                    <p class="mt-2 text-sm text-gray-600">{{ __('Suhu') }}: {{ $prakiraan['suhu'] ?? '-' }} °C</p>
                                    <p class="text-sm text-gray-600">{{ __('Kelembapan') }}: {{ $prakiraan['kelembapan'] ?? '-' }}%</p>
                                    <p class="text-sm text-gray-600">{{ __('Curah Hujan') }}: {{ $prakiraan['curah_hujan'] ?? 0 }} mm</p>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 sm:col-span-2 lg:col-span-3">{{ __('Tidak ada prakiraan cuaca.') }}</p>
                            @endforelse
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
