@props(['title', 'subtitle' => null, 'actionLabel' => null, 'actionHref' => null])

<section {{ $attributes->merge(['class' => 'flex min-w-0 flex-col rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:p-6']) }}>
    <header class="mb-4 flex items-start justify-between gap-3 sm:mb-5">
        <div class="min-w-0">
            <h3 class="text-base font-bold text-slate-900 sm:text-lg">{{ $title }}</h3>
            @if ($subtitle)
                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">{{ $subtitle }}</p>
            @endif
        </div>
        @if ($actionLabel && $actionHref)
            <a href="{{ $actionHref }}" class="shrink-0 whitespace-nowrap text-xs font-semibold text-[#2e7d32] hover:text-[#1b5e20] sm:text-sm">
                {{ $actionLabel }}
            </a>
        @endif
    </header>

    <div class="flex min-w-0 flex-1 flex-col">
        {{ $slot }}
    </div>
</section>
