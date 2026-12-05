@php
    $budidayaTerpilih = (string) old('budidaya_id', $tugas?->budidaya_id ?? '');
    $detailBudidaya = $budidayas->mapWithKeys(fn ($budidaya) => [
        (string) $budidaya->id => [
            'id' => $budidaya->id,
            'nama' => $budidaya->nama_kegiatan,
            'status' => \App\Models\KegiatanBudidaya::STATUSES[$budidaya->status] ?? $budidaya->status,
            'tanggal' => $budidaya->tanggal?->format('d/m/Y') ?? __('Belum dicatat'),
            'deskripsi' => $budidaya->deskripsi ?: __('Belum ada deskripsi kegiatan.'),
            'tanaman' => $budidaya->tanaman?->nama_tanaman ?? __('Tanaman belum ditentukan'),
            'jenis' => $budidaya->tanaman?->jenis ?? __('Jenis tanaman belum dicatat'),
            'jumlah' => $budidaya->tanaman?->jumlah ?? __('Belum dicatat'),
            'tanggal_tanam' => $budidaya->tanaman?->tanggal_tanam?->format('d/m/Y') ?? __('Belum dicatat'),
            'status_tanaman' => $budidaya->tanaman
                ? (\App\Models\Tanaman::STATUSES[$budidaya->tanaman->status] ?? $budidaya->tanaman->status)
                : __('Belum dicatat'),
            'tahap' => $budidaya->tanaman?->tahap_pertumbuhan
                ? __(\App\Models\Tanaman::GROWTH_STAGES[$budidaya->tanaman->tahap_pertumbuhan] ?? $budidaya->tanaman->tahap_pertumbuhan)
                : __('Belum dicatat'),
            'kondisi' => $budidaya->tanaman?->kondisi_tanaman ?: __('Belum ada catatan kondisi.'),
            'lahan' => $budidaya->tanaman?->lahan?->kode_lahan ?? __('Tanpa kode lahan'),
        ],
    ])->all();
@endphp

<input type="hidden" name="pertanian_id" value="{{ $selectedPertanian->id }}">

