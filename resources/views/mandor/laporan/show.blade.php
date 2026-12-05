<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Pemeriksaan Laporan Kerja') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Periksa rincian dan bukti sebelum memberikan keputusan.') }}</p>
            </div>
            <a href="{{ route('mandor.laporan.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                {{ __('Kembali ke Laporan') }}
            </a>
        </div>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            @php
                $statusClass = match ($laporan->status_validasi) {
                    'disetujui' => 'bg-green-50 text-green-800 ring-green-200',
                    'revisi' => 'bg-amber-50 text-amber-800 ring-amber-200',
                    'ditolak' => 'bg-red-50 text-red-800 ring-red-200',
                    default => 'bg-sky-50 text-sky-800 ring-sky-200',
                };
            @endphp

            <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-green-50 to-white p-4 sm:p-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-700">{{ __('Laporan #:id', ['id' => $laporan->id]) }}</p>
                        <h3 class="mt-1 text-xl font-bold text-slate-900">{{ $laporan->tugas?->judul_tugas ?? '-' }}</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $laporan->tugas?->budidaya?->tanaman?->pertanian?->nama_pertanian ?? '-' }}
                            · {{ $laporan->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}
                            @if ($laporan->tugas?->budidaya?->tanaman?->jenis)
                                ({{ $laporan->tugas->budidaya->tanaman->jenis }})
                            @endif
                        </p>
                    </div>
                    <span class="inline-flex rounded-full px-3 py-1.5 text-sm font-semibold ring-1 {{ $statusClass }}">
                        {{ $statuses[$laporan->status_validasi] ?? $laporan->status_validasi }}
                    </span>
                </div>
                <div class="p-4 sm:p-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Pekerja') }}</dt>
                            <dd class="mt-1 font-semibold text-slate-900">{{ $laporan->pekerja?->name ?? '-' }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Tanggal laporan') }}</dt>
                            <dd class="mt-1 font-semibold text-slate-900">{{ $laporan->tanggal_laporan?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Status tugas') }}</dt>
                            <dd class="mt-1 font-semibold text-slate-900">{{ \App\Models\Tugas::STATUSES[$laporan->tugas?->status] ?? $laporan->tugas?->status ?? '-' }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Diperiksa oleh') }}</dt>
                            <dd class="mt-1 font-semibold text-slate-900">{{ $laporan->divalidasiOleh?->name ?? __('Belum diperiksa') }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2 lg:col-span-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Catatan hasil pekerjaan') }}</dt>
                            <dd class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $laporan->deskripsi ?: '-' }}</dd>
                        </div>
                        @if ($laporan->catatan_validasi)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 sm:col-span-2 lg:col-span-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-amber-800">{{ __('Catatan dari keputusan terakhir') }}</dt>
                                <dd class="mt-2 whitespace-pre-line text-sm leading-relaxed text-amber-950">{{ $laporan->catatan_validasi }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ __('Bukti Pengerjaan') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Klik gambar atau tautan untuk membuka bukti ukuran penuh.') }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ __(':jumlah file', ['jumlah' => $laporan->buktiPekerjaans->count()]) }}
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($laporan->buktiPekerjaans as $bukti)
                        <x-bukti-item :bukti="$bukti" class="bg-white transition hover:border-green-300 hover:shadow-sm" />
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-6 text-center sm:col-span-2 xl:col-span-3">
                            <i class="fa-regular fa-image text-2xl text-slate-300" aria-hidden="true"></i>
                            <p class="mt-2 text-sm text-slate-500">{{ __('Pekerja belum melampirkan bukti.') }}</p>
                        </div>
                    @endforelse
                </div>
            </section>

            @if ($laporan->status_validasi === 'menunggu')
                <section class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm sm:p-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-slate-900">{{ __('Keputusan Mandor') }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ __('Pilih satu keputusan. Catatan wajib untuk revisi atau penolakan final.') }}</p>
                    </div>

                    <div class="mb-5 grid grid-cols-1 gap-3 md:grid-cols-3">
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <p class="font-semibold text-green-900"><i class="fa-solid fa-circle-check mr-1" aria-hidden="true"></i>{{ __('Terima') }}</p>
                            <p class="mt-1 text-sm text-green-800">{{ __('Pekerjaan sesuai. Laporan disetujui dan tugas ditandai selesai.') }}</p>
                        </div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="font-semibold text-amber-900"><i class="fa-solid fa-rotate mr-1" aria-hidden="true"></i>{{ __('Minta Revisi') }}</p>
                            <p class="mt-1 text-sm text-amber-900">{{ __('Laporan belum diterima. Pekerja dapat memperbaiki dan mengirim ulang sesuai catatan.') }}</p>
                        </div>
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                            <p class="font-semibold text-red-900"><i class="fa-solid fa-circle-xmark mr-1" aria-hidden="true"></i>{{ __('Tolak Final') }}</p>
                            <p class="mt-1 text-sm text-red-900">{{ __('Penolakan final menutup tugas dan menghentikan pengiriman ulang. Buat tugas baru jika pekerjaan perlu diulang.') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('mandor.laporan.update', $laporan) }}" class="flex flex-col gap-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="catatan_validasi" :value="__('Catatan keputusan')" />
                            <textarea id="catatan_validasi" name="catatan_validasi" rows="4" maxlength="5000" placeholder="{{ __('Untuk revisi, tuliskan tindakan spesifik yang perlu diperbaiki...') }}" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">{{ old('catatan_validasi') }}</textarea>
                            <p class="mt-1 text-xs text-slate-500">{{ __('Wajib untuk Minta Revisi dan Tolak Final; opsional untuk Terima.') }}</p>
                            <x-input-error :messages="$errors->get('catatan_validasi')" class="mt-2" />
                        </div>

                        <x-input-error :messages="$errors->get('status_validasi')" />
                        <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-4">
                            <button type="submit" name="status_validasi" value="disetujui" class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                <i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('Terima Laporan') }}
                            </button>
                            <button type="submit" name="status_validasi" value="revisi" class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                                <i class="fa-solid fa-rotate" aria-hidden="true"></i>{{ __('Minta Revisi') }}
                            </button>
                            <button type="submit" name="status_validasi" value="ditolak" class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-700 shadow-sm transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                <i class="fa-solid fa-ban" aria-hidden="true"></i>{{ __('Tolak Final') }}
                            </button>
                        </div>
                    </form>
                </section>
            @else
                <section class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-6">
                    @if ($laporan->status_validasi === 'revisi')
                        <p class="font-semibold text-amber-900">{{ __('Menunggu pekerja memperbaiki dan mengirim ulang laporan.') }}</p>
                    @elseif ($laporan->status_validasi === 'ditolak')
                        <p class="font-semibold text-red-900">{{ __('Laporan ditolak secara final.') }}</p>
                        @if ($laporan->tugas?->status === 'ditutup')
                            <p class="mt-1 text-sm text-red-900">{{ __('Tugas telah ditutup. Jika pekerjaan perlu diulang, buat tugas baru di pertanian yang sama.') }}</p>
                            <a href="{{ route('mandor.tugas.create', ['pertanian_id' => $laporan->tugas->budidaya?->tanaman?->pertanian_id]) }}" class="mt-3 inline-flex text-sm font-semibold text-green-700 hover:underline">
                                {{ __('Buat tugas baru') }}
                            </a>
                        @endif
                    @else
                        <p class="font-semibold text-green-900">{{ __('Laporan diterima; tugas telah diselesaikan.') }}</p>
                    @endif
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
