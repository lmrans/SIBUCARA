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
                    Keamanan Akun
                </span>

                <h1 class="mt-7 text-4xl xl:text-5xl font-extrabold text-slate-900 leading-tight">
                    Atur Ulang
                    <span class="text-[#288140]">Password Anda.</span>
                </h1>

                <p class="mt-6 text-slate-600 leading-relaxed text-lg">
                    Buat password baru yang kuat untuk melindungi akun Anda. Setelah disimpan, Anda dapat masuk kembali ke SIBUCARA PRO.
                </p>

                <div class="mt-10 space-y-6">

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl">
                            🔑
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Password Baru</h3>
                            <p class="text-sm text-slate-500 mt-1">Gunakan kombinasi yang mudah diingat namun aman.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl">
                            ✅
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Konfirmasi Aman</h3>
                            <p class="text-sm text-slate-500 mt-1">Pastikan konfirmasi password sama persis.</p>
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
                        Atur Ulang Password
                    </h2>

                    <p class="mt-3 text-slate-500 leading-relaxed">
                        Masukkan email dan password baru Anda untuk melanjutkan.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    {{-- EMAIL --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                            Alamat Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $request->email) }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full px-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#288140] focus:ring-2 focus:ring-green-100 outline-none transition">

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div x-data="{ showPassword: false }">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                            Password Baru
                        </label>

                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Masukkan password baru"
                                class="w-full px-4 py-3.5 pr-20 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#288140] focus:ring-2 focus:ring-green-100 outline-none transition">

                            <button type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400 hover:text-[#288140]">
                                <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                            </button>
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- CONFIRM PASSWORD --}}
                    <div x-data="{ showPassword: false }">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                            Konfirmasi Password Baru
                        </label>

                        <div class="relative">
                            <input
                                id="password_confirmation"
                                type="password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                class="w-full px-4 py-3.5 pr-20 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#288140] focus:ring-2 focus:ring-green-100 outline-none transition">

                            <button type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400 hover:text-[#288140]">
                                <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                            </button>
                        </div>

                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full py-4 rounded-xl bg-[#288140] text-white font-bold hover:bg-green-700 shadow-lg shadow-green-900/10 transition">
                        Simpan Password Baru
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