<div class="flex flex-col gap-6" x-data="{ budidayaId: @js($budidayaTerpilih), detailBudidaya: @js($detailBudidaya) }">
    <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-green-700 ring-1 ring-slate-200">
                <i class="fa-solid fa-tractor" aria-hidden="true"></i>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Pertanian terpilih') }}</p>
                <h3 class="mt-1 break-words font-semibold text-slate-900">#{{ $selectedPertanian->id }} - {{ $selectedPertanian->nama_pertanian }}</h3>
                <p class="mt-0.5 text-sm text-slate-600">{{ $selectedPertanian->lokasi }}</p>
            </div>
        </div>

        <div>
            <x-input-label for="budidaya_id" :value="__('Kegiatan yang menjadi dasar tugas')" />
            <p class="mt-1 text-sm text-slate-600">
                {{ __('Bandingkan jenis tanaman, kode lahan, dan tanggal kegiatan jika ada beberapa pilihan yang mirip.') }}
            </p>
            <select id="budidaya_id" name="budidaya_id" x-model="budidayaId" class="mt-2 block w-full rounded-xl border-slate-200 bg-white shadow-sm focus:border-green-600 focus:ring-green-600" required autofocus>
                <option value="">{{ __('Pilih kegiatan yang sesuai') }}</option>
                @foreach ($budidayas as $budidaya)
                    <option value="{{ $budidaya->id }}" @selected($budidayaTerpilih == $budidaya->id)>
                        #{{ $budidaya->id }} - {{ $budidaya->nama_kegiatan }}
                        — {{ $budidaya->tanaman?->nama_tanaman ?? __('Tanaman belum ditentukan') }}
                        ({{ $budidaya->tanaman?->jenis ?? __('Jenis belum dicatat') }})
                        — {{ __('Lahan') }} {{ $budidaya->tanaman?->lahan?->kode_lahan ?? __('Tanpa kode') }}
                        — {{ $budidaya->tanggal?->format('d/m/Y') ?? __('Tanggal belum dicatat') }}
                        — {{ \App\Models\KegiatanBudidaya::STATUSES[$budidaya->status] ?? $budidaya->status }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('budidaya_id')" class="mt-2" />
            @if ($budidayas->isEmpty())
                <p class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
                    {{ __('Belum ada kegiatan budidaya pada pertanian ini. Minta pemilik menambahkan kegiatan terlebih dahulu.') }}
                </p>
            @endif
        </div>

        <section
            x-cloak
            x-show="budidayaId && detailBudidaya[budidayaId]"
            x-transition.opacity.duration.150ms
            aria-live="polite"
            class="overflow-hidden rounded-2xl border border-green-100 bg-gradient-to-br from-green-50 via-white to-lime-50"
        >
            <div class="flex flex-col gap-4 p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                            <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-green-700">
                                {{ __('Kegiatan terpilih') }} · #<span x-text="detailBudidaya[budidayaId].id"></span>
                            </p>
                            <h4 class="mt-1 break-words font-bold text-slate-900" x-text="detailBudidaya[budidayaId].nama"></h4>
                        </div>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-green-800 ring-1 ring-green-100" x-text="detailBudidaya[budidayaId].status"></span>
                </div>

                <div class="rounded-xl bg-white/80 p-3">
                    <p class="text-xs text-slate-500">{{ __('Objek pekerjaan') }}</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        <span x-text="detailBudidaya[budidayaId].tanaman"></span>
                        <span class="text-slate-500">·</span>
                        <span x-text="detailBudidaya[budidayaId].jenis"></span>
                    </p>
                </div>

                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Kode lahan') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailBudidaya[budidayaId].lahan"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Tanggal kegiatan') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailBudidaya[budidayaId].tanggal"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Jumlah tanaman') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailBudidaya[budidayaId].jumlah"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Tanggal tanam') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailBudidaya[budidayaId].tanggal_tanam"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Status / tahap tanaman') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            <span x-text="detailBudidaya[budidayaId].status_tanaman"></span>
                            <span class="text-slate-400">/</span>
                            <span x-text="detailBudidaya[budidayaId].tahap"></span>
                        </dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3 sm:col-span-2 lg:col-span-3">
                        <dt class="text-xs text-slate-500">{{ __('Deskripsi kegiatan') }}</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-700" x-text="detailBudidaya[budidayaId].deskripsi"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3 sm:col-span-2 lg:col-span-3">
                        <dt class="text-xs text-slate-500">{{ __('Kondisi tanaman') }}</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-700" x-text="detailBudidaya[budidayaId].kondisi"></dd>
                    </div>
                </dl>
            </div>
        </section>

        <p x-cloak x-show="!budidayaId" class="rounded-xl border border-dashed border-slate-200 bg-white px-4 py-3 text-sm text-slate-500">
            {{ __('Pilih kegiatan untuk melihat rincian tanaman dan memastikan objek tugas sudah benar.') }}
        </p>
    </section>
    </div>

    <div>
        <x-input-label for="ditugaskan_ke" :value="__('Pekerja yang bertanggung jawab')" />
        <select id="ditugaskan_ke" name="ditugaskan_ke" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
            <option value="">{{ __('Pilih Pekerja') }}</option>
            @foreach ($pekerjas as $pekerja)
                <option value="{{ $pekerja->id }}" @selected(old('ditugaskan_ke', $tugas?->ditugaskan_ke) == $pekerja->id)>
                    {{ $pekerja->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('ditugaskan_ke')" class="mt-2" />
    </div>

<div>
    <x-input-label for="judul_tugas" :value="__('Tindakan yang harus dilakukan')" />
    <x-text-input id="judul_tugas" name="judul_tugas" type="text" class="mt-1 block w-full" :value="old('judul_tugas', $tugas?->judul_tugas)" :placeholder="__('Contoh: Pemupukan cabai rawit di petak A-01')" required />
    <p class="mt-1 text-sm text-slate-500">{{ __('Tuliskan pekerjaan yang spesifik; kegiatan budidaya yang dipilih menjadi konteksnya.') }}</p>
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
            <p class="mt-1 text-sm text-slate-600">{{ __('Tanggal menunjukkan hari pelaksanaan. Ketepatan waktu dinilai hingga jam selesai jadwal terakhir, atau hingga akhir hari jika jam selesai kosong.') }}</p>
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
