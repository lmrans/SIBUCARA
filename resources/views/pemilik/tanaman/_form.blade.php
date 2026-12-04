<div class="flex flex-col gap-6">
    <div>
        <x-input-label for="pertanian_id" :value="__('Pertanian')" />
        <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
            <option value="">{{ __('Pilih Pertanian') }}</option>
            @foreach ($pertanians as $pertanian)
                <option value="{{ $pertanian->id }}" @selected(old('pertanian_id', $tanaman?->pertanian_id) == $pertanian->id)>{{ $pertanian->nama_pertanian }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('pertanian_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nama_tanaman" :value="__('Nama Tanaman')" />
        <x-text-input id="nama_tanaman" name="nama_tanaman" type="text" class="mt-1 block w-full" :value="old('nama_tanaman', $tanaman?->nama_tanaman)" required autofocus />
        <x-input-error :messages="$errors->get('nama_tanaman')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="jenis" :value="__('Jenis')" />
        <x-text-input id="jenis" name="jenis" type="text" class="mt-1 block w-full" :value="old('jenis', $tanaman?->jenis)" required />
        <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="jumlah" :value="__('Jumlah')" />
        <x-text-input id="jumlah" name="jumlah" type="number" min="1" class="mt-1 block w-full" :value="old('jumlah', $tanaman?->jumlah)" required />
        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tanggal_tanam" :value="__('Tanggal Tanam')" />
        <x-text-input id="tanggal_tanam" name="tanggal_tanam" type="date" class="mt-1 block w-full" :value="old('tanggal_tanam', $tanaman?->tanggal_tanam?->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('tanggal_tanam')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
            @foreach (App\Models\Tanaman::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $tanaman?->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="kode_lahan" :value="__('Petak / Kode Lahan')" />
        <x-text-input id="kode_lahan" name="kode_lahan" type="text" class="mt-1 block w-full" :value="old('kode_lahan', $tanaman?->lahan?->kode_lahan)" :placeholder="__('Contoh: A-01')" />
        <p class="mt-1 text-sm text-slate-500">{{ __('Kode yang sama pada pertanian yang sama akan menggunakan petak yang sama.') }}</p>
        <x-input-error :messages="$errors->get('kode_lahan')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tahap_pertumbuhan" :value="__('Tahap Pertumbuhan')" />
        <select id="tahap_pertumbuhan" name="tahap_pertumbuhan" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">
            <option value="">{{ __('Pilih tahap pertumbuhan') }}</option>
            @foreach (App\Models\Tanaman::GROWTH_STAGES as $value => $label)
                <option value="{{ $value }}" @selected(old('tahap_pertumbuhan', $tanaman?->tahap_pertumbuhan) === $value)>{{ __($label) }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('tahap_pertumbuhan')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="kondisi_tanaman" :value="__('Kondisi Tanaman Saat Ini')" />
        <textarea id="kondisi_tanaman" name="kondisi_tanaman" rows="4" maxlength="2000" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">{{ old('kondisi_tanaman', $tanaman?->kondisi_tanaman) }}</textarea>
        <x-input-error :messages="$errors->get('kondisi_tanaman')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="foto" :value="__('Foto Tanaman')" />
        @if ($tanaman?->foto)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($tanaman->foto) }}" alt="{{ __('Foto') }} {{ $tanaman->nama_tanaman }}" class="mt-2 h-32 w-32 rounded-xl object-cover">
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="hapus_foto" value="1" @checked(old('hapus_foto')) class="rounded border-slate-300 text-red-600 shadow-sm focus:ring-red-500">
                {{ __('Hapus foto saat ini') }}
            </label>
        @endif
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-green-50 file:px-4 file:py-2 file:font-semibold file:text-green-700 hover:file:bg-green-100">
        <p class="mt-1 text-sm text-slate-500">{{ __('Format JPG, PNG, atau WebP. Maksimal 5 MB.') }}</p>
        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
    </div>
</div>
