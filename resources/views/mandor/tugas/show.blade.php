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
                            <dt class="text-sm font-medium text-gray-500">{{ __('Nama Tugas') }}</dt>
                            <dd class="mt-1 text-lg font-medium text-gray-900">{{ $tugas->judul_tugas }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Pertanian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $selectedPertanian->nama_pertanian }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Kegiatan / Objek Pekerjaan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tugas->budidaya?->nama_kegiatan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanaman') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tugas->budidaya?->tanaman?->nama_tanaman ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Penanggung Jawab') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tugas->ditugaskanKe?->name ?? '-' }}</dd>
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

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('mandor.tugas.edit', ['tugas' => $tugas, 'pertanian_id' => $selectedPertanian->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Edit') }}
                        </a>
                        <a href="{{ route('mandor.jadwal.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Lihat Jadwal') }}
                        </a>
                        <a href="{{ route('mandor.tugas.index', ['pertanian_id' => $selectedPertanian->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <section class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                    <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">{{ __('Jadwal Pelaksanaan') }}</h3>
                            @if ($batasWaktu = $tugas->batasWaktuPenyelesaian())
                                <p class="mt-1 text-sm text-slate-600">{{ __('Batas penilaian penyelesaian mengikuti akhir jadwal terakhir') }} <strong>{{ $batasWaktu->format('d/m/Y H:i') }}</strong></p>
                            @endif
                        </div>
                        <div class="flex flex-col gap-3">
                            @forelse ($tugas->jadwalPekerjaans as $jadwal)
                                <div class="rounded-xl border border-slate-200 p-3 text-sm text-gray-700">
                                    <p class="font-medium">{{ $jadwal->tanggal?->format('d M Y') }}</p>
                                    <p>
                                        <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                    </p>
                                    <p class="text-gray-500">{{ $jadwal->keterangan ?: '-' }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">{{ __('Belum ada jadwal pelaksanaan.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <section class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                    <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">{{ __('Progres, Catatan, dan Riwayat Pengerjaan') }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Progres ditampilkan dari laporan yang dikirim pekerja.') }}</p>
                        </div>
                        <div class="flex flex-col gap-3">
                            @forelse ($tugas->laporanPekerjaans as $laporan)
                                <article class="rounded-xl border border-slate-200 p-3 text-sm text-gray-700">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="font-medium">{{ $laporan->tanggal_laporan?->format('d M Y') }}</p>
                                        <p>{{ App\Models\LaporanPekerjaan::STATUS_VALIDASI[$laporan->status_validasi] ?? $laporan->status_validasi }}</p>
                                    </div>
                                    <p class="mt-1 text-slate-600">{{ $laporan->pekerja?->name ?? __('Pekerja') }}</p>
                                    <p class="mt-2 whitespace-pre-line break-words">{{ $laporan->deskripsi }}</p>
                                    @if ($laporan->catatan_validasi)
                                        <p class="mt-2 text-slate-600">{{ __('Catatan Mandor:') }} {{ $laporan->catatan_validasi }}</p>
                                    @endif
                                    <a href="{{ route('mandor.laporan.show', $laporan) }}" class="mt-2 inline-block font-medium text-green-700 hover:text-green-900">{{ __('Lihat laporan') }}</a>
                                </article>
                            @empty
                                <p class="text-sm text-gray-500">{{ __('Belum ada laporan atau catatan pengerjaan.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
