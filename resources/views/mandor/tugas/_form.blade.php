<div>
    <x-input-label for="budidaya_id" :value="__('Kegiatan Budidaya')" />
    <select id="budidaya_id" name="budidaya_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required autofocus>
        <option value="">{{ __('Pilih Kegiatan') }}</option>
        @foreach ($budidayas as $budidaya)
            <option value="{{ $budidaya->id }}" {{ old('budidaya_id', $tugas?->budidaya_id) == $budidaya->id ? 'selected' : '' }}>
                {{ $budidaya->nama_kegiatan }} - {{ $budidaya->tanaman?->nama_tanaman ?? '-' }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('budidaya_id')" class="mt-2" />
</div>

<div>
    <x-input-label for="ditugaskan_ke" :value="__('Pekerja')" />
    <select id="ditugaskan_ke" name="ditugaskan_ke" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        <option value="">{{ __('Pilih Pekerja') }}</option>
        @foreach ($pekerjas as $pekerja)
            <option value="{{ $pekerja->id }}" {{ old('ditugaskan_ke', $tugas?->ditugaskan_ke) == $pekerja->id ? 'selected' : '' }}>
                {{ $pekerja->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('ditugaskan_ke')" class="mt-2" />
</div>

<div>
    <x-input-label for="judul_tugas" :value="__('Judul Tugas')" />
    <x-text-input id="judul_tugas" name="judul_tugas" type="text" class="mt-1 block w-full" :value="old('judul_tugas', $tugas?->judul_tugas)" required />
    <x-input-error :messages="$errors->get('judul_tugas')" class="mt-2" />
</div>

<div>
    <x-input-label for="deskripsi" :value="__('Deskripsi')" />
    <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('deskripsi', $tugas?->deskripsi) }}</textarea>
    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
</div>

<div>
    <x-input-label for="prioritas" :value="__('Prioritas')" />
    <select id="prioritas" name="prioritas" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($prioritas as $value => $label)
            <option value="{{ $value }}" {{ old('prioritas', $tugas?->prioritas) === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('prioritas')" class="mt-2" />
</div>

<div>
    <x-input-label for="status" :value="__('Status')" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}" {{ old('status', $tugas?->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>
