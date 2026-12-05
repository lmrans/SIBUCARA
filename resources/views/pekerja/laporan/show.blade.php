<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Laporan Pekerjaan') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            @if (session('success'))
                <div role="status" class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    @if ($laporan->status_validasi === 'revisi')
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="font-semibold text-amber-950">{{ __('Perlu Revisi') }}</p>
                            <p class="mt-1 text-sm text-amber-900">{{ __('Perbaiki laporan sesuai catatan berikut, lalu kirim ulang untuk diperiksa.') }}</p>
                            <p class="mt-3 whitespace-pre-line rounded-lg bg-white/70 p-3 text-sm text-amber-950">{{ $laporan->catatan_validasi }}</p>
                            <a href="{{ route('pekerja.laporan.edit', $laporan) }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-700">
                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                {{ __('Perbaiki & Kirim Ulang') }}
                            </a>
                        </div>
                    @elseif ($laporan->status_validasi === 'ditolak')
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                            <p class="font-semibold">{{ __('Laporan ditolak secara final') }}</p>
                            @if ($laporan->tugas?->status === 'ditutup')
                                <p class="mt-1">{{ __('Tugas telah ditutup. Jika pekerjaan perlu diulang, tunggu tugas baru dari Mandor.') }}</p>
                            @endif
                            @if ($laporan->catatan_validasi)
                                <p class="mt-3 whitespace-pre-line rounded-lg bg-white/70 p-3">{{ $laporan->catatan_validasi }}</p>
                            @endif
                        </div>
                    @elseif ($laporan->status_validasi === 'disetujui')
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-900">
                            <p class="font-semibold">{{ __('Laporan diterima') }}</p>
                            <p class="mt-1">{{ __('Tugas telah selesai dan tidak lagi ditampilkan pada daftar tugas aktif.') }}</p>
                        </div>
                    @endif

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tugas') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tugas?->judul_tugas ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanaman') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanggal pekerjaan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tanggal_laporan?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Status Validasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $statuses[$laporan->status_validasi] ?? $laporan->status_validasi }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Deskripsi Pekerjaan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $laporan->deskripsi ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Catatan Validasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $laporan->catatan_validasi ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Divalidasi Oleh') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->divalidasiOleh?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanggal Validasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tanggal_validasi?->format('d M Y') ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Bukti Pekerjaan') }}</h3>
                    <div class="flex flex-col gap-3">
                        @forelse ($laporan->buktiPekerjaans as $bukti)
                            <x-bukti-item :bukti="$bukti" />
                        @empty
                            <p class="text-sm text-gray-500">{{ __('Tidak ada bukti pekerjaan.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div>
                <a href="{{ route('pekerja.laporan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Kembali') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
