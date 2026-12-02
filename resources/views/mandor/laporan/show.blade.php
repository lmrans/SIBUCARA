<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Laporan Pekerjaan') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Pekerja') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->pekerja?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tugas') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tugas?->judul_tugas ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanggal Laporan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tanggal_laporan?->format('d M Y') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Status Validasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $statuses[$laporan->status_validasi] ?? $laporan->status_validasi }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Deskripsi Pekerjaan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $laporan->deskripsi ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Catatan Validasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $laporan->catatan_validasi ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Divalidasi Oleh') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->divalidasiOleh?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanggal Validasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $laporan->tanggal_validasi?->format('d M Y') ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-4">
                    <h3 class="text-lg font-medium">{{ __('Bukti Pekerjaan') }}</h3>
                    <div class="flex flex-col gap-3">
                        @forelse ($laporan->buktiPekerjaans as $bukti)
                            <div class="rounded-md border border-gray-200 p-3 text-sm text-gray-700">
                                <p class="font-medium">{{ $bukti->nama_file }}</p>
                                <p class="text-gray-500">{{ $bukti->tipe_file }} — {{ $bukti->path_file }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">{{ __('Tidak ada bukti pekerjaan.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($laporan->status_validasi === 'menunggu')
                        <form method="POST" action="{{ route('mandor.laporan.update', $laporan) }}" class="flex flex-col gap-6">
                            @csrf
                            @method('PUT')

                            <div>
                                <x-input-label for="status_validasi" :value="__('Hasil Validasi')" />
                                <select id="status_validasi" name="status_validasi" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    @foreach ($opsiValidasi as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status_validasi') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status_validasi')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="catatan_validasi" :value="__('Catatan Validasi')" />
                                <textarea id="catatan_validasi" name="catatan_validasi" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('catatan_validasi', $laporan->catatan_validasi) }}</textarea>
                                <x-input-error :messages="$errors->get('catatan_validasi')" class="mt-2" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Simpan Validasi') }}</x-primary-button>
                                <a href="{{ route('mandor.laporan.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    {{ __('Kembali') }}
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="flex flex-col gap-4">
                            <p class="text-sm text-gray-600">{{ __('Laporan ini sudah divalidasi.') }}</p>
                            <a href="{{ route('mandor.laporan.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Kembali') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
