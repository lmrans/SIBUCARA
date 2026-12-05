<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Tanaman') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <form method="GET" action="{{ route('pemilik.tanaman.index') }}" class="flex flex-col gap-3 sm:w-full sm:max-w-2xl sm:flex-row sm:items-end">
                            <div class="min-w-0 flex-1">
                                <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                                <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                    <option value="">{{ __('Semua pertanian') }}</option>
                                    @foreach ($pertanians as $pertanian)
                                        <option value="{{ $pertanian->id }}" @selected($pertanianId === $pertanian->id)>
                                            {{ $pertanian->nama_pertanian }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <x-primary-button>{{ __('Terapkan Filter') }}</x-primary-button>
                                @if ($pertanianId !== null)
                                    <a href="{{ route('pemilik.tanaman.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                                        {{ __('Atur Ulang') }}
                                    </a>
                                @endif
                            </div>
                        </form>
                        <a href="{{ route('pemilik.tanaman.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Tambah Tanaman') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Nama Tanaman') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Petak') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jumlah') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tahap') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($tanamen as $tanaman)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $tanaman->nama_tanaman }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tanaman->pertanian?->nama_pertanian ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tanaman->lahan?->kode_lahan ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $tanaman->jumlah }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\Tanaman::STATUSES[$tanaman->status] ?? $tanaman->status }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('pemilik.tanaman.show', $tanaman) }}" class="text-green-700 hover:text-green-900">{{ __('Detail') }}</a>
                                                <a href="{{ route('pemilik.tanaman.edit', $tanaman) }}" class="text-green-700 hover:text-green-900">{{ __('Edit') }}</a>
                                                <form method="POST" action="{{ route('pemilik.tanaman.destroy', $tanaman) }}" onsubmit="return confirm('{{ __('Yakin ingin menghapus tanaman ini?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Hapus') }}</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">
                                            {{ $pertanianId !== null ? __('Belum ada tanaman pada pertanian ini.') : __('Belum ada data tanaman.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $tanamen->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
