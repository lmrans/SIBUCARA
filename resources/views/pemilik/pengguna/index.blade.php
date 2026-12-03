<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pengguna') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900">
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Nama') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Username') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Email') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Peran') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($penggunas as $pengguna)
                                    @php($keanggotaan = $pengguna->keanggotaan->first())
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <a href="{{ route('pemilik.pengguna.show', $pengguna) }}" class="text-green-700 hover:text-green-900">{{ $pengguna->name }}</a>
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $pengguna->username ?: '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $pengguna->email }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ \App\Models\User::ROLES[$pengguna->role] ?? $pengguna->role }}
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $keanggotaan?->pertanian?->nama_pertanian ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('pemilik.pengguna.show', $pengguna) }}" class="text-green-700 hover:text-green-900">{{ __('Detail') }}</a>
                                                @if ($keanggotaan)
                                                    <form method="POST" action="{{ route('pemilik.keanggotaan.destroy', $keanggotaan) }}" onsubmit="return confirm('{{ __('Yakin ingin memutus kontrak pengguna ini? Akun pengguna tetap aktif dan dapat mendaftar ke pertanian lain.') }}');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Putus Kontrak') }}</button>
                                                    </form>
                                                @elseif ($pengguna->id === auth()->id())
                                                    <span class="text-xs text-gray-400">{{ __('Akun sendiri') }}</span>
                                                @else
                                                    <span class="text-xs text-gray-400">{{ __('Tidak ada kontrak aktif') }}</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">
                                            {{ __('Belum ada pengguna yang dikelola.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $penggunas->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
