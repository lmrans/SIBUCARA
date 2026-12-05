<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Pengaturan Lowongan Pekerja') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <p class="text-sm text-slate-600">
                {{ __('Atur penerimaan, kuota pekerja aktif, dan rentang usia untuk setiap pertanian yang Anda kelola.') }}
            </p>

            @forelse ($pertanians as $pertanian)
                @php
                    $settingsPrefix = 'settings.'.$pertanian->id;
                @endphp

                <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
                    <div class="flex flex-col gap-5 p-4 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $pertanian->nama_pertanian }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $pertanian->lokasi }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pertanian->menerima_pekerja ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $pertanian->menerima_pekerja ? __('Menerima lamaran') : __('Lowongan ditutup') }}
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-3 text-sm">
                            <span class="rounded-xl bg-slate-50 px-3 py-2 text-slate-700">
                                {{ $pertanian->pekerja_aktif_count }} {{ __('pekerja aktif') }}
                            </span>
                            @if ($pertanian->kuota_pekerja === null)
                                <span class="rounded-xl bg-blue-50 px-3 py-2 text-blue-700">{{ __('Kuota tanpa batas') }}</span>
                            @else
                                <span class="rounded-xl bg-blue-50 px-3 py-2 text-blue-700">
                                    {{ __('Kuota total') }}: {{ $pertanian->kuota_pekerja }}
                                </span>
                                <span class="rounded-xl bg-green-50 px-3 py-2 text-green-700">
                                    {{ __('Sisa lowongan') }}: {{ max($pertanian->kuota_pekerja - $pertanian->pekerja_aktif_count, 0) }}
                                </span>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('mandor.lowongan-pekerja.update', $pertanian) }}" class="flex flex-col gap-5 border-t border-slate-100 pt-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <input type="hidden" name="settings[{{ $pertanian->id }}][menerima_pekerja]" value="0">
                                <label for="menerima_pekerja_{{ $pertanian->id }}" class="flex cursor-pointer items-start gap-3">
                                    <input id="menerima_pekerja_{{ $pertanian->id }}" type="checkbox"
                                           name="settings[{{ $pertanian->id }}][menerima_pekerja]" value="1"
                                           @checked(old($settingsPrefix.'.menerima_pekerja', $pertanian->menerima_pekerja))
                                           class="mt-1 rounded border-slate-300 text-green-700 shadow-sm focus:ring-green-600">
                                    <span>
                                        <span class="block text-sm font-medium text-slate-800">{{ __('Sedang menerima lamaran pekerja') }}</span>
                                        <span class="mt-1 block text-xs text-slate-500">{{ __('Jika dimatikan, pertanian tidak muncul sebagai pilihan untuk pengajuan baru.') }}</span>
                                    </span>
                                </label>
                                @error($settingsPrefix.'.menerima_pekerja')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div>
                                    <x-input-label for="kuota_pekerja_{{ $pertanian->id }}" :value="__('Kuota total pekerja disetujui')" />
                                    <x-text-input id="kuota_pekerja_{{ $pertanian->id }}" type="number" min="0" max="100000"
                                                  name="settings[{{ $pertanian->id }}][kuota_pekerja]"
                                                  :value="old($settingsPrefix.'.kuota_pekerja', $pertanian->kuota_pekerja)"
                                                  class="mt-1 block w-full" :placeholder="__('Tanpa batas')" />
                                    <p class="mt-1 text-xs text-slate-500">{{ __('Lamaran menunggu tidak mengurangi kuota. Kosong berarti tanpa batas.') }}</p>
                                    <x-input-error :messages="$errors->get($settingsPrefix.'.kuota_pekerja')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="usia_pekerja_min_{{ $pertanian->id }}" :value="__('Usia minimal')" />
                                    <x-text-input id="usia_pekerja_min_{{ $pertanian->id }}" type="number" min="18" max="100"
                                                  name="settings[{{ $pertanian->id }}][usia_pekerja_min]"
                                                  :value="old($settingsPrefix.'.usia_pekerja_min', $pertanian->usia_pekerja_min)"
                                                  class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get($settingsPrefix.'.usia_pekerja_min')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="usia_pekerja_max_{{ $pertanian->id }}" :value="__('Usia maksimal')" />
                                    <x-text-input id="usia_pekerja_max_{{ $pertanian->id }}" type="number" min="18" max="100"
                                                  name="settings[{{ $pertanian->id }}][usia_pekerja_max]"
                                                  :value="old($settingsPrefix.'.usia_pekerja_max', $pertanian->usia_pekerja_max)"
                                                  class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get($settingsPrefix.'.usia_pekerja_max')" class="mt-2" />
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <x-primary-button>{{ __('Simpan Pengaturan') }}</x-primary-button>
                            </div>
                        </form>
                    </div>
                </section>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                    <p class="text-sm font-semibold text-slate-800">{{ __('Anda belum memiliki pertanian aktif untuk mengatur lowongan pekerja.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
