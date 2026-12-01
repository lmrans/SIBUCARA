{{-- Pesan flash global: success, error, warning, info. Dipanggil sekali di layouts/app. --}}
@php
    $flashStyles = [
        'success' => ['bg-green-50 text-green-800 ring-green-200', 'M5 13l4 4L19 7'],
        'error'   => ['bg-red-50 text-red-800 ring-red-200', 'M6 18L18 6M6 6l12 12'],
        'warning' => ['bg-yellow-50 text-yellow-800 ring-yellow-200', 'M12 9v4m0 4h.01'],
        'info'    => ['bg-blue-50 text-blue-800 ring-blue-200', 'M13 16h-1v-4h-1m1-4h.01'],
    ];
@endphp

@foreach ($flashStyles as $key => [$classes, $iconPath])
    @if (session()->has($key) && is_string(session($key)))
        <div x-data="{ show: true }" x-show="show" x-transition
             role="{{ $key === 'error' ? 'alert' : 'status' }}"
             class="flex items-start gap-3 rounded-lg p-4 text-sm ring-1 {{ $classes }}">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}" />
            </svg>
            <p class="min-w-0 flex-1 break-words">{{ session($key) }}</p>
            <button type="button" @click="show = false" class="shrink-0 opacity-60 hover:opacity-100" aria-label="{{ __('Tutup pesan') }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
@endforeach
