<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Buat Tugas Baru') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="flex items-start gap-3 rounded-2xl border border-green-100 bg-green-50/70 p-4 sm:p-5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                    <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="font-semibold text-slate-900">{{ __('Rencanakan tugas dengan jelas') }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                        {{ __('Pilih kegiatan berdasarkan jenis tanaman, petak, dan tanggalnya. Setelah itu tentukan pekerja, tindakan yang perlu dilakukan, prioritas, dan jadwal.') }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <form method="GET" action="{{ route('mandor.tugas.create') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
                        <div class="w-full sm:max-w-md">
                            <x-input-label for="pertanian_id" :value="__('Pilih pertanian')" />
                            <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Pilih pertanian') }}</option>
                                @foreach ($pertanians as $pertanian)
                                    <option value="{{ $pertanian->id }}" @selected($selectedPertanian?->id === $pertanian->id)>
                                        #{{ $pertanian->id }} - {{ $pertanian->nama_pertanian }} ({{ $pertanian->lokasi }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <x-primary-button :disabled="$pertanians->isEmpty()">{{ __('Tampilkan Form Tugas') }}</x-primary-button>
                    </form>
                </div>
            </div>

            @if ($selectedPertanian)
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                    <div class="p-4 sm:p-6 text-gray-900">
                        <form method="POST" action="{{ route('mandor.tugas.store', ['pertanian_id' => $selectedPertanian->id]) }}" class="flex flex-col gap-6">
                            @csrf
                            @if ($budidayas->isEmpty())
                                <x-prasyarat-form :href="route('mandor.budidaya.index', ['pertanian_id' => $selectedPertanian->id])" :label="__('Lihat budidaya')">
                                    {{ __('Minta Pemilik mencatat kegiatan budidaya untuk pertanian ini.') }}
                                </x-prasyarat-form>
                            @endif
                            @if ($pekerjas->isEmpty())
                                <x-prasyarat-form :href="route('mandor.verifikasi-pekerja.index')" :label="__('Lihat verifikasi pekerja')">
                                    {{ __('Setujui keanggotaan pekerja sebelum menugaskan pekerjaan di pertanian ini.') }}
                                </x-prasyarat-form>
                            @endif
                            @include('mandor.tugas._form', ['tugas' => null])

                            <div class="flex flex-wrap items-center gap-3">
                                <x-primary-button :disabled="$budidayas->isEmpty() || $pekerjas->isEmpty()">{{ __('Simpan Tugas') }}</x-primary-button>
                                <a href="{{ route('mandor.tugas.index', ['pertanian_id' => $selectedPertanian->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                    {{ __('Batal') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            @elseif ($pertanians->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                    <p class="text-sm text-slate-700">{{ __('Belum ada pertanian dengan keanggotaan aktif.') }}</p>
                </div>
            @else
                <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                    <p class="text-sm text-slate-700">{{ __('Pilih satu pertanian untuk menampilkan kegiatan dan pekerja yang tersedia.') }}</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
