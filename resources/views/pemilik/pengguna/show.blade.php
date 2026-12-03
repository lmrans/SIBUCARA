<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pengguna') }}
        </h2>
    </x-slot>

    @php($keanggotaan = $user->keanggotaan->first())

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Nama') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Username') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->username ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Email') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Nomor WhatsApp') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->phone ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Peran') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ \App\Models\User::ROLES[$user->role] ?? $user->role }}
                            </dd>
                        </div>
                        @if ($keanggotaan)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ __('Pertanian') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $keanggotaan->pertanian?->nama_pertanian ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ __('Status Keanggotaan') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ \App\Models\Membership::STATUSES[$keanggotaan->status] ?? $keanggotaan->status }}
                                </dd>
                            </div>
                        @endif
                    </dl>

                    <div class="flex flex-wrap items-center gap-3">
                        @if ($keanggotaan)
                            <form method="POST" action="{{ route('pemilik.keanggotaan.destroy', $keanggotaan) }}" onsubmit="return confirm('{{ __('Yakin ingin memutus kontrak pengguna ini? Akun pengguna tetap aktif dan dapat mendaftar ke pertanian lain.') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    {{ __('Putus Kontrak') }}
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('pemilik.pengguna.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
