{{--
    Kartu cuaca ringkas untuk dashboard.
    $cuaca opsional (bentuk sama dengan halaman Cuaca: status, lokasi, pesan, prakiraan[] {waktu, suhu, kelembapan, curah_hujan}).
    Jika controller belum mengirim $cuaca, kartu menampilkan ajakan membuka halaman Cuaca.
--}}
@props(['cuaca' => null, 'href' => null, 'variant' => 'card'])

@php
    $ok = is_array($cuaca) && ($cuaca['status'] ?? 'error') !== 'error' && ! empty($cuaca['prakiraan']);
    $now = $ok ? (array) collect($cuaca['prakiraan'])->first() : [];
    $suhu = $now['suhu'] ?? null;
    $lembap = $now['kelembapan'] ?? null;
    $hujan = $now['curah_hujan'] ?? null;
    $kondisi = $now['kondisi'] ?? $now['deskripsi'] ?? ($hujan !== null ? ((float) $hujan > 0 ? __('Berpotensi hujan') : __('Tidak hujan')) : __('Prakiraan terbaru'));
    $icon = $hujan !== null && (float) $hujan > 0 ? 'fa-cloud-rain' : 'fa-cloud-sun';
    $rekomendasi = $hujan !== null && (float) $hujan > 5
        ? __('Curah hujan cukup tinggi. Tunda penyiraman dan pemupukan, periksa saluran air lahan.')
        : (($suhu !== null && (float) $suhu >= 33)
            ? __('Suhu tinggi. Lakukan penyiraman pagi atau sore hari.')
            : __('Kondisi cukup baik untuk penyiraman dan perawatan tanaman.'));
@endphp

@if ($ok)
    <div class="rounded-2xl bg-gradient-to-br from-blue-50 to-slate-50 p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="whitespace-nowrap text-3xl font-bold text-slate-900 sm:text-4xl">{{ $suhu !== null ? round((float) $suhu).'°C' : '-' }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $kondisi }}</p>
            </div>
            <i class="fa-solid {{ $icon }} shrink-0 text-4xl text-slate-700 sm:text-5xl" aria-hidden="true"></i>
        </div>
        <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
            <div class="min-w-0">
                <dt class="truncate text-xs text-slate-500">{{ __('Kelembapan') }}</dt>
                <dd class="font-semibold text-slate-900">{{ $lembap !== null ? $lembap.'%' : '-' }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="truncate text-xs text-slate-500">{{ __('Curah Hujan') }}</dt>
                <dd class="font-semibold text-slate-900">{{ $hujan !== null ? $hujan.' mm' : '-' }}</dd>
            </div>
        </dl>
        @if (! empty($cuaca['lokasi']))
            <p class="mt-3 truncate text-xs text-slate-500"><i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i>{{ $cuaca['lokasi'] }}</p>
        @endif
    </div>
    <div class="mt-4 rounded-xl bg-green-50 p-4">
        <p class="text-xs font-semibold text-[#2e7d32]">{{ __('Rekomendasi') }}</p>
        <p class="mt-1 text-sm text-green-800">{{ $rekomendasi }}</p>
    </div>
@else
    <x-dash.empty icon="fa-cloud-sun"
        :message="is_array($cuaca) && ! empty($cuaca['pesan']) ? $cuaca['pesan'] : __('Lihat prakiraan cuaca terbaru untuk lokasi lahan Anda.')"
        :action-label="$href ? __('Buka Informasi Cuaca') : null"
        :action-href="$href" />
@endif
