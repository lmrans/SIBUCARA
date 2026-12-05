<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajukan Bergabung ke Pertanian') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <form method="POST" action="{{ route('mandor.pengajuan.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
                        @csrf

                        <div>
                            <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                            <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required autofocus>
                                <option value="">{{ __('Pilih Pertanian') }}</option>
                                @foreach ($pertanians as $pertanian)
                                    <option value="{{ $pertanian->id }}" @selected(old('pertanian_id', request('pertanian_id')) == $pertanian->id) @disabled(!$pertanian->menerima_mandor)>
                                        {{ $pertanian->nama_pertanian }}{{ $pertanian->lokasi ? ' - '.$pertanian->lokasi : '' }}{{ $pertanian->menerima_mandor ? '' : ' ('.__('Lowongan Ditutup').')' }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('pertanian_id')" class="mt-2" />
                            @unless ($lowonganTerbuka)
                                <p class="mt-2 text-sm text-amber-700">{{ __('Belum ada pertanian yang membuka lowongan Mandor. Anda dapat melihat daftar ini, tetapi belum dapat mengirim pengajuan.') }}</p>
                            @endunless
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="no_hp" :value="__('No. HP / WhatsApp')" />
                                <x-text-input id="no_hp" name="no_hp" type="tel" inputmode="tel" class="mt-1 block w-full" :value="old('no_hp', auth()->user()?->phone)" required placeholder="Contoh: 081234567890" />
                                <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="foto" :value="__('Pas Foto')" />
                                <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-green-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-green-700 hover:file:bg-green-100">
                                <p class="mt-1 text-xs text-gray-500">{{ __('Format JPG/PNG, maksimal 2 MB.') }}</p>
                                <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="riwayat_pendidikan" :value="__('Riwayat Pendidikan')" />
                            <textarea id="riwayat_pendidikan" name="riwayat_pendidikan" rows="4" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required placeholder="Contoh: SD Negeri 1 Mamuju (2000-2006), SMP Negeri 2 Mamuju (2006-2009), SMA Negeri 1 Mamuju (2009-2012)">{{ old('riwayat_pendidikan') }}</textarea>
                            <x-input-error :messages="$errors->get('riwayat_pendidikan')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="pengalaman_kerja" :value="__('Pengalaman Kerja')" />
                            <textarea id="pengalaman_kerja" name="pengalaman_kerja" rows="4" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" placeholder="Contoh: Mengelola kebun kakao selama 3 tahun di Mamuju.">{{ old('pengalaman_kerja') }}</textarea>
                            <x-input-error :messages="$errors->get('pengalaman_kerja')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="alamat" :value="__('Alamat Domisili')" />
                                <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required placeholder="Contoh: Jl. Poros Mamuju No. 10, Kecamatan Simboro">{{ old('alamat') }}</textarea>
                                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="cv" :value="__('CV')" />
                                <input id="cv" name="cv" type="file" accept=".pdf,.doc,.docx" class="mt-1 block w-full text-sm text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-green-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-green-700 hover:file:bg-green-100">
                                <p class="mt-1 text-xs text-gray-500">{{ __('Format PDF/DOC/DOCX, maksimal 4 MB.') }}</p>
                                <x-input-error :messages="$errors->get('cv')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button :disabled="!$lowonganTerbuka">{{ __('Kirim Pengajuan') }}</x-primary-button>
                            <a href="{{ route('mandor.pengajuan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
