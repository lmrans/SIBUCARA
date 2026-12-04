<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Kalender Jadwal dan Agenda Pekerjaan') }}</h2>
    </x-slot>

    <div class="pt-5 pb-6 sm:pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <section class="bg-white overflow-hidden shadow-sm rounded-2xl ring-1 ring-slate-100">
                <div class="p-4 sm:p-6 text-gray-900 flex flex-col gap-5">
                    <div>
                        <p class="text-sm text-slate-600">{{ __('Jadwal hanya menampilkan agenda yang sudah terhubung dengan tugas. Halaman ini hanya-baca.') }}</p>
                        @if ($selectedPertanian)
                            <p class="mt-1 text-sm font-medium text-slate-800">
                                {{ __('Pertanian aktif: :name', ['name' => $selectedPertanian->nama_pertanian]) }}
                            </p>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('mandor.jadwal.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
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
                            <x-input-label for="mode" :value="__('Tampilan kalender')" />
                            <select id="mode" name="mode" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="day" @selected($mode === 'day')>{{ __('Harian') }}</option>
                                <option value="week" @selected($mode === 'week')>{{ __('Mingguan') }}</option>
                                <option value="month" @selected($mode === 'month')>{{ __('Bulanan') }}</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="tanggal" :value="__('Tanggal yang dipilih')" />
                            <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="$selectedDate->toDateString()" required />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status tugas')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-200 focus:border-green-600 focus:ring-green-600">
                                <option value="">{{ __('Semua status') }}</option>
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2 lg:col-span-4 flex flex-wrap items-center gap-3">
                            <x-primary-button>{{ __('Terapkan') }}</x-primary-button>
                            @if ($selectedPertanian)
                                <a href="{{ route('mandor.jadwal.index', ['pertanian_id' => $selectedPertanian->id]) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                                    {{ __('Reset filter') }}
                                </a>
                            @endif
                        </div>
                    </form>

                    @if ($selectedPertanian)
                        <div class="flex flex-col gap-4 border-t border-slate-100 pt-5">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-2" aria-label="{{ __('Tampilan kalender') }}">
                                    @foreach (['day' => __('Harian'), 'week' => __('Mingguan'), 'month' => __('Bulanan')] as $modeOption => $modeLabel)
                                        <a href="{{ route('mandor.jadwal.index', ['pertanian_id' => $selectedPertanian->id, 'mode' => $modeOption, 'tanggal' => $selectedDate->toDateString(), 'status' => $status]) }}"
                                            @class([
                                                'inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium',
                                                'bg-green-700 text-white' => $mode === $modeOption,
                                                'bg-slate-100 text-slate-700 hover:bg-slate-200' => $mode !== $modeOption,
                                            ])>
                                            {{ $modeLabel }}
                                        </a>
                                    @endforeach
                                </div>

                                <div class="flex items-center gap-3">
                                    <a href="{{ route('mandor.jadwal.index', ['pertanian_id' => $selectedPertanian->id, 'mode' => $mode, 'tanggal' => $previousDate, 'status' => $status]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                        {{ __('Sebelumnya') }}
                                    </a>
                                    <h3 class="min-w-32 text-center text-sm font-semibold text-slate-900">{{ $periodLabel }}</h3>
                                    <a href="{{ route('mandor.jadwal.index', ['pertanian_id' => $selectedPertanian->id, 'mode' => $mode, 'tanggal' => $nextDate, 'status' => $status]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                        {{ __('Berikutnya') }}
                                    </a>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                @if ($mode === 'day')
                                    <div class="grid grid-cols-1 gap-2">
                                @else
                                    <div class="grid min-w-[700px] grid-cols-7 gap-2">
                                @endif
                                    @if ($mode !== 'day')
                                        @foreach ($dayLabels as $dayLabel)
                                            <div class="px-2 py-1 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $dayLabel }}</div>
                                        @endforeach
                                    @endif

                                    @foreach ($calendarDays as $calendarDay)
                                        <div @class([
                                            'min-h-28 rounded-xl border p-2',
                                            'border-green-600 bg-green-50 ring-1 ring-green-600' => $calendarDay['date']->toDateString() === $selectedDate->toDateString(),
                                            'border-slate-200 bg-white' => $calendarDay['date']->toDateString() !== $selectedDate->toDateString(),
                                            'text-slate-400' => ! $calendarDay['inCurrentMonth'],
                                        ])>
                                            <div class="flex items-center justify-between gap-2">
                                                <a href="{{ route('mandor.jadwal.index', ['pertanian_id' => $selectedPertanian->id, 'mode' => $mode, 'tanggal' => $calendarDay['date']->toDateString(), 'status' => $status]) }}" class="text-sm font-semibold text-slate-800 hover:text-green-800">
                                                    {{ $calendarDay['date']->format('j') }}
                                                </a>
                                                @if ($calendarDay['items']->isNotEmpty())
                                                    <span class="inline-flex h-2 w-2 rounded-full bg-green-600" aria-label="{{ __('Ada agenda') }}"></span>
                                                @endif
                                            </div>

                                            <div class="mt-2 flex flex-col gap-1">
                                                @foreach ($calendarDay['items']->take($mode === 'month' ? 2 : 5) as $jadwal)
                                                    <a href="{{ route('mandor.jadwal.show', ['jadwal' => $jadwal, 'pertanian_id' => $selectedPertanian->id, 'mode' => $mode, 'tanggal' => $selectedDate->toDateString(), 'status' => $status]) }}" class="rounded-md bg-green-100 px-2 py-1 text-xs text-green-900 hover:bg-green-200">
                                                        <span class="block truncate">{{ $jadwal->tugas?->judul_tugas ?? '-' }}</span>
                                                        <span class="block truncate text-green-800">{{ $statusLabels[$jadwal->tugas?->status] ?? '-' }}</span>
                                                        <span class="block truncate text-green-800">
                                                            <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                                        </span>
                                                    </a>
                                                @endforeach
                                                @if ($calendarDay['items']->count() > ($mode === 'month' ? 2 : 5))
                                                    <span class="px-2 text-xs text-slate-500">{{ __('+ :count agenda lainnya', ['count' => $calendarDay['items']->count() - ($mode === 'month' ? 2 : 5)]) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <section aria-labelledby="selected-day-agenda" class="flex flex-col gap-4 border-t border-slate-100 pt-5">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <h3 id="selected-day-agenda" class="text-lg font-semibold text-slate-900">
                                        {{ __('Agenda :date', ['date' => $selectedDate->format('d M Y')]) }}
                                    </h3>
                                    <p class="text-sm text-slate-500">{{ __('Status agenda mengikuti status tugas terkait.') }}</p>
                                </div>

                                <div class="grid grid-cols-1 gap-3">
                                    @forelse ($agenda as $jadwal)
                                        <article class="rounded-xl border border-slate-200 p-4">
                                            <div class="flex flex-wrap items-start justify-between gap-3">
                                                <div>
                                                    <h4 class="font-semibold text-slate-900">{{ $jadwal->tugas?->judul_tugas ?? '-' }}</h4>
                                                    <p class="mt-1 text-sm text-slate-600">
                                                        {{ $jadwal->tanggal?->format('d M Y') }}
                                                        · <x-jadwal-waktu :mulai="$jadwal->waktu_mulai" :selesai="$jadwal->waktu_selesai" />
                                                    </p>
                                                </div>
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                                    {{ $statusLabels[$jadwal->tugas?->status] ?? '-' }}
                                                </span>
                                            </div>

                                            <dl class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                                                <div>
                                                    <dt class="text-slate-500">{{ __('Penanggung jawab') }}</dt>
                                                    <dd class="font-medium text-slate-800">{{ $jadwal->tugas?->ditugaskanKe?->name ?? '-' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-slate-500">{{ __('Lokasi pekerjaan') }}</dt>
                                                    <dd class="font-medium text-slate-800">{{ $jadwal->tugas?->budidaya?->tanaman?->pertanian?->lokasi ?: '-' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-slate-500">{{ __('Tanaman') }}</dt>
                                                    <dd class="font-medium text-slate-800">{{ $jadwal->tugas?->budidaya?->tanaman?->nama_tanaman ?? '-' }}</dd>
                                                </div>
                                            </dl>

                                            <div class="mt-4 flex flex-wrap gap-4 text-sm font-medium">
                                                <a href="{{ route('mandor.jadwal.show', ['jadwal' => $jadwal, 'pertanian_id' => $selectedPertanian->id, 'mode' => $mode, 'tanggal' => $selectedDate->toDateString(), 'status' => $status]) }}" class="text-green-700 hover:text-green-900">
                                                    {{ __('Detail agenda') }}
                                                </a>
                                                <a href="{{ route('mandor.tugas.show', $jadwal->tugas) }}" class="text-green-700 hover:text-green-900">
                                                    {{ __('Buka detail tugas') }}
                                                </a>
                                            </div>
                                        </article>
                                    @empty
                                        <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-600">
                                            {{ __('Tidak ada agenda pada tanggal yang dipilih untuk status ini.') }}
                                        </p>
                                    @endforelse
                                </div>
                            </section>
                        </div>
                    @elseif ($pertanians->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                            <p class="text-sm font-medium text-slate-800">{{ __('Belum ada pertanian dengan keanggotaan aktif.') }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ __('Jadwal hanya dapat dilihat pada pertanian dengan keanggotaan yang disetujui.') }}</p>
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                            <p class="text-sm font-medium text-slate-800">{{ __('Pilih pertanian untuk melihat jadwal.') }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ __('Jadwal dari beberapa pertanian tidak digabung.') }}</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
