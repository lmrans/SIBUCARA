@props([
    'label',
    'value',
    'icon' => 'fa-chart-simple',
    'note' => null,
    'tone' => 'green',   // green | yellow | blue | orange | red
    'noteTone' => null,  // default ikut tone
    'href' => null,
])

@php
    $tones = [
        'green'  => ['bg-green-50 text-[#2e7d32]', 'text-[#2e7d32]'],
        'yellow' => ['bg-yellow-50 text-yellow-600', 'text-yellow-700'],
        'blue'   => ['bg-blue-50 text-blue-600', 'text-blue-700'],
        'orange' => ['bg-orange-50 text-orange-600', 'text-orange-600'],
        'red'    => ['bg-red-50 text-red-600', 'text-red-600'],
        'slate'  => ['bg-slate-100 text-slate-600', 'text-slate-500'],
    ];
    [$iconClass, $noteClass] = $tones[$tone] ?? $tones['green'];
    if ($noteTone) {
        $noteClass = ($tones[$noteTone] ?? $tones['slate'])[1];
    }
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'group flex min-w-0 flex-col rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm transition sm:p-5'.($href ? ' hover:border-green-200 hover:shadow-md' : '')]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="min-w-0 text-xs text-slate-500 sm:text-sm">{{ $label }}</p>
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl sm:h-11 sm:w-11 {{ $iconClass }}">
            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
        </span>
    </div>
    <p class="mt-1 break-words text-2xl font-bold leading-tight text-slate-900 sm:text-[1.65rem]">{{ $value }}</p>
    @if ($note)
        <p class="mt-1 text-xs font-medium sm:text-sm {{ $noteClass }}">{{ $note }}</p>
    @endif
</{{ $tag }}>
