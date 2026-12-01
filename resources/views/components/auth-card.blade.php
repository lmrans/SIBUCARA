@props(['title' => null, 'subtitle' => null])

{{-- Kartu terpusat untuk halaman auth sederhana (konfirmasi password, verifikasi email). --}}
<div class="min-h-screen flex flex-col items-center justify-center bg-[#f4f7f6] px-5 py-12">
    <a href="{{ url('/') }}" class="mb-8 flex items-center gap-2">
        <span class="text-2xl" aria-hidden="true">🌿</span>
        <span class="text-xl font-extrabold text-slate-800">SIBUCARA<span class="text-[#288140]">PRO</span></span>
    </a>

    <div class="w-full max-w-md rounded-2xl bg-white p-6 sm:p-8 shadow-sm ring-1 ring-slate-100">
        @if ($title)
            <h1 class="text-2xl font-extrabold text-slate-900">{{ $title }}</h1>
        @endif
        @if ($subtitle)
            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $subtitle }}</p>
        @endif

        <div @class(['mt-6' => $title || $subtitle])>
            {{ $slot }}
        </div>
    </div>
</div>
