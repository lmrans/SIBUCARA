@php
    $stokPanen = $panens->mapWithKeys(function ($panen) use ($penjualan) {
        $terjual = (float) $panen->jumlah_terjual;
        $jumlahSaatIni = $penjualan?->panen_id === $panen->id ? (float) $penjualan->jumlah : 0;

        return [$panen->id => [
            'terjual' => $terjual,
            'tersedia' => max(0, round((float) $panen->jumlah - $terjual, 2)),
            'maksimum' => max(0, round((float) $panen->jumlah - $terjual + $jumlahSaatIni, 2)),
            'satuan' => $panen->satuan,
        ]];
    });
    $satuanAsal = $stokPanen->get($penjualan?->panen_id)['satuan'] ?? null;
    $panenTerpilih = old('panen_id', $penjualan?->panen_id);
@endphp

<div class="flex flex-col gap-6" x-data="{
    stok: @js($stokPanen),
    panenId: @js(is_scalar($panenTerpilih) ? (string) $panenTerpilih : ''),
    format(jumlah) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(jumlah);
    },
}">
    <div>
        <x-input-label for="panen_id" :value="__('Hasil Panen')" />
        <select id="panen_id" name="panen_id" x-model="panenId" aria-describedby="info-stok-panen" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
            <option value="">{{ __('Pilih Hasil Panen') }}</option>
            @foreach ($panens as $panen)
                <option value="{{ $panen->id }}" @selected(old('panen_id', $penjualan?->panen_id) == $panen->id)
                    @disabled(($stokPanen[$panen->id]['maksimum'] <= 0 && $penjualan?->panen_id !== $panen->id) || ($satuanAsal !== null && $satuanAsal !== $panen->satuan))>
                    {{ $panen->tanaman?->nama_tanaman ?? '-' }} · {{ $panen->tanaman?->pertanian?->nama_pertanian }} · {{ $panen->tanggal_panen?->format('d/m/Y') }}
                    ({{ number_format($stokPanen[$panen->id]['tersedia'], 2, ',', '.') }} {{ $panen->satuan }} tersedia)
                </option>
            @endforeach
        </select>
        <div id="info-stok-panen" aria-live="polite" class="mt-2 text-sm text-slate-600">
            <template x-if="stok[panenId]">
                <dl class="flex flex-wrap gap-x-6 gap-y-2 rounded-xl bg-slate-50 p-3">
                    <div><dt>{{ __('Terjual') }}</dt><dd class="font-semibold" x-text="format(stok[panenId].terjual) + ' ' + stok[panenId].satuan"></dd></div>
                    <div><dt>{{ __('Tersedia') }}</dt><dd class="font-semibold" x-text="format(stok[panenId].tersedia) + ' ' + stok[panenId].satuan"></dd></div>
                    @if ($penjualan)
                        <div><dt>{{ __('Maksimum untuk transaksi ini') }}</dt><dd class="font-semibold" x-text="format(stok[panenId].maksimum) + ' ' + stok[panenId].satuan"></dd></div>
                    @endif
                </dl>
            </template>
            <p class="mt-2">{{ __('Jumlah penjualan dan harga satuan memakai satuan hasil panen yang dipilih.') }}</p>
            @if ($penjualan)
                <p>{{ __('Pada pengeditan, pilihan panen dibatasi ke satuan yang sama dengan transaksi awal.') }}</p>
            @endif
        </div>
        <x-input-error :messages="$errors->get('panen_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tanggal_penjualan" :value="__('Tanggal Penjualan')" />
        <x-text-input id="tanggal_penjualan" name="tanggal_penjualan" type="date" class="mt-1 block w-full" :value="old('tanggal_penjualan', $penjualan?->tanggal_penjualan?->format('Y-m-d'))" required autofocus />
        <x-input-error :messages="$errors->get('tanggal_penjualan')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="pembeli" :value="__('Pembeli')" />
        <x-text-input id="pembeli" name="pembeli" type="text" class="mt-1 block w-full" :value="old('pembeli', $penjualan?->pembeli)" required />
        <x-input-error :messages="$errors->get('pembeli')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <x-input-label for="jumlah" :value="__('Jumlah')" />
            <x-text-input id="jumlah" name="jumlah" type="number" step="0.01" min="0.01" x-bind:max="stok[panenId]?.maksimum" aria-describedby="info-stok-panen" class="mt-1 block w-full" :value="old('jumlah', $penjualan?->jumlah)" required />
            <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="harga_satuan" :value="__('Harga Satuan')" />
            <x-text-input id="harga_satuan" name="harga_satuan" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('harga_satuan', $penjualan?->harga_satuan)" required />
            <x-input-error :messages="$errors->get('harga_satuan')" class="mt-2" />
        </div>
    </div>

    <p class="text-sm text-gray-600">{{ __('Total harga dihitung otomatis dari jumlah dikali harga satuan.') }}</p>
</div>
