@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 bg-white focus:border-green-600 focus:ring-green-600 rounded-xl shadow-sm disabled:bg-slate-50']) }}>
