<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Tanaman') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    @if ($tanaman->foto)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($tanaman->foto) }}" alt="{{ __('Foto') }} {{ $tanaman->nama_tanaman }}" class="h-56 w-full rounded-xl object-cover sm:max-w-md">
                    @endif
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Nama Tanaman') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->nama_tanaman }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Pertanian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->pertanian?->nama_pertanian ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Lokasi Pertanian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->pertanian?->lokasi ?? __('Belum tersedia') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Luas Pertanian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->pertanian?->luasLahanTerformat() ?? __('Belum tersedia') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Jenis') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->jenis }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Jumlah') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->jumlah }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanggal Tanam') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->tanggal_tanam?->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Umur Tanaman') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @if ($tanaman->umurDalamHari() !== null)
                                    {{ number_format($tanaman->umurDalamHari()) }} {{ __('hari') }}
                                @else
                                    {{ __('Belum tersedia') }}
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Status') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ App\Models\Tanaman::STATUSES[$tanaman->status] ?? $tanaman->status }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Petak / Kode Lahan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $tanaman->lahan?->kode_lahan ?? __('Belum tersedia') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tahap Pertumbuhan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ App\Models\Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? __('Belum tersedia') }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Kondisi Tanaman Saat Ini') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $tanaman->kondisi_tanaman ?: __('Belum tersedia') }}</dd>
                        </div>
                    </dl>

                    <section class="flex flex-col gap-5 border-t border-slate-100 pt-5">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ __('Riwayat Budidaya') }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Catatan kegiatan dan hasil panen tanaman.') }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                            <div>
                                <h4 class="font-semibold text-slate-800">{{ __('Kegiatan Budidaya') }}</h4>
                                <div class="mt-3 divide-y divide-slate-100">
                                    @forelse ($tanaman->kegiatanBudidayas as $kegiatan)
                                        <article class="py-3 first:pt-0 last:pb-0">
                                            <div class="flex flex-wrap items-start justify-between gap-2">
                                                <h5 class="font-medium text-slate-900">{{ $kegiatan->nama_kegiatan }}</h5>
                                                <span class="text-sm text-slate-500">{{ $kegiatan->tanggal?->format('d M Y') ?? __('Tanggal belum tersedia') }}</span>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-600">
                                                {{ __(App\Models\KegiatanBudidaya::STATUSES[$kegiatan->status] ?? $kegiatan->status) }}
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
                                <h4 class="font-semibold text-slate-800">{{ __('Hasil Panen') }}</h4>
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
                                        <p class="py-3 text-sm text-slate-500">{{ __('Belum ada hasil panen yang tercatat.') }}</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('pemilik.tanaman.edit', $tanaman) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Edit') }}
                        </a>
                        <a href="{{ route('pemilik.tanaman.index', ['pertanian_id' => $tanaman->pertanian_id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali ke Daftar Tanaman') }}
                        </a>
                        <a href="{{ route('pemilik.budidaya.index', ['pertanian_id' => $tanaman->pertanian_id]) }}" class="px-2 py-2.5 text-sm font-semibold text-green-700 hover:underline">
                            {{ __('Lihat Budidaya') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
