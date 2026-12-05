<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Laporan Kerja') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Periksa bukti kerja, beri keputusan, dan pantau pekerja aktif.') }}</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-sm font-semibold text-green-800 ring-1 ring-green-100">
                <i class="fa-solid fa-file-circle-check" aria-hidden="true"></i>
                {{ __(':jumlah laporan', ['jumlah' => $ringkasan['total']]) }}
            </span>
        </div>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    <i class="fa-solid fa-circle-check mt-0.5" aria-hidden="true"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ([
                    ['Semua Laporan', 'fa-layer-group', $ringkasan['total'], 'text-slate-500'],
                    ['Menunggu', 'fa-hourglass-half', $ringkasan['menunggu'], 'text-amber-600'],
                    ['Perlu Revisi', 'fa-rotate', $ringkasan['revisi'], 'text-orange-600'],
                    ['Diterima', 'fa-circle-check', $ringkasan['disetujui'], 'text-green-600'],
                    ['Ditolak Final', 'fa-circle-xmark', $ringkasan['ditolak'], 'text-red-600'],
                ] as [$label, $icon, $jumlah, $iconClass])
                    <article class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __($label) }}</span>
                            <i class="fa-solid {{ $icon }} {{ $iconClass }}" aria-hidden="true"></i>
                        </div>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $jumlah }}</p>
                    </article>
                @endforeach
            </section>

            <section class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm sm:p-5">
                <form method="GET" action="{{ route('mandor.laporan.index') }}" class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                        <div class="lg:col-span-2">
                            <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                            <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua pertanian yang dikelola') }}</option>
                                @foreach ($pertanians as $pertanian)
                                    <option value="{{ $pertanian->id }}" @selected(($filters['pertanian_id'] ?? '') == $pertanian->id)>
                                        {{ $pertanian->nama_pertanian }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('pertanian_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Status laporan')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua status') }}</option>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="dari" :value="__('Tanggal dari')" />
                            <input id="dari" name="dari" type="date" value="{{ $filters['dari'] ?? '' }}" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                        </div>
                        <div>
                            <x-input-label for="sampai" :value="__('Tanggal sampai')" />
                            <input id="sampai" name="sampai" type="date" value="{{ $filters['sampai'] ?? '' }}" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                            <x-input-error :messages="$errors->get('sampai')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="min-w-0 flex-1">
                            <x-input-label for="search" :value="__('Cari pekerja, tugas, atau isi laporan')" />
                            <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('Ketik kata kunci...') }}" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                            <x-input-error :messages="$errors->get('search')" class="mt-2" />
                        </div>
                        <div class="flex flex-wrap items-end gap-2">
                            <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-green-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                <i class="fa-solid fa-filter" aria-hidden="true"></i>
                                {{ __('Terapkan') }}
                            </button>
                            <button type="submit" formaction="{{ route('mandor.laporan.pdf') }}" formtarget="_blank" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                <i class="fa-solid fa-file-pdf text-red-600" aria-hidden="true"></i>
                                {{ __('Ekspor PDF') }}
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500">{{ __('Pilih satu pertanian untuk mengekspor. PDF memuat catatan kerja dan status keanggotaan pekerja saat ini.') }}</p>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">
                    <div>
                        <h3 class="font-semibold text-slate-900">{{ __('Daftar Laporan Pekerja') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Buka detail untuk melihat bukti dan memberi keputusan.') }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ __(':jumlah hasil', ['jumlah' => $laporans->total()]) }}
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">{{ __('Pekerja') }}</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">{{ __('Tugas / Tanaman') }}</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">{{ __('Tanggal') }}</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">{{ __('Bukti') }}</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">{{ __('Status') }}</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($laporans as $laporan)
                                @php
                                    $statusClass = match ($laporan->status_validasi) {
                                        'disetujui' => 'bg-green-50 text-green-800 ring-green-200',
                                        'revisi' => 'bg-amber-50 text-amber-800 ring-amber-200',
                                        'ditolak' => 'bg-red-50 text-red-800 ring-red-200',
                                        default => 'bg-sky-50 text-sky-800 ring-sky-200',
                                    };
                                @endphp
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-4 py-4 sm:px-6">
                                        <p class="text-sm font-semibold text-slate-900">{{ $laporan->pekerja?->name ?? '-' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $laporan->tugas?->budidaya?->tanaman?->pertanian?->nama_pertanian ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-4 sm:px-6">
                                        <p class="text-sm font-medium text-slate-800">{{ $laporan->tugas?->judul_tugas ?? '-' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            {{ $laporan->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}
                                            @if ($laporan->tugas?->budidaya?->tanaman?->jenis)
                                                · {{ $laporan->tugas->budidaya->tanaman->jenis }}
                                            @endif
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 sm:px-6">{{ $laporan->tanggal_laporan?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 sm:px-6">
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-paperclip text-slate-400" aria-hidden="true"></i>
                                            {{ $laporan->bukti_pekerjaans_count }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $statusClass }}">
                                            {{ $statuses[$laporan->status_validasi] ?? $laporan->status_validasi }}
                                        </span>
                                        @if ($laporan->status_validasi === 'ditolak')
                                            <p class="mt-1 text-xs text-slate-500">{{ __('Tidak dapat dikirim ulang') }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-semibold sm:px-6">
                                        <a href="{{ route('mandor.laporan.show', $laporan) }}" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-green-700 transition hover:bg-green-50 hover:text-green-900">
                                            {{ $laporan->status_validasi === 'menunggu' ? __('Periksa') : __('Detail') }}
                                            <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-slate-700">{{ __('Belum ada laporan yang cocok.') }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ __('Ubah filter atau tunggu pekerja mengirim laporan.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($laporans->hasPages())
                    <div class="border-t border-slate-100 px-4 py-4 sm:px-6">{{ $laporans->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
