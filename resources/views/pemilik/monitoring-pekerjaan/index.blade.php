<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Monitoring Perkembangan Pekerjaan') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Seluruh Tugas') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['semua'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Belum Dimulai') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['terjadwal'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Sedang Dikerjakan') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['berlangsung'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Selesai') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['selesai'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tugas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Penanggung Jawab') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jadwal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($tugas as $tugasItem)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $tugasItem->judul_tugas }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tugasItem->budidaya?->tanaman?->pertanian?->nama_pertanian ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tugasItem->ditugaskanKe?->name ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if ($tugasItem->jadwalPekerjaans->isNotEmpty())
                                                {{ $tugasItem->jadwalPekerjaans->first()->tanggal?->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\Tugas::STATUSES[$tugasItem->status] ?? $tugasItem->status }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('pemilik.tugas.show', $tugasItem) }}" class="text-green-700 hover:text-green-900">{{ __('Detail Tugas') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada tugas.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $tugas->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
