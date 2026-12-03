<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Periksa Pengajuan Mandor') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    @php
                        $fotoUrl = $pengajuan->foto ? \Illuminate\Support\Facades\Storage::disk('public')->url($pengajuan->foto) : null;
                        $cvUrl = $pengajuan->cv ? \Illuminate\Support\Facades\Storage::disk('public')->url($pengajuan->cv) : null;
                    @endphp

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Nama Calon Mandor') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pengajuan->user?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Email') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pengajuan->user?->email ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('No. HP / WhatsApp') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pengajuan->no_hp ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Pertanian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pengajuan->pertanian?->nama_pertanian ?? '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Alamat Domisili') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $pengajuan->alamat ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Riwayat Pendidikan') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $pengajuan->riwayat_pendidikan ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Pengalaman Kerja') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $pengajuan->pengalaman_kerja ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Pas Foto') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @if ($fotoUrl)
                                    <a href="{{ $fotoUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $fotoUrl }}" alt="{{ __('Pas foto').' '.($pengajuan->user?->name ?? '') }}" class="h-24 w-24 rounded-xl object-cover ring-1 ring-slate-200">
                                    </a>
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('CV') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @if ($cvUrl)
                                    <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-semibold text-green-700 hover:text-green-800">
                                        <i class="fa-solid fa-file-lines"></i> {{ __('Lihat CV') }}
                                    </a>
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Tanggal Pengajuan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $pengajuan->tanggal_pengajuan?->format('d/m/Y') }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('pemilik.pengajuan-mandor.update', $pengajuan) }}" class="flex flex-col gap-6">
                        @csrf
                        @method('PUT')

                        <div class="w-full sm:max-w-sm">
                            <x-input-label for="status" :value="__('Keputusan')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-green-600 focus:ring-green-600" required>
                                <option value="" disabled @selected(! old('status'))>{{ __('Pilih keputusan') }}</option>
                                <option value="disetujui" @selected(old('status') === 'disetujui')>{{ __('Setujui') }}</option>
                                <option value="ditolak" @selected(old('status') === 'ditolak')>{{ __('Tolak') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button>{{ __('Simpan Keputusan') }}</x-primary-button>
                            <a href="{{ route('pemilik.pengajuan-mandor.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Kembali') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
