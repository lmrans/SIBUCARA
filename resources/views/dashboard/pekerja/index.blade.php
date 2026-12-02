{{--
    Dashboard Pekerja (desain SIBUCARA PRO).
    Dari controller (sudah ada): $tugasAktif, $tugasSelesai, $laporanPerluTindakLanjut,
    $notifikasiBelumDibaca, $jadwals, $pengajuanTerbaru, $statuses.
    Opsional: $cuaca (bentuk sama dengan halaman Cuaca).
--}}
@php
    $num = fn ($v) => number_format((float) ($v ?? 0), 0, ',', '.');
    $route = fn (string $name) => Route::has($name) ? route($name) : null;
    $firstName = \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first();
    $daftarJadwal = collect($jadwals ?? [])->take(5);
    $pengajuan = $pengajuanTerbaru ?? null;
    $statusPengajuan = $pengajuan ? (($statuses ?? [])[$pengajuan->status] ?? ucfirst((string) $pengajuan->status)) : null;
    $badgePengajuan = match ($pengajuan?->status) {
        'disetujui' => 'bg-green-100 text-[#2e7d32]',
        'ditolak' => 'bg-red-100 text-red-700',
        default => 'bg-yellow-100 text-yellow-800',
    };
    $ikonJadwal = ['fa-droplet', 'fa-seedling', 'fa-spa', 'fa-magnifying-glass', 'fa-leaf'];
@endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm font-medium text-gray-500">{{ __('Tugas Aktif') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $tugasAktif }}</p>
                    <a href="{{ route('pekerja.tugas.index') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-900">{{ __('Lihat tugas') }}</a>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm font-medium text-gray-500">{{ __('Tugas Selesai') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $tugasSelesai }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm font-medium text-gray-500">{{ __('Laporan Ditolak / Revisi') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $laporanPerluTindakLanjut }}</p>
                    <a href="{{ route('pekerja.laporan.index') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-900">{{ __('Lihat laporan') }}</a>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm font-medium text-gray-500">{{ __('Notifikasi Belum Dibaca') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $notifikasiBelumDibaca }}</p>
                    <a href="{{ route('pekerja.notifikasi.index') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-900">{{ __('Lihat notifikasi') }}</a>
                </div>
            </div>
        </section>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-medium">{{ __('Jadwal Mendatang') }}</h3>
                        <a href="{{ route('pekerja.jadwal.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Semua jadwal') }}</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Waktu') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tugas') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tanaman') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($jadwals as $jadwal)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $jadwal->tanggal?->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $jadwal->tugas?->judul_tugas ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $jadwal->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">{{ __('Belum ada jadwal mendatang.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-3">
                    <h3 class="text-lg font-medium">{{ __('Status Pengajuan Terbaru') }}</h3>
                    @if ($pengajuanTerbaru)
                        <p class="text-sm text-gray-700">
                            {{ $pengajuanTerbaru->pertanian?->nama_pertanian ?? '-' }}
                            — {{ $statuses[$pengajuanTerbaru->status] ?? $pengajuanTerbaru->status }}
                        </p>
                    @else
                        <x-dash.empty icon="fa-user-plus" :message="__('Anda belum mengajukan bergabung ke pertanian.')"
                            :action-label="__('Ajukan sekarang')" :action-href="$route('pekerja.pengajuan.index')" />
                    @endif
                </x-dash.panel>

                @isset($cuaca)
                    <x-dash.panel :title="__('Cuaca Hari Ini')">
                        <x-dash.weather :cuaca="$cuaca" />
                    </x-dash.panel>
                @endisset
            </div>
        </div>
    </div>
</x-app-layout>
