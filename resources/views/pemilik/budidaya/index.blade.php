<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Budidaya') }}
        </h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <section class="rounded-2xl bg-[#0f3d2e] p-5 text-white shadow-sm sm:p-6">
                <h3 class="text-lg font-semibold">{{ __('Kelola proses budidaya') }}</h3>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-green-50/90">
                    {{ __('Lihat tanaman yang dibudidayakan, kegiatan yang sedang berjalan, dan hasil panen. Gunakan pintasan berikut untuk membuka data lahan, tanaman, progres pekerjaan, atau panen.') }}
                </p>
            </section>

            <nav aria-label="{{ __('Jelajahi data budidaya') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('pemilik.pertanian.index') }}" class="group flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:ring-green-200 focus:outline-none focus:ring-2 focus:ring-green-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span class="block font-semibold text-slate-900">{{ __('Lahan & Pertanian') }}</span>
                        <span class="mt-1 block text-sm leading-relaxed text-slate-500">{{ __('Lihat lokasi, luas, dan detail lahan.') }}</span>
                    </span>
                </a>

                <a href="{{ route('pemilik.tanaman.index') }}" class="group flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:ring-green-200 focus:outline-none focus:ring-2 focus:ring-green-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span class="block font-semibold text-slate-900">{{ __('Tanaman') }}</span>
                        <span class="mt-1 block text-sm leading-relaxed text-slate-500">{{ __('Kelola jumlah, tanggal tanam, petak, foto, tahap, dan kondisi tanaman.') }}</span>
                    </span>
                </a>

                <a href="{{ route('pemilik.monitoring-pekerjaan.index') }}" class="group flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:ring-green-200 focus:outline-none focus:ring-2 focus:ring-green-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span class="block font-semibold text-slate-900">{{ __('Progres Pekerjaan') }}</span>
                        <span class="mt-1 block text-sm leading-relaxed text-slate-500">{{ __('Pantau pelaksanaan tugas dalam kegiatan budidaya.') }}</span>
                    </span>
                </a>

                <a href="{{ route('pemilik.panen.index') }}" class="group flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:ring-green-200 focus:outline-none focus:ring-2 focus:ring-green-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span class="block font-semibold text-slate-900">{{ __('Panen') }}</span>
                        <span class="mt-1 block text-sm leading-relaxed text-slate-500">{{ __('Lihat dan catat hasil panen per tanaman.') }}</span>
                    </span>
                </a>
            </nav>

            <section class="flex flex-col gap-5">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                        <p class="text-sm font-medium text-slate-500">{{ __('Total Tanaman') }}</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($ringkasan['total']) }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Pada pertanian yang dipilih') }}</p>
                    </article>
                    <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                        <p class="text-sm font-medium text-slate-500">{{ __('Budidaya Aktif') }}</p>
                        <p class="mt-2 text-3xl font-bold text-green-700">{{ number_format($ringkasan['aktif']) }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Tanaman berstatus aktif') }}</p>
                    </article>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 sm:p-6">
                    <form method="GET" action="{{ route('pemilik.budidaya.index') }}" class="grid grid-cols-1 items-end gap-4 md:grid-cols-4">
                        <div>
                            <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                            <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua pertanian') }}</option>
                                @foreach ($pertanians as $pertanian)
                                    <option value="{{ $pertanian->id }}" @selected($pertanianId === $pertanian->id)>
                                        {{ $pertanian->nama_pertanian }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="search" :value="__('Cari tanaman')" />
                            <x-text-input id="search" name="search" type="search" class="mt-1 block w-full" :value="$search" :placeholder="__('Nama atau jenis tanaman')" />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua status') }}</option>
                                @foreach (\App\Models\Tanaman::STATUSES as $statusValue => $statusLabel)
                                    <option value="{{ $statusValue }}" @selected($status === $statusValue)>{{ __($statusLabel) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-wrap justify-end gap-3 md:col-span-4">
                            <a href="{{ route('pemilik.budidaya.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                                {{ __('Atur Ulang') }}
                            </a>
                            <x-primary-button>{{ __('Terapkan Filter') }}</x-primary-button>
                        </div>
                    </form>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Pemantauan Tanaman') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Pantau petak, umur, tahap pertumbuhan, kondisi, dan riwayat menuju panen.') }}</p>
                    </div>
                    <a href="{{ route('pemilik.tanaman.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2e7d32] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                        {{ __('Tambah Tanaman') }}
                    </a>
                </div>

                @if ($tanamen->isEmpty())
                    <section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                        <i class="fa-solid fa-seedling text-3xl text-green-700" aria-hidden="true"></i>
                        <h4 class="mt-3 font-semibold text-slate-900">
                            {{ $search !== '' || $status !== null || $pertanianId !== null ? __('Tanaman tidak ditemukan.') : __('Belum ada data tanaman.') }}
                        </h4>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Tambahkan tanaman untuk mulai memantau proses budidaya.') }}</p>
                    </section>
                @else
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($tanamen as $tanaman)
                            <article class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
                                <div class="flex h-40 items-center justify-center bg-green-50 text-green-700">
                                    @if ($tanaman->foto)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($tanaman->foto) }}" alt="{{ __('Foto') }} {{ $tanaman->nama_tanaman }}" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <div class="text-center">
                                            <i class="fa-solid fa-seedling text-3xl" aria-hidden="true"></i>
                                            <p class="mt-2 text-xs font-medium">{{ __('Foto belum tersedia') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col gap-4 p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h4 class="truncate text-lg font-semibold text-slate-900">{{ $tanaman->nama_tanaman }}</h4>
                                            <p class="mt-1 text-sm text-slate-500">{{ $tanaman->pertanian?->nama_pertanian ?? __('Pertanian belum tersedia') }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $tanaman->pertanian?->lokasi ?? __('Lokasi belum tersedia') }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $tanaman->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ __(App\Models\Tanaman::STATUSES[$tanaman->status] ?? $tanaman->status) }}
                                        </span>
                                    </div>

                                    <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                                        <div>
                                            <dt class="text-slate-500">{{ __('Jenis') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ $tanaman->jenis }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Jumlah') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ number_format($tanaman->jumlah) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Petak / Kode Lahan') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ $tanaman->lahan?->kode_lahan ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Tanggal Tanam') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ $tanaman->tanggal_tanam?->format('d M Y') ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Umur Tanaman') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">
                                                @if ($tanaman->umurDalamHari() !== null)
                                                    {{ number_format($tanaman->umurDalamHari()) }} {{ __('hari') }}
                                                @else
                                                    {{ __('Belum tersedia') }}
                                                @endif
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">{{ __('Tahap Pertumbuhan') }}</dt>
                                            <dd class="mt-1 font-medium text-slate-800">{{ App\Models\Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? __('Belum tersedia') }}</dd>
                                        </div>
                                        <div class="col-span-2">
                                            <dt class="text-slate-500">{{ __('Kondisi Saat Ini') }}</dt>
                                            <dd class="mt-1 whitespace-pre-line font-medium text-slate-800">{{ $tanaman->kondisi_tanaman ?: __('Belum tersedia') }}</dd>
                                        </div>
                                    </dl>

                                    <div class="mt-auto flex flex-wrap items-center gap-4 border-t border-slate-100 pt-4 text-sm font-semibold">
                                        <a href="{{ route('pemilik.tanaman.show', $tanaman) }}" class="text-green-700 hover:text-green-900">{{ __('Lihat Detail & Riwayat') }}</a>
                                        <a href="{{ route('pemilik.tanaman.edit', $tanaman) }}" class="text-slate-600 hover:text-slate-900">{{ __('Ubah Data') }}</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div>{{ $tanamen->links() }}</div>
                @endif
            </section>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-slate-900">{{ __('Daftar Kegiatan Budidaya') }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Pantau rencana, tanggal, dan status kegiatan.') }}</p>
                        </div>
                        <a href="{{ route('pemilik.budidaya.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Tambah Kegiatan') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Nama Kegiatan') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanaman') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Tanggal') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($kegiatans as $kegiatan)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $kegiatan->nama_kegiatan }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $kegiatan->tanaman?->nama_tanaman ?? '-' }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $kegiatan->tanggal?->format('d/m/Y') }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ App\Models\KegiatanBudidaya::STATUSES[$kegiatan->status] ?? $kegiatan->status }}</td>
                                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('pemilik.budidaya.show', $kegiatan) }}" class="text-green-700 hover:text-green-900">{{ __('Detail') }}</a>
                                                <a href="{{ route('pemilik.budidaya.edit', $kegiatan) }}" class="text-green-700 hover:text-green-900">{{ __('Edit') }}</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">
                                            {{ __('Belum ada kegiatan budidaya.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $kegiatans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
