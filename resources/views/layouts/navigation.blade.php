<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (Auth::user()->isPemilik())
                        <x-nav-link :href="route('pemilik.pertanian.index')" :active="request()->routeIs('pemilik.pertanian.*')">
                            {{ __('Pertanian') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.pengguna.index')" :active="request()->routeIs('pemilik.pengguna.*')">
                            {{ __('Pengguna') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.pengajuan-mandor.index')" :active="request()->routeIs('pemilik.pengajuan-mandor.*')">
                            {{ __('Pengajuan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.tanaman.index')" :active="request()->routeIs('pemilik.tanaman.*')">
                            {{ __('Tanaman') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.budidaya.index')" :active="request()->routeIs('pemilik.budidaya.*')">
                            {{ __('Budidaya') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.jadwal.index')" :active="request()->routeIs('pemilik.jadwal.*')">
                            {{ __('Jadwal') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.monitoring-pekerjaan.index')" :active="request()->routeIs('pemilik.monitoring-pekerjaan.*')">
                            {{ __('Monitoring') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.panen.index')" :active="request()->routeIs('pemilik.panen.*')">
                            {{ __('Panen') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.penjualan.index')" :active="request()->routeIs('pemilik.penjualan.*')">
                            {{ __('Penjualan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.keuangan.index')" :active="request()->routeIs('pemilik.keuangan.*')">
                            {{ __('Keuangan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.informasi-keuangan.index')" :active="request()->routeIs('pemilik.informasi-keuangan.*')">
                            {{ __('Info Keuangan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.laporan.index')" :active="request()->routeIs('pemilik.laporan.*')">
                            {{ __('Laporan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.laporan-pertanian.index')" :active="request()->routeIs('pemilik.laporan-pertanian.*')">
                            {{ __('Laporan Pertanian') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.cuaca.index')" :active="request()->routeIs('pemilik.cuaca.*')">
                            {{ __('Cuaca') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pemilik.notifikasi.index')" :active="request()->routeIs('pemilik.notifikasi.*')">
                            {{ __('Notifikasi') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isMandor())
                        <x-nav-link :href="route('mandor.pengajuan.index')" :active="request()->routeIs('mandor.pengajuan.*')">
                            {{ __('Pengajuan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.verifikasi-pekerja.index')" :active="request()->routeIs('mandor.verifikasi-pekerja.*')">
                            {{ __('Verifikasi Pekerja') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.tanaman.index')" :active="request()->routeIs('mandor.tanaman.*')">
                            {{ __('Tanaman') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.kegiatan.index')" :active="request()->routeIs('mandor.kegiatan.*')">
                            {{ __('Budidaya') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.tugas.index')" :active="request()->routeIs('mandor.tugas.*')">
                            {{ __('Tugas') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.jadwal.index')" :active="request()->routeIs('mandor.jadwal.*')">
                            {{ __('Jadwal') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.laporan.index')" :active="request()->routeIs('mandor.laporan.*')">
                            {{ __('Laporan Kerja') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.monitoring-pekerjaan.index')" :active="request()->routeIs('mandor.monitoring-pekerjaan.*')">
                            {{ __('Monitoring') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.stok.index')" :active="request()->routeIs('mandor.stok.*')">
                            {{ __('Stok') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.panen.index')" :active="request()->routeIs('mandor.panen.*')">
                            {{ __('Panen') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.penjualan.index')" :active="request()->routeIs('mandor.penjualan.*')">
                            {{ __('Penjualan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.informasi-keuangan.index')" :active="request()->routeIs('mandor.informasi-keuangan.*')">
                            {{ __('Info Keuangan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.laporan-pertanian.index')" :active="request()->routeIs('mandor.laporan-pertanian.*')">
                            {{ __('Laporan Pertanian') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.cuaca.index')" :active="request()->routeIs('mandor.cuaca.*')">
                            {{ __('Cuaca') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mandor.notifikasi.index')" :active="request()->routeIs('mandor.notifikasi.*')">
                            {{ __('Notifikasi') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isPekerja())
                        <x-nav-link :href="route('pekerja.pengajuan.index')" :active="request()->routeIs('pekerja.pengajuan.*')">
                            {{ __('Pengajuan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pekerja.tugas.index')" :active="request()->routeIs('pekerja.tugas.*')">
                            {{ __('Tugas') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pekerja.jadwal.index')" :active="request()->routeIs('pekerja.jadwal.*')">
                            {{ __('Jadwal') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pekerja.laporan.index')" :active="request()->routeIs('pekerja.laporan.*')">
                            {{ __('Laporan Kerja') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pekerja.notifikasi.index')" :active="request()->routeIs('pekerja.notifikasi.*')">
                            {{ __('Notifikasi') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Auth::user()->isPemilik())
                <x-responsive-nav-link :href="route('pemilik.pertanian.index')" :active="request()->routeIs('pemilik.pertanian.*')">
                    {{ __('Pertanian') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.pengguna.index')" :active="request()->routeIs('pemilik.pengguna.*')">
                    {{ __('Pengguna') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.pengajuan-mandor.index')" :active="request()->routeIs('pemilik.pengajuan-mandor.*')">
                    {{ __('Pengajuan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.tanaman.index')" :active="request()->routeIs('pemilik.tanaman.*')">
                    {{ __('Tanaman') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.budidaya.index')" :active="request()->routeIs('pemilik.budidaya.*')">
                    {{ __('Budidaya') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.jadwal.index')" :active="request()->routeIs('pemilik.jadwal.*')">
                    {{ __('Jadwal') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.monitoring-pekerjaan.index')" :active="request()->routeIs('pemilik.monitoring-pekerjaan.*')">
                    {{ __('Monitoring') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.panen.index')" :active="request()->routeIs('pemilik.panen.*')">
                    {{ __('Panen') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.penjualan.index')" :active="request()->routeIs('pemilik.penjualan.*')">
                    {{ __('Penjualan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.keuangan.index')" :active="request()->routeIs('pemilik.keuangan.*')">
                    {{ __('Keuangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.informasi-keuangan.index')" :active="request()->routeIs('pemilik.informasi-keuangan.*')">
                    {{ __('Info Keuangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.laporan.index')" :active="request()->routeIs('pemilik.laporan.*')">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.laporan-pertanian.index')" :active="request()->routeIs('pemilik.laporan-pertanian.*')">
                    {{ __('Laporan Pertanian') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.cuaca.index')" :active="request()->routeIs('pemilik.cuaca.*')">
                    {{ __('Cuaca') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pemilik.notifikasi.index')" :active="request()->routeIs('pemilik.notifikasi.*')">
                    {{ __('Notifikasi') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isMandor())
                <x-responsive-nav-link :href="route('mandor.pengajuan.index')" :active="request()->routeIs('mandor.pengajuan.*')">
                    {{ __('Pengajuan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.verifikasi-pekerja.index')" :active="request()->routeIs('mandor.verifikasi-pekerja.*')">
                    {{ __('Verifikasi Pekerja') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.tanaman.index')" :active="request()->routeIs('mandor.tanaman.*')">
                    {{ __('Tanaman') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.kegiatan.index')" :active="request()->routeIs('mandor.kegiatan.*')">
                    {{ __('Budidaya') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.tugas.index')" :active="request()->routeIs('mandor.tugas.*')">
                    {{ __('Tugas') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.jadwal.index')" :active="request()->routeIs('mandor.jadwal.*')">
                    {{ __('Jadwal') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.laporan.index')" :active="request()->routeIs('mandor.laporan.*')">
                    {{ __('Laporan Kerja') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.monitoring-pekerjaan.index')" :active="request()->routeIs('mandor.monitoring-pekerjaan.*')">
                    {{ __('Monitoring') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.stok.index')" :active="request()->routeIs('mandor.stok.*')">
                    {{ __('Stok') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.panen.index')" :active="request()->routeIs('mandor.panen.*')">
                    {{ __('Panen') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.penjualan.index')" :active="request()->routeIs('mandor.penjualan.*')">
                    {{ __('Penjualan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.informasi-keuangan.index')" :active="request()->routeIs('mandor.informasi-keuangan.*')">
                    {{ __('Info Keuangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.laporan-pertanian.index')" :active="request()->routeIs('mandor.laporan-pertanian.*')">
                    {{ __('Laporan Pertanian') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.cuaca.index')" :active="request()->routeIs('mandor.cuaca.*')">
                    {{ __('Cuaca') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mandor.notifikasi.index')" :active="request()->routeIs('mandor.notifikasi.*')">
                    {{ __('Notifikasi') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isPekerja())
                <x-responsive-nav-link :href="route('pekerja.pengajuan.index')" :active="request()->routeIs('pekerja.pengajuan.*')">
                    {{ __('Pengajuan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pekerja.tugas.index')" :active="request()->routeIs('pekerja.tugas.*')">
                    {{ __('Tugas') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pekerja.jadwal.index')" :active="request()->routeIs('pekerja.jadwal.*')">
                    {{ __('Jadwal') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pekerja.laporan.index')" :active="request()->routeIs('pekerja.laporan.*')">
                    {{ __('Laporan Kerja') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pekerja.notifikasi.index')" :active="request()->routeIs('pekerja.notifikasi.*')">
                    {{ __('Notifikasi') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
