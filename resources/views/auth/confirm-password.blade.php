<x-guest-layout>
    <x-auth-card :title="__('Konfirmasi Password')"
                 :subtitle="__('Ini adalah area yang aman. Silakan konfirmasi password Anda sebelum melanjutkan.')">
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
            @csrf

            <div x-data="{ showPassword: false }">
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Password') }}</label>

                <div class="relative">
                    <input id="password" type="password" :type="showPassword ? 'text' : 'password'" name="password"
                           required autofocus autocomplete="current-password" placeholder="{{ __('Masukkan password') }}"
                           class="w-full px-4 py-3.5 pr-24 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#288140] focus:ring-2 focus:ring-green-100 outline-none transition">
                    <button type="button" @click="showPassword = !showPassword"
                            :aria-label="showPassword ? '{{ __('Sembunyikan password') }}' : '{{ __('Tampilkan password') }}'"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400 hover:text-[#288140]">
                        <span x-text="showPassword ? '{{ __('Sembunyikan') }}' : '{{ __('Lihat') }}'">{{ __('Lihat') }}</span>
                    </button>
                </div>

                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#288140] text-white font-bold hover:bg-green-700 shadow-lg shadow-green-900/10 transition">
                {{ __('Konfirmasi') }}
            </button>
        </form>
    </x-auth-card>
</x-guest-layout>
