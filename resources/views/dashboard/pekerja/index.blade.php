<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pekerja') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Tugas Aktif') }}</p>
                    <p class="mt-1 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $tugasAktif }}</p>
                    <a href="{{ route('pekerja.tugas.index') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-900">{{ __('Lihat tugas') }}</a>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Tugas Selesai') }}</p>
                    <p class="mt-1 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $tugasSelesai }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Laporan Perlu Tindak Lanjut') }}</p>
                    <p class="mt-1 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $laporanPerluTindakLanjut }}</p>
                    <a href="{{ route('pekerja.laporan.index') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-900">{{ __('Lihat laporan') }}</a>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Notifikasi Belum Dibaca') }}</p>
                    <p class="mt-1 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $notifikasiBelumDibaca }}</p>
                    <a href="{{ route('pekerja.notifikasi.index') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-900">{{ __('Lihat notifikasi') }}</a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-medium">{{ __('Jadwal Mendatang') }}</h3>
                        <a href="{{ route('pekerja.jadwal.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Semua jadwal') }}</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Waktu') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tugas') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tanaman') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($jadwals as $jadwal)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $jadwal->tanggal?->format('d M Y') }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ substr((string) $jadwal->waktu_mulai, 0, 5) }} - {{ $jadwal->waktu_selesai ? substr($jadwal->waktu_selesai, 0, 5) : '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-900">{{ $jadwal->tugas?->judul_tugas ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $jadwal->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada jadwal mendatang.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-3">
                    <h3 class="text-lg font-medium">{{ __('Status Pengajuan Terbaru') }}</h3>
                    @if ($pengajuanTerbaru)
                        <p class="text-sm text-gray-700">
                            {{ $pengajuanTerbaru->pertanian?->nama_pertanian ?? '-' }}
                            — {{ $statuses[$pengajuanTerbaru->status] ?? $pengajuanTerbaru->status }}
                        </p>
                    @else
                        <p class="text-sm text-gray-500">{{ __('Anda belum mengajukan bergabung ke pertanian.') }}</p>
                    @endif
                    <div>
                        <a href="{{ route('pekerja.pengajuan.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Kelola pengajuan') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
