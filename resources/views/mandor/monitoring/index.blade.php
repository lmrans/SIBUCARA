<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Monitoring Pekerjaan') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Semua Tugas') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['semua'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Terjadwal') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['terjadwal'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Berlangsung') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['berlangsung'] }}</p>
                        </div>
                        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase">{{ __('Selesai') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ $ringkasan['selesai'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tugas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pekerja') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jadwal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Laporan') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($tugas as $tugasItem)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium text-gray-900">
                                            <a href="{{ route('mandor.tugas.show', $tugasItem) }}" class="text-green-700 hover:text-green-900">{{ $tugasItem->judul_tugas }}</a>
                                            <p class="mt-1 text-xs text-gray-500">{{ $tugasItem->budidaya?->nama_kegiatan ?? '-' }}</p>
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tugasItem->ditugaskanKe?->name ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\Tugas::STATUSES[$tugasItem->status] ?? $tugasItem->status }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tugasItem->jadwalPekerjaans->count() }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tugasItem->laporanPekerjaans->count() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada tugas untuk dipantau.') }}</td>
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
