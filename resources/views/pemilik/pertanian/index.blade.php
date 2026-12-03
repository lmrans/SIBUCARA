<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pertanian') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Total Pertanian') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['total_pertanian'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Lahan Aktif') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['lahan_aktif'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Total Luas Lahan') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ number_format($ringkasan['total_luas_hektar'], 2, ',', '.') }} ha</p>
                    <p class="mt-1 text-xs text-gray-500">{{ number_format($ringkasan['total_luas_meter_persegi'], 0, ',', '.') }} m²</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Total Pekerja') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ $ringkasan['total_pekerja'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap justify-end gap-3">
                        <a href="{{ route('pemilik.pertanian.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Tambah Pertanian') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Nama Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Lokasi') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Luas Lahan') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pekerja') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($pertanians as $pertanian)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <a href="{{ route('pemilik.pertanian.show', $pertanian) }}" class="text-green-700 hover:text-green-900">{{ $pertanian->nama_pertanian }}</a>
                                        </td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $pertanian->lokasi }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $pertanian->luasLahanTerformat() }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $pertanian->pekerja_count }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('pemilik.pertanian.show', $pertanian) }}" class="text-green-700 hover:text-green-900">{{ __('Detail') }}</a>
                                                <a href="{{ route('pemilik.pertanian.edit', $pertanian) }}" class="text-green-700 hover:text-green-900">{{ __('Edit') }}</a>
                                                <form method="POST" action="{{ route('pemilik.pertanian.destroy', $pertanian) }}" onsubmit="return confirm('{{ __('Yakin ingin menghapus pertanian ini?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Hapus') }}</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">
                                            {{ __('Belum ada data pertanian.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $pertanians->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
