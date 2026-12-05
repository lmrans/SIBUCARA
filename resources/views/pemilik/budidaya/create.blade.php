<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Kegiatan Budidaya') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-100 bg-green-50/70 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                            <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">{{ __('Pilih tanaman dengan teliti') }}</h3>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ __('Jika ada nama tanaman yang sama, cocokkan jenis, pertanian, dan kode lahannya sebelum membuat kegiatan.') }}
                            </p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('pemilik.budidaya.store') }}" class="flex flex-col gap-6">
                        @csrf

                        @php($prasyaratKosong = $tanamen->isEmpty())
                        @if ($prasyaratKosong)
                            <x-prasyarat-form :href="route('pemilik.tanaman.create')" :label="__('Tambah tanaman')">
                                {{ __('Tambahkan tanaman sebelum membuat kegiatan budidaya.') }}
                            </x-prasyarat-form>
                        @endif

                        @include('pemilik.budidaya._form', ['kegiatan' => null])

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button :disabled="$prasyaratKosong">{{ __('Simpan') }}</x-primary-button>
                            <a href="{{ route('pemilik.budidaya.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
