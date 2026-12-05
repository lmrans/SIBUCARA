@props(['bukti'])

@php
    $path = (string) ($bukti->path_file ?? '');
    $url = $path === ''
        ? null
        : (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : \Illuminate\Support\Facades\Storage::url($path));
    $tipe = strtolower((string) ($bukti->tipe_file ?? pathinfo($path, PATHINFO_EXTENSION)));
    $isImage = \Illuminate\Support\Str::contains($tipe, ['jpg', 'jpeg', 'png', 'image']);
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm text-gray-700']) }}>
    @if ($url && $isImage)
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="shrink-0">
            <img src="{{ $url }}" alt="{{ $bukti->nama_file }}" loading="lazy" class="h-14 w-14 rounded object-cover ring-1 ring-gray-200">
        </a>
    @else
        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded bg-gray-100 text-xs font-semibold uppercase text-gray-500">
            {{ \Illuminate\Support\Str::limit($tipe ?: 'file', 4, '') }}
        </span>
    @endif

    <div class="min-w-0 flex-1">
        <p class="truncate font-medium" title="{{ $bukti->nama_file }}">{{ $bukti->nama_file ?: __('Tanpa nama') }}</p>
        <p class="text-xs text-gray-500">{{ $bukti->tipe_file ?: '-' }}</p>
        @if ($bukti->ditambahkan_saat_revisi)
            <p class="mt-1 text-xs font-medium text-amber-800">{{ __('Ditambahkan saat revisi') }}</p>
        @endif
    </div>

    @if ($url)
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 text-sm font-medium text-green-700 hover:text-green-900">
            {{ __('Lihat') }}
        </a>
    @endif
</div>
