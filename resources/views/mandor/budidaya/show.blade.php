<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Budidaya') }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ $tanaman->nama_tanaman }}</p>
        </div>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 sm:p-6">
                <div class="flex flex-col gap-6 sm:flex-row">
                    <div class="flex h-40 shrink-0 items-center justify-center rounded-xl bg-green-50 text-center text-green-700 sm:w-56">
                        @if ($tanaman->foto)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($tanaman->foto) }}" alt="{{ __('Foto') }} {{ $tanaman->nama_tanaman }}" class="h-full w-full rounded-xl object-cover">
                        @else
                            <div>
                                <i class="fa-solid fa-seedling text-4xl" aria-hidden="true"></i>
                                <p class="mt-2 text-xs font-medium">{{ __('Foto belum tersedia') }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $tanaman->nama_tanaman }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $selectedPertanian->nama_pertanian }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $tanaman->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ __($statusTanaman[$tanaman->status] ?? $tanaman->status) }}
                            </span>
                        </div>

                        <dl class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Jenis') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $tanaman->jenis ?: __('Belum tersedia') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Nama pertanian') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $tanaman->pertanian?->nama_pertanian ?? __('Belum tersedia') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Lokasi pertanian') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $tanaman->pertanian?->lokasi ?? __('Belum tersedia') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Luas pertanian') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $tanaman->pertanian?->luasLahanTerformat() ?? __('Belum tersedia') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Petak / kode lahan') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $tanaman->lahan?->kode_lahan ?? __('Belum tersedia') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Jumlah tanaman') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ number_format($tanaman->jumlah) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Tanggal tanam') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $tanaman->tanggal_tanam?->format('d M Y') ?? __('Belum tersedia') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Umur tanaman') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">
                                    @if ($tanaman->umurDalamHari() !== null)
                                        {{ number_format($tanaman->umurDalamHari()) }} {{ __('hari') }}
                                    @else
                                        {{ __('Belum tersedia') }}
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">{{ __('Status budidaya') }}</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ __($statusTanaman[$tanaman->status] ?? $tanaman->status) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 sm:p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ __('Perkembangan Tanaman') }}</h3>
                <p class="mt-2 text-sm text-slate-600">
                    {{ App\Models\Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? __('Belum tersedia') }}
                </p>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 sm:p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ __('Kondisi Tanaman') }}</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $tanaman->kondisi_tanaman ?: __('Belum tersedia') }}</p>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 sm:p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ __('Riwayat Budidaya') }}</h3>

                <div class="mt-4 flex flex-col gap-6">
                    <div>
                        <h4 class="font-semibold text-slate-800">{{ __('Riwayat kegiatan') }}</h4>
                        <div class="mt-3 divide-y divide-slate-100">
                            @forelse ($tanaman->kegiatanBudidayas as $kegiatan)
                                <article class="py-3 first:pt-0 last:pb-0">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <h5 class="font-medium text-slate-900">{{ $kegiatan->nama_kegiatan }}</h5>
                                        <span class="text-sm text-slate-500">{{ $kegiatan->tanggal?->format('d M Y') ?? __('Tanggal belum tersedia') }}</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ __($statusKegiatan[$kegiatan->status] ?? $kegiatan->status) }}
                                        @if ($kegiatan->deskripsi)
                                            <span aria-hidden="true">·</span> {{ $kegiatan->deskripsi }}
                                        @endif
                                    </p>
                                </article>
                            @empty
                                <p class="py-3 text-sm text-slate-500">{{ __('Belum ada riwayat kegiatan yang tercatat.') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-slate-800">{{ __('Informasi panen') }}</h4>
                        <div class="mt-3 divide-y divide-slate-100">
                            @forelse ($tanaman->panens as $panen)
                                <article class="flex flex-wrap items-center justify-between gap-2 py-3 first:pt-0 last:pb-0">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $panen->jumlah }} {{ $panen->satuan }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ __('Kualitas') }}: {{ $panen->kualitas }}</p>
                                    </div>
                                    <span class="text-sm text-slate-500">{{ $panen->tanggal_panen?->format('d M Y') ?? __('Tanggal belum tersedia') }}</span>
                                </article>
                            @empty
                                <p class="py-3 text-sm text-slate-500">{{ __('Belum ada informasi panen yang tercatat.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 sm:p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ __('Pekerjaan Terkait') }}</h3>
                <div class="mt-4 flex flex-col divide-y divide-slate-100">
                    @php
                        $adaTugas = $tanaman->kegiatanBudidayas->contains(
                            fn ($kegiatan) => $kegiatan->tugas->isNotEmpty()
                        );
                    @endphp

                    @if ($adaTugas)
                        @foreach ($tanaman->kegiatanBudidayas as $kegiatan)
                            @foreach ($kegiatan->tugas as $tugas)
                                <article class="py-3 first:pt-0 last:pb-0">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div>
                                            <h4 class="font-medium text-slate-900">{{ $tugas->judul_tugas }}</h4>
                                            <p class="mt-1 text-sm text-slate-500">{{ __('Kegiatan') }}: {{ $kegiatan->nama_kegiatan }}</p>
                                        </div>
                                        <span class="text-sm text-slate-500">{{ __(\App\Models\Tugas::STATUSES[$tugas->status] ?? $tugas->status) }}</span>
                                    </div>
                                    <dl class="mt-2 grid grid-cols-1 gap-2 text-sm sm:grid-cols-2">
                                        <div>
                                            <dt class="text-slate-500">{{ __('Pekerja') }}</dt>
                                            <dd class="text-slate-800">{{ $tugas->ditugaskanKe?->name ?? __('Belum ditentukan') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Jadwal pekerjaan') }}</dt>
                                            <dd class="text-slate-800">
                                                @forelse ($tugas->jadwalPekerjaans as $jadwal)
                                                    <span class="block">
                                                        {{ $jadwal->tanggal?->format('d M Y') ?? __('Tanggal belum tersedia') }}
                                                        · <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                                    </span>
                                                @empty
                                                    {{ __('Belum dijadwalkan') }}
                                                @endforelse
                                            </dd>
                                        </div>
                                    </dl>
                                </article>
                            @endforeach
                        @endforeach
                    @else
                        <p class="py-3 text-sm text-slate-500">{{ __('Belum ada pekerjaan terkait yang tercatat.') }}</p>
                    @endif
                </div>
            </section>

            <div>
                <a href="{{ route('mandor.budidaya.index', ['pertanian_id' => $selectedPertanian->id]) }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                    {{ __('Kembali ke Daftar Budidaya') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
