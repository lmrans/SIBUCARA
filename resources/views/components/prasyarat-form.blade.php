@props(['href' => null, 'label' => null])

<div class="flex flex-col items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950" role="status">
    <p>{{ $slot }}</p>
    @if ($href && $label)
        <a href="{{ $href }}" class="font-semibold underline underline-offset-2">{{ $label }}</a>
    @endif
</div>