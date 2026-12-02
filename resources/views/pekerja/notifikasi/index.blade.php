<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Notifikasi Saya') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <p class="text-sm text-gray-600">
                            {{ __('Belum dibaca') }}: <span class="font-semibold">{{ $belumDibaca }}</span>
                        </p>
                        @if ($belumDibaca > 0)
                            <form method="POST" action="{{ route('pekerja.notifikasi.tandai-semua-dibaca') }}">
                                @csrf
                                <x-primary-button>{{ __('Tandai Semua Dibaca') }}</x-primary-button>
                            </form>
                        @endif
                    </div>

                    <div class="flex flex-col gap-3">
                        @forelse ($notifikasis as $notifikasi)
                            <div class="rounded-xl border border-slate-200 p-4 flex flex-col gap-3 {{ $notifikasi->status_baca === 'belum_dibaca' ? 'bg-green-50' : '' }}">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <p class="min-w-0 break-words font-medium text-gray-900">{{ $notifikasi->judul }}</p>
                                    <span class="text-xs text-gray-500">{{ $notifikasi->status_baca === 'dibaca' ? __('Dibaca') : __('Belum Dibaca') }}</span>
                                </div>
                                <p class="text-sm text-gray-700 whitespace-pre-line break-words">{{ $notifikasi->pesan }}</p>
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-xs text-gray-500">{{ $notifikasi->created_at?->format('d M Y H:i') }}</p>
                                    @if ($notifikasi->status_baca === 'belum_dibaca')
                                        <form method="POST" action="{{ route('pekerja.notifikasi.update', $notifikasi) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-sm text-green-700 hover:text-green-900">{{ __('Tandai dibaca') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">{{ __('Belum ada notifikasi.') }}</p>
                        @endforelse
                    </div>

                    {{ $notifikasis->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
