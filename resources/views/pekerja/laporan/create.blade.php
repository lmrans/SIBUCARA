<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Kirim Laporan Hasil Pekerjaan') }}</h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900">
                    <form method="POST" action="{{ route('pekerja.laporan.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
                        @csrf

                        <div>
                            <x-input-label for="tugas_id" :value="__('Tugas')" />
                            <select id="tugas_id" name="tugas_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required autofocus>
                                <option value="">{{ __('Pilih Tugas') }}</option>
                                @foreach ($tugasOptions as $tugas)
                                    <option value="{{ $tugas->id }}" {{ old('tugas_id', request('tugas_id')) == $tugas->id ? 'selected' : '' }}>
                                        {{ $tugas->judul_tugas }}@if ($tugas->budidaya?->tanaman) — {{ $tugas->budidaya?->tanaman?->nama_tanaman ?? '-' }}@endif
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tugas_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="tanggal_laporan" :value="__('Tanggal Laporan')" />
                            <x-text-input id="tanggal_laporan" name="tanggal_laporan" type="date" class="mt-1 block w-full" :value="old('tanggal_laporan', now()->toDateString())" required />
                            <x-input-error :messages="$errors->get('tanggal_laporan')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="deskripsi" :value="__('Deskripsi Hasil Pekerjaan')" />
                            <textarea id="deskripsi" name="deskripsi" rows="5" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('deskripsi') }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="bukti" :value="__('Bukti Pekerjaan (Opsional)')" />
                            <input id="bukti" name="bukti[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf"
                                class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            <p class="mt-2 text-sm text-gray-500">{{ __('Format yang diterima: JPG, PNG, PDF. Maksimal 2 MB per file.') }}</p>
                            <x-input-error :messages="$errors->get('bukti')" class="mt-2" />
                            <x-input-error :messages="$errors->get('bukti.*')" class="mt-2" />
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button>{{ __('Kirim Laporan') }}</x-primary-button>
                            <a href="{{ route('pekerja.laporan.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
