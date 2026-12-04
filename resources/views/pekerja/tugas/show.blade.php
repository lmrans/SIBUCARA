<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Tugas') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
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

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <form method="POST" action="{{ route('pekerja.tugas.status', $tugas) }}" class="flex flex-col gap-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="status" :value="__('Perbarui Status Pekerjaan')" />
                            <select id="status" name="status" class="mt-1 block w-full sm:max-w-sm border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required>
                                @unless (in_array(old('status', $tugas->status), ['berlangsung', 'selesai'], true))
                                    <option value="" disabled selected>{{ __('Pilih status') }} ({{ __('saat ini') }}: {{ $statusLabels[$tugas->status] ?? $tugas->status }})</option>
                                @endunless
                                <option value="berlangsung" {{ old('status', $tugas->status) === 'berlangsung' ? 'selected' : '' }}>{{ $statusLabels['berlangsung'] }}</option>
                                <option value="selesai" {{ old('status', $tugas->status) === 'selesai' ? 'selected' : '' }}>{{ $statusLabels['selesai'] }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button>{{ __('Simpan Status') }}</x-primary-button>
                            <a href="{{ route('pekerja.tugas.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Kembali') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Jadwal Pekerjaan') }}</h3>
                        <a href="{{ route('pekerja.jadwal.index') }}" class="text-sm text-green-700 hover:text-green-900">{{ __('Semua jadwal') }}</a>
                    </div>
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Waktu') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Keterangan') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($tugas->jadwalPekerjaans as $jadwal)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $jadwal->tanggal?->format('d M Y') }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">
                                            <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $jadwal->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada jadwal.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Laporan Pekerjaan') }}</h3>
                        <a href="{{ route('pekerja.laporan.create', ['tugas_id' => $tugas->id]) }}" class="text-sm text-green-700 hover:text-green-900">{{ __('Kirim laporan') }}</a>
                    </div>
                    <div class="flex flex-col gap-3">
                        @forelse ($tugas->laporanPekerjaans as $laporan)
                            <a href="{{ route('pekerja.laporan.show', $laporan) }}" class="rounded-xl border border-slate-200 p-3 text-sm text-gray-700 hover:bg-gray-50">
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
