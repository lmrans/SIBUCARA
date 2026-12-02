<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Informasi Cuaca') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <form method="GET" action="{{ route('pemilik.cuaca.index') }}" class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                    <x-input-label for="pertanian_id" :value="__('Lokasi Pertanian')" />
                    <div class="flex flex-wrap items-center gap-4">
                        <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full sm:max-w-md rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">
                                @if ($pertanians->isEmpty())
                                    <option value="">{{ __('Belum ada data pertanian') }}</option>
                                @endif
                            @foreach ($pertanians as $pertanian)
                                <option value="{{ $pertanian->id }}" @selected($pertanianDipilih?->id == $pertanian->id)>{{ $pertanian->nama_pertanian }}</option>
                            @endforeach
                        </select>
                        <x-secondary-button type="submit">{{ __('Lihat Cuaca') }}</x-secondary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    @if (($cuaca['status'] ?? 'error') === 'error')
                        <div class="rounded-md bg-yellow-50 p-4 text-sm text-yellow-800">
                            {{ $cuaca['pesan'] ?? __('Informasi cuaca belum tersedia.') }}
                        </div>
                    @else
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ __('Prakiraan untuk') }} {{ $cuaca['lokasi'] ?? $pertanianDipilih?->lokasi ?? '-' }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('Suhu (°C), kelembapan (%), dan curah hujan (mm per 3 jam).') }}</p>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-100">
                            <table class="min-w-full divide-y divide-slate-100">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Waktu') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Suhu') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Kelembapan') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Curah Hujan') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-100">
                                    @forelse (($cuaca['prakiraan'] ?? []) as $item)
                                        <tr>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['waktu'] ?? '-' }}</td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ isset($item['suhu']) ? $item['suhu'].' °C' : '-' }}</td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ isset($item['kelembapan']) ? $item['kelembapan'].'%' : '-' }}</td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ isset($item['curah_hujan']) ? $item['curah_hujan'].' mm' : '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">
                                                {{ __('Data cuaca belum dapat ditampilkan.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
