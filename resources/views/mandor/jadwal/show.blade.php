<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Jadwal') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <section class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">{{ $jadwal->tugas?->judul_tugas ?? '-' }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $pertanian?->nama_pertanian ?? '-' }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                            {{ $statusLabels[$jadwal->tugas?->status] ?? '-' }}
                        </span>
                    </div>

                    <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-slate-500">{{ __('Tanggal pelaksanaan') }}</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $jadwal->tanggal?->format('d M Y') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">{{ __('Waktu pelaksanaan') }}</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">{{ __('Penanggung jawab') }}</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $jadwal->tugas?->ditugaskanKe?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">{{ __('Lokasi pekerjaan') }}</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $pertanian?->lokasi ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">{{ __('Tanaman') }}</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $jadwal->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">{{ __('Kegiatan budidaya') }}</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $jadwal->tugas?->budidaya?->nama_kegiatan ?? '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-slate-500">{{ __('Keterangan jadwal') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-slate-900">{{ $jadwal->keterangan ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-slate-500">{{ __('Informasi tugas') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-slate-900">{{ $jadwal->tugas?->deskripsi ?: '-' }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('mandor.tugas.show', $jadwal->tugas) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-transparent bg-[#2e7d32] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                            {{ __('Buka detail tugas') }}
                        </a>
                        <a href="{{ route('mandor.jadwal.index', ['pertanian_id' => $pertanian->id, 'mode' => 'day', 'tanggal' => $jadwal->tanggal?->toDateString()]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                            {{ __('Kembali ke agenda') }}
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
