<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pemasukan dan Pengeluaran') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Pemasukan') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ number_format($ringkasan['pemasukan'], 2, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Pengeluaran') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ number_format($ringkasan['pengeluaran'], 2, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100 p-4 sm:p-6 min-w-0">
                    <p class="text-sm font-medium text-gray-500">{{ __('Saldo') }}</p>
                    <p class="mt-2 text-xl sm:text-2xl font-semibold text-gray-900 break-words">{{ number_format($ringkasan['saldo'], 2, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap justify-end gap-3">
                        <a href="{{ route('pemilik.keuangan.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Tambah Transaksi') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Keterangan') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Kategori') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jenis') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jumlah') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($transaksis as $transaksi)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaksi->tanggal_transaksi?->format('d/m/Y') }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-900">{{ Illuminate\Support\Str::limit((string) $transaksi->keterangan, 60) }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaksi->kategori }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\TransaksiKeuangan::JENIS[$transaksi->jenis] ?? $transaksi->jenis }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format((float) $transaksi->jumlah, 2, ',', '.') }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('pemilik.keuangan.show', $transaksi) }}" class="text-green-700 hover:text-green-900">{{ __('Detail') }}</a>
                                                @if ($transaksi->penjualan_id)
                                                    <a href="{{ route('pemilik.penjualan.show', $transaksi->penjualan_id) }}" class="text-green-700 hover:underline">{{ __('Lihat penjualan') }}</a>
                                                @else
                                                    <a href="{{ route('pemilik.keuangan.edit', $transaksi) }}" class="text-green-700 hover:text-green-900">{{ __('Edit') }}</a>
                                                    <form method="POST" action="{{ route('pemilik.keuangan.destroy', $transaksi) }}" onsubmit="return confirm('{{ __('Yakin ingin menghapus transaksi ini?') }}');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Hapus') }}</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">
                                            {{ __('Belum ada transaksi keuangan.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $transaksis->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
