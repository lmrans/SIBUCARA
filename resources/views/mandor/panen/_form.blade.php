<div
    class="flex flex-col gap-6"
    x-data="{
        tanamanId: @js((string) old('tanaman_id', $panen?->tanaman_id ?? '')),
        detailTanaman: @js($detailTanaman)
    }"
>
    <section class="flex flex-col gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-100 text-sm font-bold text-green-800">1</span>
                <div>
                    <h3 class="font-bold text-slate-900">{{ __('Identitas Tanaman') }}</h3>
                    <p class="text-sm text-slate-500">{{ __('Pastikan panen dicatat pada tanaman, varietas, dan lahan yang benar.') }}</p>
                </div>
            </div>
        </div>

        <div>
            <x-input-label for="tanaman_id" :value="__('Tanaman yang dipanen')" />
            <select
                id="tanaman_id"
                name="tanaman_id"
                x-model="tanamanId"
                class="mt-1 block w-full rounded-xl border-slate-200 bg-white shadow-sm focus:border-green-600 focus:ring-green-600"
                required
                autofocus
            >
                <option value="">{{ __('Pilih tanaman berdasarkan detailnya') }}</option>
                @foreach ($tanamen as $tanaman)
                    <option value="{{ $tanaman->id }}" @selected(old('tanaman_id', $panen?->tanaman_id) == $tanaman->id)>
                        {{ $tanaman->nama_tanaman }} ({{ $tanaman->jenis ?: __('Jenis belum dicatat') }})
                        · {{ $tanaman->pertanian?->nama_pertanian ?? __('Pertanian tidak diketahui') }}
                        · {{ __('Lahan') }} {{ $tanaman->lahan?->kode_lahan ?? __('tanpa kode') }}
                        · #{{ $tanaman->id }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">{{ __('Nama tanaman dapat sama. Gunakan varietas, pertanian, kode lahan, dan ID untuk memastikan pilihan.') }}</p>
            <x-input-error :messages="$errors->get('tanaman_id')" class="mt-2" />

            @if ($tanamen->isEmpty())
                <div class="mt-3 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    <i class="fa-solid fa-circle-info mt-0.5" aria-hidden="true"></i>
                    <p>{{ __('Belum ada data tanaman pada pertanian yang Anda kelola. Minta pemilik menambahkan tanaman sebelum mencatat panen.') }}</p>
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
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-700">{{ __('Tanaman terpilih') }}</p>
                        <h4 class="mt-1 break-words font-bold text-slate-900" x-text="detailTanaman[tanamanId].nama"></h4>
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
                        <dt class="text-xs text-slate-500">{{ __('Jumlah tanaman awal') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailTanaman[tanamanId].jumlah"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Tanggal tanam') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800" x-text="detailTanaman[tanamanId].tanggal_tanam"></dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3">
                        <dt class="text-xs text-slate-500">{{ __('Status tanaman / tahap') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            <span x-text="detailTanaman[tanamanId].status"></span>
                            <span class="text-slate-400">/</span>
                            <span x-text="detailTanaman[tanamanId].tahap"></span>
                        </dd>
                    </div>
                    <div class="rounded-xl bg-white/80 p-3 sm:col-span-2 lg:col-span-3">
                        <dt class="text-xs text-slate-500">{{ __('Kondisi tanaman terakhir dicatat') }}</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-700" x-text="detailTanaman[tanamanId].kondisi"></dd>
                    </div>
                </dl>
            </div>
        </section>

        <p x-cloak x-show="!tanamanId" class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
            {{ __('Informasi pertanian, lahan, varietas, dan kondisi tanaman akan tampil setelah tanaman dipilih.') }}
        </p>
    </section>

    <section class="flex flex-col gap-4 border-t border-slate-100 pt-6">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-100 text-sm font-bold text-sky-800">2</span>
            <div>
                <h3 class="font-bold text-slate-900">{{ __('Rincian Hasil Panen') }}</h3>
                <p class="text-sm text-slate-500">{{ __('Catat jumlah hasil yang dipetik, bukan jumlah tanaman yang ditanam.') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="tanggal_panen" :value="__('Tanggal panen')" />
                <x-text-input
                    id="tanggal_panen"
                    name="tanggal_panen"
                    type="date"
                    class="mt-1 block w-full"
                    :value="old('tanggal_panen', $panen?->tanggal_panen?->toDateString() ?? now()->toDateString())"
                    required
                />
                <p class="mt-1 text-xs text-slate-500">{{ __('Gunakan tanggal saat hasil benar-benar dipanen.') }}</p>
                <x-input-error :messages="$errors->get('tanggal_panen')" class="mt-2" />
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <x-input-label for="jumlah" :value="__('Jumlah hasil panen')" />
                    <x-text-input id="jumlah" name="jumlah" type="number" min="0.01" step="0.01" inputmode="decimal" class="mt-1 block w-full" :value="old('jumlah', $panen?->jumlah)" required />
                    <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="satuan" :value="__('Satuan')" />
                    <x-text-input id="satuan" name="satuan" type="text" list="satuan-panen" maxlength="30" class="mt-1 block w-full" :value="old('satuan', $panen?->satuan)" placeholder="{{ __('Contoh: kg') }}" required />
                    <datalist id="satuan-panen">
                        <option value="kg"></option>
                        <option value="gram"></option>
                        <option value="ton"></option>
                        <option value="ikat"></option>
                        <option value="buah"></option>
                    </datalist>
                    <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
                </div>
                <p class="col-span-2 text-xs text-slate-500">{{ __('Contoh: 25 kg, 3 ikat, atau 40 buah. Satuan dapat diketik atau dipilih dari saran.') }}</p>
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="kualitas" :value="__('Kualitas / grade hasil')" />
                <x-text-input id="kualitas" name="kualitas" type="text" list="kualitas-panen" maxlength="30" class="mt-1 block w-full" :value="old('kualitas', $panen?->kualitas)" placeholder="{{ __('Contoh: A, Premium, atau Standar') }}" required />
                <datalist id="kualitas-panen">
                    <option value="A"></option>
                    <option value="B"></option>
                    <option value="C"></option>
                    <option value="Premium"></option>
                    <option value="Standar"></option>
                </datalist>
                <p class="mt-1 text-xs text-slate-500">{{ __('Gunakan penamaan kualitas yang konsisten agar hasil mudah dibandingkan.') }}</p>
                <x-input-error :messages="$errors->get('kualitas')" class="mt-2" />
            </div>
        </div>
    </section>
</div>
