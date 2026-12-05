@php
    $sedangRevisi = $laporan !== null;
    $formAction = $sedangRevisi
        ? route('pekerja.laporan.update', $laporan)
        : route('pekerja.laporan.store');
@endphp

<section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-6 p-4 sm:p-6">
        @csrf
        @if ($sedangRevisi)
            @method('PUT')
        @endif

        @if ($sedangRevisi)
            <input type="hidden" name="tugas_id" value="{{ $laporan->tugas_id }}">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Tugas yang dilaporkan') }}</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $laporan->tugas?->judul_tugas ?? '-' }}</p>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $laporan->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}
                    @if ($laporan->tugas?->budidaya?->tanaman?->jenis)
                        · {{ $laporan->tugas->budidaya->tanaman->jenis }}
                    @endif
                    · {{ $laporan->tugas?->budidaya?->tanaman?->pertanian?->nama_pertanian ?? '-' }}
                </p>
            </div>
        @elseif ($tugasOptions->isNotEmpty())
            <div>
                <x-input-label for="tugas_id" :value="__('Tugas yang dilaporkan')" />
                <select id="tugas_id" name="tugas_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600" required autofocus>
                    <option value="">{{ __('Pilih tugas') }}</option>
                    @foreach ($tugasOptions as $tugas)
                        <option value="{{ $tugas->id }}" @selected(old('tugas_id', request('tugas_id')) == $tugas->id)>
                            #{{ $tugas->id }} · {{ $tugas->judul_tugas }}
                            @if ($tugas->budidaya?->tanaman)
                                — {{ $tugas->budidaya->tanaman->nama_tanaman }}
                                ({{ $tugas->budidaya->tanaman->jenis ?? __('Jenis belum dicatat') }})
                                · {{ $tugas->budidaya->tanaman->pertanian?->nama_pertanian ?? '-' }}
                            @endif
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('tugas_id')" class="mt-2" />
            </div>
        @else
            <div role="status" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                {{ __('Belum ada tugas yang dapat dikirimi laporan. Tugas yang sudah memiliki laporan tidak dapat dikirimi duplikat.') }}
            </div>
        @endif

        <div>
            <x-input-label for="tanggal_laporan" :value="__('Tanggal pekerjaan')" />
            <x-text-input id="tanggal_laporan" name="tanggal_laporan" type="date" class="mt-1 block w-full" :value="old('tanggal_laporan', $laporan?->tanggal_laporan?->toDateString() ?? now()->toDateString())" required />
            <x-input-error :messages="$errors->get('tanggal_laporan')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="deskripsi" :value="__('Rincian hasil pekerjaan')" />
            <textarea id="deskripsi" name="deskripsi" rows="5" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>{{ old('deskripsi', $laporan?->deskripsi) }}</textarea>
            <p class="mt-1 text-sm text-slate-500">{{ __('Jelaskan pekerjaan yang dilakukan, hasilnya, dan bagian yang telah diperbaiki.') }}</p>
            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
        </div>

        @if ($sedangRevisi && $laporan->buktiPekerjaans->isNotEmpty())
            <div class="flex flex-col gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-slate-800">{{ __('Bukti yang sudah dikirim') }}</h3>
                    <p class="mt-1 text-xs text-slate-500">{{ __('Bukti sebelumnya tetap tersimpan sebagai bagian dari riwayat laporan.') }}</p>
                </div>
                @foreach ($laporan->buktiPekerjaans as $bukti)
                    <x-bukti-item :bukti="$bukti" />
                @endforeach
            </div>
        @endif

        <div>
            <x-input-label for="bukti" :value="$sedangRevisi ? __('Tambahkan bukti perbaikan (opsional)') : __('Bukti pekerjaan (opsional)')" />
            <input id="bukti" name="bukti[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block w-full rounded-xl border border-slate-200 text-sm text-slate-700 file:mr-4 file:border-0 file:bg-green-50 file:px-4 file:py-2.5 file:font-semibold file:text-green-800 hover:file:bg-green-100">
            <p class="mt-2 text-sm text-slate-500">{{ __('Format: JPG, PNG, atau PDF. Maksimal 2 MB per file. Bukti baru akan ditambahkan tanpa menghapus bukti sebelumnya.') }}</p>
            <x-input-error :messages="$errors->get('bukti')" class="mt-2" />
            <x-input-error :messages="$errors->get('bukti.*')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
            @if ($sedangRevisi || $tugasOptions->isNotEmpty())
                <x-primary-button>{{ $sedangRevisi ? __('Kirim Ulang untuk Diperiksa') : __('Kirim Laporan') }}</x-primary-button>
            @endif
            <a href="{{ $sedangRevisi ? route('pekerja.laporan.show', $laporan) : route('pekerja.laporan.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                {{ __('Batal') }}
            </a>
        </div>
    </form>
</section>
