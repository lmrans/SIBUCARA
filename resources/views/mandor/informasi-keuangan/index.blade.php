<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Informasi Keuangan') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <p class="text-sm text-gray-600">{{ __('Data keuangan berikut hanya dapat dilihat oleh Mandor.') }}</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ __('Pemasukan') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ number_format($pemasukan, 2, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ __('Pengeluaran') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ number_format($pengeluaran, 2, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ __('Saldo') }}</p>
                            <p class="mt-1 text-lg sm:text-xl font-semibold text-gray-900 break-words">{{ number_format($pemasukan - $pengeluaran, 2, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Pertanian') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Keterangan') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jenis') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jumlah') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($transaksis as $transaksi)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaksi->tanggal_transaksi?->format('d M Y') ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $transaksi->pertanian?->nama_pertanian ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-900">{{ $transaksi->kategori }} - {{ $transaksi->keterangan }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\TransaksiKeuangan::JENIS[$transaksi->jenis] ?? $transaksi->jenis }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format((float) $transaksi->jumlah, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada transaksi keuangan.') }}</td>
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
