<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Tugas Pekerja') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-600">{{ __('Kelola pekerjaan operasional dan pantau pelaksanaannya.') }}</p>
                            @if ($selectedPertanian)
                                <p class="mt-1 text-sm font-medium text-slate-800">
                                    {{ __('Pertanian aktif: :name', ['name' => $selectedPertanian->nama_pertanian]) }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __('Jadwal pelaksanaan diatur bersama tugas; tenggat khusus tugas belum dicatat terpisah.') }}
                                </p>
                            @endif
                        </div>
                        @if ($selectedPertanian)
                            <a href="{{ route('mandor.tugas.create', ['pertanian_id' => $selectedPertanian->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Tambah Tugas') }}
                            </a>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('mandor.tugas.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                        <div class="sm:col-span-2 lg:col-span-1">
                            <x-input-label for="pertanian_id" :value="__('Pertanian')" />
                            <select id="pertanian_id" name="pertanian_id" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Pilih pertanian') }}</option>
                                @foreach ($pertanians as $pertanian)
                                    <option value="{{ $pertanian->id }}" @selected($selectedPertanian?->id === $pertanian->id)>
                                        {{ $pertanian->nama_pertanian }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="search" :value="__('Cari tugas')" />
                            <x-text-input id="search" name="search" type="search" class="mt-1 block w-full" :value="$search" placeholder="{{ __('Judul, kegiatan, tanaman, pekerja') }}" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua status') }}</option>
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="prioritas" :value="__('Prioritas')" />
                            <select id="prioritas" name="prioritas" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua prioritas') }}</option>
                                @foreach ($prioritasLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($prioritas === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end gap-3">
                            <x-primary-button>{{ __('Terapkan') }}</x-primary-button>
                            @if ($selectedPertanian)
                                <a href="{{ route('mandor.tugas.index', ['pertanian_id' => $selectedPertanian->id]) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                                    {{ __('Reset') }}
                                </a>
                            @endif
                        </div>
                    </form>

                    @if ($selectedPertanian)
                        <section aria-labelledby="task-summary-heading" class="flex flex-col gap-3">
                            <h3 id="task-summary-heading" class="text-sm font-semibold text-slate-800">{{ __('Ringkasan Tugas') }}</h3>
                            <dl class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                                <div class="rounded-xl bg-slate-50 p-4">
                                    <dt class="text-sm text-slate-600">{{ __('Total tugas') }}</dt>
                                    <dd class="mt-1 text-2xl font-semibold text-slate-900">{{ $ringkasan['total'] }}</dd>
                                </div>
                                @foreach ($statusLabels as $value => $label)
                                    <div class="rounded-xl bg-slate-50 p-4">
                                        <dt class="text-sm text-slate-600">{{ $label }}</dt>
                                        <dd class="mt-1 text-2xl font-semibold text-slate-900">{{ $ringkasan[$value] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </section>

                        <ul class="grid gap-3 sm:grid-cols-2 lg:hidden">
                            @forelse ($tugas as $tugasItem)
                                <li class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4">
                                    <div>
                                        <a href="{{ route('mandor.tugas.show', $tugasItem) }}" class="break-words font-semibold text-green-700 hover:underline">{{ $tugasItem->judul_tugas }}</a>
                                        <p class="mt-1 text-sm text-slate-600">{{ $tugasItem->budidaya?->nama_kegiatan ?? '—' }} · {{ $tugasItem->budidaya?->tanaman?->nama_tanaman ?? '—' }}</p>
                                    </div>
                                    <dl class="grid grid-cols-2 gap-3 text-sm">
                                        <div>
                                            <dt class="text-xs text-slate-500">{{ __('Status') }}</dt>
                                            <dd>{{ $statusLabels[$tugasItem->status] ?? $tugasItem->status }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-xs text-slate-500">{{ __('Prioritas') }}</dt>
                                            <dd>{{ $prioritasLabels[$tugasItem->prioritas] ?? $tugasItem->prioritas }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-xs text-slate-500">{{ __('Penanggung Jawab') }}</dt>
                                            <dd class="break-words">{{ $tugasItem->ditugaskanKe?->name ?? '—' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-xs text-slate-500">{{ __('Jadwal Pelaksanaan') }}</dt>
                                            <dd>
                                                @if ($jadwal = $tugasItem->jadwalPekerjaans->first())
                                                    {{ $jadwal->tanggal?->format('d M Y') }}
                                                    <div class="text-xs"><x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" /></div>
                                                    @if ($tugasItem->jadwalPekerjaans->count() > 1)
                                                        <span class="text-xs text-slate-600">{{ __('dan :count jadwal lainnya', ['count' => $tugasItem->jadwalPekerjaans->count() - 1]) }}</span>
                                                    @endif
                                                @else
                                                    {{ __('Belum dijadwalkan') }}
                                                @endif
                                            </dd>
                                        </div>
                                    </dl>
                                    <details class="text-sm">
                                        <summary class="cursor-pointer font-medium text-slate-600">{{ __('Lainnya') }}</summary>
                                        <div class="mt-2 flex flex-wrap gap-3">
                                            <a href="{{ route('mandor.tugas.edit', ['tugas' => $tugasItem, 'pertanian_id' => $selectedPertanian->id]) }}" class="text-green-700 hover:underline">{{ __('Edit') }}</a>
                                            <form method="POST" action="{{ route('mandor.tugas.destroy', $tugasItem) }}" onsubmit="return confirm('{{ __('Yakin ingin menghapus tugas ini?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-700 hover:underline">{{ __('Hapus') }}</button>
                                            </form>
                                        </div>
                                    </details>
                                </li>
                            @empty
                                <li class="col-span-full rounded-xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-500">{{ __('Belum ada tugas yang cocok dengan pilihan ini.') }}</li>
                            @endforelse
                        </ul>

                        <div class="hidden overflow-x-auto rounded-xl border border-slate-100 lg:block">
                            <table class="min-w-full divide-y divide-slate-100">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Nama Tugas') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Objek Pekerjaan') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Penanggung Jawab') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Jadwal Pelaksanaan') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Prioritas') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Status') }}</th>
                                        <th scope="col" class="px-4 sm:px-6 py-3.5 text-left text-sm font-semibold text-slate-800 whitespace-nowrap">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-100">
                                    @forelse ($tugas as $tugasItem)
                                        <tr>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium text-gray-900">
                                                <a href="{{ route('mandor.tugas.show', $tugasItem) }}" class="text-green-700 hover:text-green-900">{{ $tugasItem->judul_tugas }}</a>
                                            </td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">
                                                <span>{{ $tugasItem->budidaya?->nama_kegiatan ?? '-' }}</span>
                                                <span class="block text-xs text-slate-500">{{ $tugasItem->budidaya?->tanaman?->nama_tanaman ?? __('Tanaman belum ditentukan') }}</span>
                                            </td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">{{ $tugasItem->ditugaskanKe?->name ?? '-' }}</td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-sm text-gray-500">
                                                @if ($jadwal = $tugasItem->jadwalPekerjaans->first())
                                                    <span>{{ $jadwal->tanggal?->format('d M Y') }}</span>
                                                    <span class="block text-xs">
                                                        <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                                    </span>
                                                    @if ($tugasItem->jadwalPekerjaans->count() > 1)
                                                        <span class="block text-xs text-slate-500">{{ __('dan :count jadwal lainnya', ['count' => $tugasItem->jadwalPekerjaans->count() - 1]) }}</span>
                                                    @endif
                                                @else
                                                    {{ __('Belum dijadwalkan') }}
                                                @endif
                                            </td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $prioritasLabels[$tugasItem->prioritas] ?? $tugasItem->prioritas }}</td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm text-gray-500">{{ $statusLabels[$tugasItem->status] ?? $tugasItem->status }}</td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex items-center gap-3">
                                                    <a href="{{ route('mandor.tugas.edit', ['tugas' => $tugasItem, 'pertanian_id' => $selectedPertanian->id]) }}" class="text-green-700 hover:text-green-900">{{ __('Edit') }}</a>
                                                    <form method="POST" action="{{ route('mandor.tugas.destroy', $tugasItem) }}" onsubmit="return confirm('{{ __('Yakin ingin menghapus tugas ini?') }}');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Hapus') }}</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500">{{ __('Belum ada tugas yang cocok dengan pilihan ini.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $tugas->links() }}
                    @elseif ($pertanians->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                            <p class="text-sm font-medium text-slate-800">{{ __('Belum ada pertanian dengan keanggotaan aktif.') }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ __('Tugas hanya dapat dikelola pada pertanian yang keanggotaannya disetujui.') }}</p>
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                            <p class="text-sm font-medium text-slate-800">{{ __('Pilih pertanian untuk melihat dan mengelola tugasnya.') }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ __('Data tugas dari beberapa pertanian tidak digabung.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
