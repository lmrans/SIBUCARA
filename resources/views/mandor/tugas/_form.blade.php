<input type="hidden" name="pertanian_id" value="{{ $selectedPertanian->id }}">

<div class="rounded-xl bg-slate-50 p-4">
    <p class="text-sm font-medium text-slate-800">{{ __('Pertanian aktif') }}</p>
    <p class="mt-1 text-sm text-slate-600">{{ $selectedPertanian->nama_pertanian }}</p>
</div>

<div>
    <x-input-label for="budidaya_id" :value="__('Kegiatan / Objek Pekerjaan')" />
    <select id="budidaya_id" name="budidaya_id" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required autofocus>
        <option value="">{{ __('Pilih Kegiatan') }}</option>
        @foreach ($budidayas as $budidaya)
            <option value="{{ $budidaya->id }}" {{ old('budidaya_id', $tugas?->budidaya_id) == $budidaya->id ? 'selected' : '' }}>
                {{ $budidaya->nama_kegiatan }} - {{ $budidaya->tanaman?->nama_tanaman ?? '-' }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('budidaya_id')" class="mt-2" />
    <p class="mt-1 text-sm text-slate-500">{{ __('Kegiatan budidaya dan tanaman menjadi objek pekerjaan; kategori terpisah belum tersedia.') }}</p>
</div>

<div>
    <x-input-label for="ditugaskan_ke" :value="__('Pekerja')" />
    <select id="ditugaskan_ke" name="ditugaskan_ke" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required>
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
    <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm">{{ old('deskripsi', $tugas?->deskripsi) }}</textarea>
    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
</div>

<div>
    <x-input-label for="prioritas" :value="__('Prioritas')" />
    <select id="prioritas" name="prioritas" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required>
        @foreach ($prioritas as $value => $label)
            <option value="{{ $value }}" {{ old('prioritas', $tugas?->prioritas) === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('prioritas')" class="mt-2" />
</div>

<section x-data="{ jadwals: @js($jadwals) }" class="flex flex-col gap-4 rounded-xl border border-slate-200 p-4 sm:p-5">
    <input type="hidden" name="jadwals_present" value="1">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="font-semibold text-slate-900">{{ __('Jadwal Pelaksanaan') }}</h3>
            <p class="mt-1 text-sm text-slate-600">{{ __('Atur satu atau beberapa tanggal untuk tugas ini. Tanggal wajib diisi; waktu dan keterangan bersifat opsional.') }}</p>
        </div>
        <button type="button"
                @click="if (jadwals.length < 20) jadwals.push({ id: null, tanggal: '', waktu_mulai: '', waktu_selesai: '', keterangan: '' })"
                :disabled="jadwals.length >= 20"
                class="inline-flex items-center justify-center rounded-xl border border-green-200 bg-green-50 px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-100 disabled:cursor-not-allowed disabled:opacity-50">
            {{ __('Tambah Tanggal') }}
        </button>
    </div>

    @foreach ($errors->getMessages() as $field => $messages)
        @if (str_starts_with($field, 'jadwals.'))
            @foreach ($messages as $message)
                <p class="text-sm text-red-600">{{ $message }}</p>
            @endforeach
        @endif
    @endforeach

    <template x-for="(jadwal, index) in jadwals" :key="jadwal.id || index">
        <fieldset class="flex flex-col gap-4 rounded-xl bg-slate-50 p-4">
            <legend class="sr-only">{{ __('Jadwal') }} <span x-text="index + 1"></span></legend>
            <input type="hidden" :name="'jadwals[' + index + '][id]'" x-model="jadwal.id">

            <div class="flex items-center justify-between gap-3">
                <h4 class="text-sm font-semibold text-slate-800">
                    {{ __('Jadwal') }} <span x-text="index + 1"></span>
                </h4>
                <button type="button"
                        @click="jadwals.splice(index, 1)"
                        class="text-sm font-medium text-red-600 hover:text-red-800">
                    {{ __('Hapus tanggal') }}
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label :for="'jadwals-' + index + '-tanggal'" class="block text-sm font-medium text-gray-700">{{ __('Tanggal') }}</label>
                    <input :id="'jadwals-' + index + '-tanggal'"
                           :name="'jadwals[' + index + '][tanggal]'"
                           x-model="jadwal.tanggal"
                           type="date"
                           class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">
                </div>
                <div>
                    <label :for="'jadwals-' + index + '-waktu-mulai'" class="block text-sm font-medium text-gray-700">{{ __('Waktu Mulai (opsional)') }}</label>
                    <input :id="'jadwals-' + index + '-waktu-mulai'"
                           :name="'jadwals[' + index + '][waktu_mulai]'"
                           x-model="jadwal.waktu_mulai"
                           type="time"
                           class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">
                </div>
                <div>
                    <label :for="'jadwals-' + index + '-waktu-selesai'" class="block text-sm font-medium text-gray-700">{{ __('Waktu Selesai (opsional)') }}</label>
                    <input :id="'jadwals-' + index + '-waktu-selesai'"
                           :name="'jadwals[' + index + '][waktu_selesai]'"
                           x-model="jadwal.waktu_selesai"
                           type="time"
                           class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">
                </div>
            </div>

            <div>
                <label :for="'jadwals-' + index + '-keterangan'" class="block text-sm font-medium text-gray-700">{{ __('Keterangan (opsional)') }}</label>
                <textarea :id="'jadwals-' + index + '-keterangan'"
                          :name="'jadwals[' + index + '][keterangan]'"
                          x-model="jadwal.keterangan"
                          rows="2"
                          maxlength="2000"
                          class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600"></textarea>
            </div>
        </fieldset>
    </template>
</section>
