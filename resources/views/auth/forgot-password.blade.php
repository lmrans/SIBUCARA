<x-guest-layout>

    <div class="min-h-screen grid lg:grid-cols-2 bg-white">

        {{-- LEFT PANEL --}}
        <div class="hidden lg:flex flex-col justify-between bg-[#f4f7f6] p-12 xl:p-16">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                    🌿
                </div>

                <span class="text-2xl font-extrabold text-slate-800">
                    SIBUCARA<span class="text-[#288140]">PRO</span>
                </span>
            </a>

            <div class="max-w-lg">
                <span class="inline-flex px-4 py-2 rounded-full bg-green-100 text-[#288140] text-sm font-bold">
                    Pemulihan Akun
                </span>

                <h1 class="mt-7 text-4xl xl:text-5xl font-extrabold text-slate-900 leading-tight">
                    Lupa Password?
                    <span class="text-[#288140]">Kami Bantu.</span>
                </h1>

                <p class="mt-6 text-slate-600 leading-relaxed text-lg">
                    Masukkan alamat email yang terdaftar. Kami akan mengirim tautan untuk membuat password baru agar Anda dapat kembali mengakses akun SIBUCARA PRO.
                </p>

                <div class="mt-10 space-y-6">

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl">
                            ✉️
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Tautan Reset Aman</h3>
                            <p class="text-sm text-slate-500 mt-1">Kami kirim tautan reset langsung ke email Anda.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl">
                            🔐
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Akses Kembali</h3>
                            <p class="text-sm text-slate-500 mt-1">Buat password baru dan lanjutkan pengelolaan budidaya.</p>
                        </div>
                    </div>

                </div>
            </div>

            <p class="text-sm text-slate-400">
                © {{ date('Y') }} SIBUCARA PRO
            </p>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="flex items-center justify-center px-5 py-12 sm:px-10 lg:px-12">

            <div class="w-full max-w-md">

                {{-- MOBILE LOGO --}}
                <a href="{{ url('/') }}" class="lg:hidden flex items-center justify-center gap-2 mb-10">
                    <span class="text-2xl">🌿</span>
                    <span class="text-xl font-extrabold text-slate-800">
                        SIBUCARA<span class="text-[#288140]">PRO</span>
                    </span>
                </a>

                <div class="mb-9">
                    <h2 class="text-3xl font-extrabold text-slate-900">
                        Lupa Password
                    </h2>

                    <p class="mt-3 text-slate-500 leading-relaxed">
                        Tidak masalah. Masukkan alamat email Anda, lalu kami akan mengirim tautan untuk membuat password baru.
                    </p>
                </div>

                @if (app()->environment('local') && config('mail.default') === 'log')
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-relaxed text-amber-800">
                        <p class="font-semibold">Mode pengembangan aktif.</p>
                        <p class="mt-1">
                            Email belum dikirim sungguhan. Buka
                            <code class="rounded bg-amber-100 px-1 py-0.5 font-mono">storage/logs/laravel.log</code>
                            untuk menyalin tautan reset password.
                        </p>
                    </div>
                @endif

                {{-- SESSION STATUS --}}
                <x-auth-session-status class="mb-5" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    {{-- EMAIL --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                            Alamat Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full px-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#288140] focus:ring-2 focus:ring-green-100 outline-none transition">

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full py-4 rounded-xl bg-[#288140] text-white font-bold hover:bg-green-700 shadow-lg shadow-green-900/10 transition">
                        Kirim Tautan Reset Password
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-slate-500">
                        Ingat password Anda?
                        <a href="{{ route('login') }}"
                            class="font-bold text-[#288140] hover:text-green-700">
                            Kembali ke Masuk
                        </a>
                    </p>
                </div>

                <div class="mt-10 flex items-center justify-center gap-2 text-xs text-slate-400">
                    <span>🔒</span>
                    <span>Informasi akun Anda dilindungi oleh sistem.</span>
                </div>

            </div>

        </div>

    </div>

</x-guest-layout>
