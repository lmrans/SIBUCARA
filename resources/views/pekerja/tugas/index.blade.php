<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Tugas Saya') }}</h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Judul Tugas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tanaman') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prioritas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Jadwal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($tugas as $tugasan)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium text-gray-900">{{ $tugasan->judul_tugas }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $tugasan->budidaya?->tanaman?->nama_tanaman ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $prioritasLabels[$tugasan->prioritas] ?? $tugasan->prioritas }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $statusLabels[$tugasan->status] ?? $tugasan->status }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">
                                            @forelse ($tugasan->jadwalPekerjaans->take(2) as $jadwal)
                                                <span class="block">{{ $jadwal->tanggal?->format('d M Y') }} {{ substr((string) $jadwal->waktu_mulai, 0, 5) }}</span>
                                            @empty
                                                <span>-</span>
                                            @endforelse
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('pekerja.tugas.show', $tugasan) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Detail') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada tugas yang ditugaskan kepada Anda.') }}</td>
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
