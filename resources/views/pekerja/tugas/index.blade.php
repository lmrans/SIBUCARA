<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Tugas Saya') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Judul Tugas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanaman') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Prioritas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jadwal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($tugas as $tugasan)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium text-gray-900">{{ $tugasan->judul_tugas }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $tugasan->budidaya?->tanaman?->nama_tanaman ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $prioritasLabels[$tugasan->prioritas] ?? $tugasan->prioritas }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div class="flex flex-col items-start gap-1">
                                                <span>{{ $statusLabels[$tugasan->status] ?? $tugasan->status }}</span>
                                                @if ($tugasan->isSelesaiTerlambat())
                                                    <span class="inline-flex items-center gap-1 rounded-full border border-yellow-200 bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-800">
                                                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>{{ __('Terlambat Diselesaikan') }}
                                                    </span>
                                                @elseif ($tugasan->isSelesaiTepatWaktu())
                                                    <span class="inline-flex items-center gap-1 rounded-full border border-green-200 bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ __('Selesai Tepat Waktu') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">
                                            @forelse ($tugasan->jadwalPekerjaans->take(2) as $jadwal)
                                                <span class="block">
                                                    {{ $jadwal->tanggal?->format('d M Y') }}
                                                    · <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                                </span>
                                            @empty
                                                <span>-</span>
                                            @endforelse
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('pekerja.tugas.show', $tugasan) }}" class="text-green-700 hover:text-green-900">{{ __('Detail') }}</a>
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
