<div class="flex flex-col gap-6">
    <div>
        <x-input-label for="nama_pertanian" :value="__('Nama Pertanian')" />
        <x-text-input id="nama_pertanian" name="nama_pertanian" type="text" class="mt-1 block w-full" :value="old('nama_pertanian', $pertanian?->nama_pertanian)" required autofocus />
        <x-input-error :messages="$errors->get('nama_pertanian')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="lokasi" :value="__('Lokasi')" />
        <x-text-input id="lokasi" name="lokasi" type="text" class="mt-1 block w-full" :value="old('lokasi', $pertanian?->lokasi)" required />
        <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="luas_lahan" :value="__('Luas Lahan')" />
        <div class="mt-1 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <x-text-input id="luas_lahan" name="luas_lahan" type="number" step="0.01" min="0" class="block w-full" :value="old('luas_lahan', $pertanian?->luas_lahan)" required />
            </div>
            <div>
                <label for="satuan_luas" class="sr-only">{{ __('Satuan Luas') }}</label>
                <select id="satuan_luas" name="satuan_luas" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
                    @foreach (\App\Models\Pertanian::SATUAN_LUAS as $nilai => $satuan)
                        <option value="{{ $nilai }}" @selected(old('satuan_luas', $pertanian?->satuan_luas ?? \App\Models\Pertanian::DEFAULT_SATUAN_LUAS) === $nilai)>
                            {{ __($satuan['label']) }} ({{ $satuan['simbol'] }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <p class="mt-1 text-xs text-gray-500">{{ __('Contoh: 1,5 hektar, 500 meter persegi, atau 12 dekameter persegi.') }}</p>
        <x-input-error :messages="$errors->get('luas_lahan')" class="mt-2" />
        <x-input-error :messages="$errors->get('satuan_luas')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="deskripsi" :value="__('Deskripsi')" />
        <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm">{{ old('deskripsi', $pertanian?->deskripsi) }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>

    <div class="rounded-xl border border-slate-200 p-4">
        <input type="hidden" name="menerima_mandor" value="0">
        <label for="menerima_mandor" class="flex items-start gap-3">
            <input id="menerima_mandor" name="menerima_mandor" type="checkbox" value="1" class="mt-1 rounded border-slate-300 text-green-600 shadow-sm focus:ring-green-600" @checked((bool) old('menerima_mandor', $pertanian?->menerima_mandor ?? false))>
            <span>
                <span class="block text-sm font-medium text-gray-900">{{ __('Membuka lowongan Mandor') }}</span>
                <span class="mt-1 block text-sm text-gray-500">{{ __('Mandor dapat melihat pertanian ini dan mengirim pengajuan. Menutup lowongan tidak mengubah pengajuan yang sedang menunggu atau Mandor yang sudah aktif.') }}</span>
            </span>
        </label>
        <x-input-error :messages="$errors->get('menerima_mandor')" class="mt-2" />
    </div>
</div>
