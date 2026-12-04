<div>
    <!-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk -->
</div>
@props(['mulai' => null, 'selesai' => null])

@php
    $waktuMulai = filled($mulai) ? substr((string) $mulai, 0, 5) : null;
    $waktuSelesai = filled($selesai) ? substr((string) $selesai, 0, 5) : null;
@endphp

@if ($waktuMulai && $waktuSelesai)
    {{ $waktuMulai }} - {{ $waktuSelesai }}
@elseif ($waktuMulai)
    {{ __('Mulai :time', ['time' => $waktuMulai]) }}
@elseif ($waktuSelesai)
    {{ __('Selesai :time', ['time' => $waktuSelesai]) }}
@else
    {{ __('Waktu belum ditentukan') }}
@endif