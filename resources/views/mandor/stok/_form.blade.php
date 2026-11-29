<div>
    <x-input-label for="pertanian_id" :value="__('Pertanian')" />
    <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required autofocus>
        <option value="">{{ __('Pilih Pertanian') }}</option>
        @foreach ($pertanians as $pertanian)
            <option value="{{ $pertanian->id }}" {{ old('pertanian_id', $stok?->pertanian_id) == $pertanian->id ? 'selected' : '' }}>
                {{ $pertanian->nama_pertanian }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('pertanian_id')" class="mt-2" />
</div>

<div>
    <x-input-label for="nama_barang" :value="__('Nama Barang')" />
    <x-text-input id="nama_barang" name="nama_barang" type="text" class="mt-1 block w-full" :value="old('nama_barang', $stok?->nama_barang)" required />
    <x-input-error :messages="$errors->get('nama_barang')" class="mt-2" />
</div>

<div>
    <x-input-label for="jenis_barang" :value="__('Jenis Barang')" />
    <x-text-input id="jenis_barang" name="jenis_barang" type="text" class="mt-1 block w-full" :value="old('jenis_barang', $stok?->jenis_barang)" required />
    <x-input-error :messages="$errors->get('jenis_barang')" class="mt-2" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <div>
        <x-input-label for="jumlah" :value="__('Jumlah')" />
        <x-text-input id="jumlah" name="jumlah" type="number" min="0" step="0.01" class="mt-1 block w-full" :value="old('jumlah', $stok?->jumlah)" required />
        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="satuan" :value="__('Satuan')" />
        <x-text-input id="satuan" name="satuan" type="text" class="mt-1 block w-full" :value="old('satuan', $stok?->satuan)" required />
        <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="tanggal_masuk" :value="__('Tanggal Masuk')" />
    <x-text-input id="tanggal_masuk" name="tanggal_masuk" type="date" class="mt-1 block w-full" :value="old('tanggal_masuk', $stok?->tanggal_masuk?->toDateString())" required />
    <x-input-error :messages="$errors->get('tanggal_masuk')" class="mt-2" />
</div>

<div>
    <x-input-label for="keterangan" :value="__('Keterangan')" />
    <textarea id="keterangan" name="keterangan" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('keterangan', $stok?->keterangan) }}</textarea>
    <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
</div>
