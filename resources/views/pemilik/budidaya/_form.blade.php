@php
    $tanamanTerpilih = (string) old('tanaman_id', $kegiatan?->tanaman_id ?? '');
    $detailTanaman = $tanamen->mapWithKeys(fn ($tanaman) => [
        (string) $tanaman->id => [
            'nama' => $tanaman->nama_tanaman,
            'jenis' => $tanaman->jenis,
            'pertanian' => $tanaman->pertanian?->nama_pertanian ?? __('Tidak diketahui'),
            'lahan' => $tanaman->lahan?->kode_lahan ?? __('Tanpa kode lahan'),
            'jumlah' => $tanaman->jumlah,
            'tanggal_tanam' => $tanaman->tanggal_tanam?->format('d M Y') ?? __('Belum dicatat'),
            'status' => \App\Models\Tanaman::STATUSES[$tanaman->status] ?? $tanaman->status,
            'tahap' => $tanaman->tahap_pertumbuhan
                ? __(\App\Models\Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? $tanaman->tahap_pertumbuhan)
                : __('Belum dicatat'),
            'kondisi' => $tanaman->kondisi_tanaman ?: __('Belum ada catatan kondisi.'),
        ],
    ])->all();
@endphp

<div class="flex flex-col gap-6" x-data="{ tanamanId: @js($tanamanTerpilih), detailTanaman: @js($detailTanaman) }">
    <div class="flex flex-col gap-4">
        <div>
            <x-input-label for="tanaman_id" :value="__('Pilih Tanaman untuk Kegiatan')" />
            <p class="mt-1 text-sm text-slate-500">
                {{ __('Periksa jenis, pertanian, dan kode lahan agar kegiatan tercatat pada tanaman yang tepat.') }}
            </p>
            <select id="tanaman_id" name="tanaman_id" x-model="tanamanId" class="mt-2 block w-full rounded-xl border-slate-200 bg-white shadow-sm focus:border-green-600 focus:ring-green-600" required>
                <option value="">{{ __('Pilih tanaman yang sesuai') }}</option>
                @foreach ($tanamen as $tanaman)
                    <option value="{{ $tanaman->id }}" @selected($tanamanTerpilih == $tanaman->id)>
                        {{ $tanaman->nama_tanaman }} ({{ $tanaman->jenis }}) - {{ $tanaman->pertanian?->nama_pertanian }}
                        - {{ __('Lahan') }} {{ $tanaman->lahan?->kode_lahan ?? __('Tanpa kode') }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('tanaman_id')" class="mt-2" />
            @if ($tanamen->isEmpty())
                <div class="mt-3 flex flex-col gap-2 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-amber-900">{{ __('Belum ada tanaman yang dapat dipilih. Tambahkan data tanaman terlebih dahulu.') }}</p>
                    <a href="{{ route('pemilik.tanaman.create') }}" class="shrink-0 text-sm font-semibold text-green-800 hover:underline">
                        {{ __('Tambah Tanaman') }}
                    </a>
                </div>
            @endif
        </div>

        <section
            x-cloak
            x-show="tanamanId && detailTanaman[tanamanId]"
            x-transition.opacity.duration.150ms
            aria-live="polite"
            class="overflow-hidden rounded-2xl border border-green-100 bg-gradient-to-br from-green-50 via-white to-lime-50"
        >
            <div class="flex flex-col gap-4 p-4 sm:p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-700">{{ __('Tanaman yang dipilih') }}</p>
                        <h3 class="mt-1 break-words text-base font-bold text-slate-900" x-text="detailTanaman[tanamanId].nama"></h3>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-green-800 ring-1 ring-green-100" x-text="detailTanaman[tanamanId].jenis"></span>
                </div>

                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Pertanian') }}</dt>
                        <dd class="mt-1 break-words text-sm font-semibold text-slate-800" x-text="detailTanaman[tanamanId].pertanian"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Kode lahan') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailTanaman[tanamanId].lahan"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Jumlah tanaman') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailTanaman[tanamanId].jumlah"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Tanggal tanam') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailTanaman[tanamanId].tanggal_tanam"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Status / tahap') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            <span x-text="detailTanaman[tanamanId].status"></span>
                            <span class="text-slate-400">/</span>
                            <span x-text="detailTanaman[tanamanId].tahap"></span>
                        </dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3 sm:col-span-2 lg:col-span-3">
                        <dt class="text-xs text-slate-500">{{ __('Kondisi tanaman') }}</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-700" x-text="detailTanaman[tanamanId].kondisi"></dd>
                    </div>
                </dl>
            </div>
        </section>

        <p x-cloak x-show="!tanamanId" class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
            {{ __('Informasi tanaman akan tampil di sini setelah Anda memilih tanaman.') }}
        </p>
    </div>

    <div>
        <x-input-label for="nama_kegiatan" :value="__('Nama Kegiatan')" />
        <x-text-input id="nama_kegiatan" name="nama_kegiatan" type="text" class="mt-1 block w-full" :value="old('nama_kegiatan', $kegiatan?->nama_kegiatan)" required autofocus />
        <x-input-error :messages="$errors->get('nama_kegiatan')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tanggal" :value="__('Tanggal')" />
        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', $kegiatan?->tanggal?->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="deskripsi" :value="__('Deskripsi')" />
        <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm">{{ old('deskripsi', $kegiatan?->deskripsi) }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
            @foreach (App\Models\KegiatanBudidaya::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $kegiatan?->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>
