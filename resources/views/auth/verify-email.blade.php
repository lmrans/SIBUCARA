<x-guest-layout>
    <x-auth-card :title="__('Verifikasi Email')"
                 :subtitle="__('Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda melalui tautan yang baru saja kami kirim. Jika belum menerima email, kami dapat mengirimkannya kembali.')">

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700" role="status">
                {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda gunakan saat mendaftar.') }}
            </div>
        @endif

        <div class="flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-semibold text-slate-500 underline hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500 rounded-md">
                    {{ __('Keluar') }}
                </button>
            </form>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-3 rounded-xl bg-[#288140] text-white text-sm font-bold hover:bg-green-700 transition">
                    {{ __('Kirim Ulang Email Verifikasi') }}
                </button>
            </form>
        </div>
    </x-auth-card>
</x-guest-layout>
