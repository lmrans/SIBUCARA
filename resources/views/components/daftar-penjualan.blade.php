@props(['penjualans', 'filters', 'role'])

<form method="GET" action="{{ route($role.'.penjualan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
    <div class="flex-1">
        <x-input-label for="search" :value="__('Pembeli atau tanaman')" />
        <x-text-input id="search" name="search" type="search" maxlength="100" class="mt-1 block w-full" :value="$filters['search'] ?? ''" />
    </div>
    <div>
        <x-input-label for="bulan" :value="__('Bulan penjualan')" />
        <x-text-input id="bulan" name="bulan" type="month" class="mt-1 block w-full" :value="$filters['bulan'] ?? ''" />
    </div>
    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('Terapkan') }}</x-primary-button>
        @if (filled($filters['search'] ?? null) || filled($filters['bulan'] ?? null))
            <a href="{{ route($role.'.penjualan.index') }}" class="text-sm font-semibold text-green-700 hover:underline">{{ __('Reset filter') }}</a>
        @endif
    </div>
</form>

@php
    $columns = [
        __('Pembeli'),
        __('Produk'),
        __('Tanggal'),
        __('Jumlah'),
        __('Harga Satuan'),
        __('Total Harga'),
    ];
@endphp

<div class="lg:rounded-xl lg:border lg:border-slate-200">
    <div aria-hidden="true" class="hidden gap-3 rounded-t-xl bg-slate-50 p-4 text-sm font-semibold text-slate-800 lg:grid lg:grid-cols-[1.3fr_1.3fr_repeat(4,minmax(0,1fr))_auto]">
        @foreach ($columns as $column)
            <span>{{ $column }}</span>
        @endforeach
        <span class="w-20">{{ __('Aksi') }}</span>
    </div>

    <ul class="grid gap-3 md:grid-cols-2 lg:grid-cols-1 lg:gap-0 lg:divide-y lg:divide-slate-100">
        @forelse ($penjualans as $penjualan)
            @php
                $values = [
                    $penjualan->pembeli,
                    $penjualan->panen?->tanaman?->nama_tanaman ?? '—',
                    $penjualan->tanggal_penjualan?->format('d/m/Y') ?? '—',
                    number_format((float) $penjualan->jumlah, 2, ',', '.').' '.$penjualan->panen?->satuan,
                    'Rp'.number_format((float) $penjualan->harga_satuan, 2, ',', '.'),
                    'Rp'.number_format((float) $penjualan->total_harga, 2, ',', '.'),
                ];
            @endphp
            <li class="grid gap-3 rounded-xl border border-slate-200 p-4 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-start lg:rounded-none lg:border-0">
                <dl class="grid min-w-0 grid-cols-2 gap-3 text-sm text-slate-700 lg:grid-cols-[1.3fr_1.3fr_repeat(4,minmax(0,1fr))]">
                    @foreach ($columns as $index => $column)
                        <div class="min-w-0">
                            <dt class="text-xs text-slate-500 lg:sr-only">{{ $column }}</dt>
                            <dd @class(['break-words', 'font-semibold text-slate-900' => $loop->first || $loop->last])>{{ $values[$index] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <div class="flex flex-wrap items-start gap-3 lg:w-20 lg:flex-col lg:gap-1">
                    <a href="{{ route($role.'.penjualan.show', $penjualan) }}" class="text-sm font-semibold text-green-700 hover:underline">{{ __('Detail') }}</a>
                    @if ($role === 'pemilik')
                        <details class="text-sm">
                            <summary class="cursor-pointer font-medium text-slate-600">{{ __('Lainnya') }}</summary>
                            <div class="mt-2 flex flex-wrap gap-3 lg:flex-col lg:gap-1">
                                <a href="{{ route('pemilik.penjualan.edit', $penjualan) }}" class="text-green-700 hover:underline">{{ __('Edit') }}</a>
                                <form method="POST" action="{{ route('pemilik.penjualan.destroy', $penjualan) }}"
                                    onsubmit="return confirm('Hapus penjualan ini? Transaksi keuangan terkait juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:underline">{{ __('Hapus') }}</button>
                                </form>
                            </div>
                        </details>
                    @endif
                </div>
            </li>
        @empty
            <li class="col-span-full rounded-xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-500 lg:border-0">
                {{ filled($filters['search'] ?? null) || filled($filters['bulan'] ?? null) ? __('Tidak ada penjualan yang sesuai dengan filter.') : __('Belum ada data penjualan.') }}
            </li>
        @endforelse
    </ul>
</div>

{{ $penjualans->links() }}