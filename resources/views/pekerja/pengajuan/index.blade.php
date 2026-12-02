<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Pengajuan Bergabung ke Pertanian') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap justify-end gap-3">
                        <a href="{{ route('pekerja.pengajuan.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Ajukan Bergabung') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Lokasi') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanggal Pengajuan') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($pengajuans as $pengajuan)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium text-gray-900">{{ $pengajuan->pertanian?->nama_pertanian ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $pengajuan->pertanian?->lokasi ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $pengajuan->tanggal_pengajuan?->format('d M Y') ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $statuses[$pengajuan->status] ?? $pengajuan->status }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada pengajuan.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $pengajuans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
