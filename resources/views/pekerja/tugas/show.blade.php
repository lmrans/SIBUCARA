<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Tugas') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Judul Tugas') }}</dt>
                            <dd class="mt-1 text-lg font-medium text-gray-900">{{ $tugas->judul_tugas }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Kegiatan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tugas->budidaya?->nama_kegiatan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanaman') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tugas->budidaya?->tanaman?->nama_tanaman ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Prioritas') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $prioritasLabels[$tugas->prioritas] ?? $tugas->prioritas }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Status') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $statusLabels[$tugas->status] ?? $tugas->status }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Deskripsi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $tugas->deskripsi ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('pekerja.tugas.status', $tugas) }}" class="flex flex-col gap-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="status" :value="__('Perbarui Status Pekerjaan')" />
                            <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="berlangsung" {{ old('status', $tugas->status) === 'berlangsung' ? 'selected' : '' }}>{{ $statusLabels['berlangsung'] }}</option>
                                <option value="selesai" {{ old('status', $tugas->status) === 'selesai' ? 'selected' : '' }}>{{ $statusLabels['selesai'] }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan Status') }}</x-primary-button>
                            <a href="{{ route('pekerja.tugas.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Kembali') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-medium">{{ __('Jadwal Pekerjaan') }}</h3>
                        <a href="{{ route('pekerja.jadwal.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Semua jadwal') }}</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Waktu') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Keterangan') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($tugas->jadwalPekerjaans as $jadwal)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $jadwal->tanggal?->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $jadwal->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">{{ __('Belum ada jadwal.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-medium">{{ __('Laporan Pekerjaan') }}</h3>
                        <a href="{{ route('pekerja.laporan.create') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Kirim laporan') }}</a>
                    </div>
                    <div class="flex flex-col gap-3">
                        @forelse ($tugas->laporanPekerjaans as $laporan)
                            <a href="{{ route('pekerja.laporan.show', $laporan) }}" class="rounded-md border border-gray-200 p-3 text-sm text-gray-700 hover:bg-gray-50">
                                {{ $laporan->tanggal_laporan?->format('d M Y') }} — {{ $statuses[$laporan->status_validasi] ?? $laporan->status_validasi }}
                            </a>
                        @empty
                            <p class="text-sm text-gray-500">{{ __('Belum ada laporan untuk tugas ini.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
