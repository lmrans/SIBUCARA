@props(['icon' => 'fa-inbox', 'message', 'actionLabel' => null, 'actionHref' => null])

<div {{ $attributes->merge(['class' => 'flex flex-1 flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-8 text-center']) }}>
    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm">
        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
    </span>
    <p class="max-w-xs text-sm text-slate-500">{{ $message }}</p>
    @if ($actionLabel && $actionHref)
        <a href="{{ $actionHref }}" class="text-sm font-semibold text-[#2e7d32] hover:text-[#1b5e20]">{{ $actionLabel }}</a>
    @endif
</div>
