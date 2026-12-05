<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Ajukan Bergabung ke Pertanian') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    @if ($pertanians->isEmpty())
                        <div class="flex flex-col gap-3 text-center">
                            <p class="text-sm text-slate-600">{{ __('Belum ada pertanian yang membuka lowongan pekerja sesuai kriteria saat ini.') }}</p>
                            <a href="{{ route('pekerja.pengajuan.index') }}" class="text-sm font-semibold text-green-700 hover:underline">{{ __('Kembali ke pengajuan saya') }}</a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('pekerja.pengajuan.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
                            @csrf

                            <div>
                                <x-input-label for="pertanian_id" :value="__('Pertanian yang dilamar')" />
                                <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required autofocus>
                                    <option value="">{{ __('Pilih Pertanian') }}</option>
                                    @foreach ($pertanians as $pertanian)
                                        <option value="{{ $pertanian->id }}" @selected(old('pertanian_id', $pertanianTerpilih ?? null) == $pertanian->id)>
                                            {{ $pertanian->nama_pertanian }}@if ($pertanian->lokasi) — {{ $pertanian->lokasi }}@endif
                                            ({{ $pertanian->usia_pekerja_min }}–{{ $pertanian->usia_pekerja_max }} {{ __('tahun') }},
                                            {{ $pertanian->kuota_pekerja === null ? __('tanpa batas') : max($pertanian->kuota_pekerja - $pertanian->pekerja_aktif_count, 0).' '.__('lowongan') }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('pertanian_id')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="gender" :value="__('Jenis kelamin')" />
                                    <select id="gender" name="gender" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
                                        <option value="">{{ __('Pilih jenis kelamin') }}</option>
                                        @foreach ($genders as $value => $label)
                                            <option value="{{ $value }}" @selected(old('gender') === $value)>{{ __($label) }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="usia" :value="__('Usia')" />
                                    <x-text-input id="usia" name="usia" type="number" min="18" max="100" :value="old('usia')" class="mt-1 block w-full" required />
                                    <p class="mt-1 text-xs text-slate-500">{{ __('Pastikan usia sesuai rentang pertanian yang dipilih.') }}</p>
                                    <x-input-error :messages="$errors->get('usia')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="no_hp" :value="__('No. HP / WhatsApp')" />
                                    <x-text-input id="no_hp" name="no_hp" type="tel" :value="old('no_hp')" class="mt-1 block w-full" required maxlength="20" />
                                    <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="foto" :value="__('Pas foto (opsional)')" />
                                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png" class="mt-1 block w-full rounded-xl border border-slate-200 p-2 text-sm text-slate-600 file:me-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-green-700">
                                    <p class="mt-1 text-xs text-slate-500">{{ __('JPG atau PNG, maksimal 2 MB.') }}</p>
                                    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                                </div>
                                <div class="sm:col-span-2">
                                    <x-input-label for="alamat" :value="__('Alamat')" />
                                    <textarea id="alamat" name="alamat" rows="3" required maxlength="1000" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">{{ old('alamat') }}</textarea>
                                    <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                                </div>
                                <div class="sm:col-span-2">
                                    <x-input-label for="pengalaman_kerja" :value="__('Pengalaman kerja')" />
                                    <textarea id="pengalaman_kerja" name="pengalaman_kerja" rows="3" required maxlength="2000" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600">{{ old('pengalaman_kerja') }}</textarea>
                                    <x-input-error :messages="$errors->get('pengalaman_kerja')" class="mt-2" />
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <x-primary-button>{{ __('Kirim Pengajuan') }}</x-primary-button>
                                <a href="{{ route('pekerja.pengajuan.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                    {{ __('Batal') }}
                                </a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
