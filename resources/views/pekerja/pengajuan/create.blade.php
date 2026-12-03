<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Ajukan Bergabung ke Pertanian') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <form method="POST" action="{{ route('pekerja.pengajuan.store') }}" class="flex flex-col gap-6">
                        @csrf

                        <div>
                            <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                            <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full border-slate-200 focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm" required autofocus>
                                <option value="">{{ __('Pilih Pertanian') }}</option>
                                @foreach ($pertanians as $pertanian)
                                    <option value="{{ $pertanian->id }}" {{ old('pertanian_id', $pertanianTerpilih ?? null) == $pertanian->id ? 'selected' : '' }}>
                                        {{ $pertanian->nama_pertanian }}@if ($pertanian->lokasi) — {{ $pertanian->lokasi }}@endif
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('pertanian_id')" class="mt-2" />
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button>{{ __('Kirim Pengajuan') }}</x-primary-button>
                            <a href="{{ route('pekerja.pengajuan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
