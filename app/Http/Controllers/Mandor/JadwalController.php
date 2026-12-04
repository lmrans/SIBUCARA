<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\JadwalPekerjaan;
use App\Models\Pertanian;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    /**
     * @return Collection<int, Pertanian>
     */
    private function pertaniansForMandor(Request $request): Collection
    {
        return $request->user()->keanggotaan()
            ->where('status', 'disetujui')
            ->with('pertanian:id,nama_pertanian')
            ->get()
            ->pluck('pertanian')
            ->filter(fn (mixed $pertanian): bool => $pertanian instanceof Pertanian)
            ->unique('id')
            ->sortBy('nama_pertanian')
            ->values();
    }

    /**
     * @param  Collection<int, Pertanian>  $pertanians
     */
    private function selectedPertanian(Collection $pertanians, ?int $pertanianId): ?Pertanian
    {
        if ($pertanianId !== null) {
            $pertanian = $pertanians->firstWhere('id', $pertanianId);

            abort_unless($pertanian instanceof Pertanian, 404);

            return $pertanian;
        }

        return $pertanians->count() === 1 ? $pertanians->first() : null;
    }

    /**
     * @return Collection<int, JadwalPekerjaan>
     */
    private function jadwalsForPeriod(
        Pertanian $pertanian,
        Carbon $calendarStart,
        Carbon $calendarEnd,
        ?string $status
    ): Collection {
        return JadwalPekerjaan::query()
            ->when(
                $calendarStart->isSameDay($calendarEnd),
                fn (Builder $query) => $query->whereDate('tanggal', $calendarStart->toDateString()),
                fn (Builder $query) => $query->whereBetween('tanggal', [
                    $calendarStart->toDateString(),
                    $calendarEnd->toDateString(),
                ])
            )
            ->whereHas('tugas.budidaya.tanaman', fn (Builder $query) => $query
                ->where('pertanian_id', $pertanian->id))
            ->when($status !== null, fn (Builder $query) => $query->whereHas('tugas', fn (Builder $query) => $query
                ->where('status', $status)))
            ->with([
                'tugas:id,budidaya_id,ditugaskan_ke,judul_tugas,status',
                'tugas.ditugaskanKe:id,name',
                'tugas.budidaya:id,tanaman_id,nama_kegiatan',
                'tugas.budidaya.tanaman:id,pertanian_id,nama_tanaman',
                'tugas.budidaya.tanaman.pertanian:id,nama_pertanian,lokasi',
            ])
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->orderBy('id')
            ->get();
    }

    private function abortIfTidakDikelola(Request $request, JadwalPekerjaan $jadwal): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertaniansForMandor($request)->contains(
                'id',
                $jadwal->tugas?->budidaya?->tanaman?->pertanian_id
            ),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $filters = $request->validate([
            'pertanian_id' => ['nullable', 'integer'],
            'mode' => ['nullable', Rule::in(['day', 'week', 'month'])],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', Rule::in(array_keys(Tugas::STATUSES))],
        ]);
        $pertanians = $this->pertaniansForMandor($request);
        $selectedPertanian = $this->selectedPertanian(
            $pertanians,
            isset($filters['pertanian_id']) ? (int) $filters['pertanian_id'] : null
        );
        $mode = $filters['mode'] ?? 'month';
        $status = $filters['status'] ?? null;
        $selectedDate = Carbon::parse($filters['tanggal'] ?? today()->toDateString())->startOfDay();

        [$periodStart, $periodEnd] = match ($mode) {
            'day' => [$selectedDate->copy()->startOfDay(), $selectedDate->copy()->endOfDay()],
            'week' => [
                $selectedDate->copy()->startOfWeek(Carbon::MONDAY),
                $selectedDate->copy()->endOfWeek(Carbon::SUNDAY),
            ],
            default => [
                $selectedDate->copy()->startOfMonth(),
                $selectedDate->copy()->endOfMonth(),
            ],
        };
        $calendarStart = $mode === 'month'
            ? $periodStart->copy()->startOfWeek(Carbon::MONDAY)
            : $periodStart->copy();
        $calendarEnd = $mode === 'month'
            ? $periodEnd->copy()->endOfWeek(Carbon::SUNDAY)
            : $periodEnd->copy();
        $jadwals = $selectedPertanian
            ? $this->jadwalsForPeriod($selectedPertanian, $calendarStart, $calendarEnd, $status)
            : collect();
        $jadwalsPerTanggal = $jadwals->groupBy(fn (JadwalPekerjaan $jadwal): string => $jadwal->tanggal->toDateString());
        $calendarDays = collect();
        $day = $calendarStart->copy();

        while ($day->lessThanOrEqualTo($calendarEnd)) {
            $calendarDays->push([
                'date' => $day->copy(),
                'items' => $jadwalsPerTanggal->get($day->toDateString(), collect()),
                'inCurrentMonth' => $mode !== 'month'
                    || ($day->month === $selectedDate->month && $day->year === $selectedDate->year),
            ]);
            $day->addDay();
        }

        $agenda = $jadwalsPerTanggal->get($selectedDate->toDateString(), collect());
        $previousDate = match ($mode) {
            'day' => $selectedDate->copy()->subDay(),
            'week' => $selectedDate->copy()->subWeek(),
            default => $selectedDate->copy()->startOfMonth()->subMonth(),
        };
        $nextDate = match ($mode) {
            'day' => $selectedDate->copy()->addDay(),
            'week' => $selectedDate->copy()->addWeek(),
            default => $selectedDate->copy()->startOfMonth()->addMonth(),
        };
        $periodLabel = match ($mode) {
            'day' => $selectedDate->format('d M Y'),
            'week' => $periodStart->format('d M').' - '.$periodEnd->format('d M Y'),
            default => $selectedDate->format('F Y'),
        };

        return view('mandor.jadwal.index', [
            'pertanians' => $pertanians,
            'selectedPertanian' => $selectedPertanian,
            'mode' => $mode,
            'status' => $status,
            'selectedDate' => $selectedDate,
            'previousDate' => $previousDate->toDateString(),
            'nextDate' => $nextDate->toDateString(),
            'periodLabel' => $periodLabel,
            'calendarDays' => $calendarDays,
            'agenda' => $agenda,
            'statusLabels' => Tugas::STATUSES,
            'dayLabels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        ]);
    }

    public function show(Request $request, JadwalPekerjaan $jadwal): View
    {
        $this->abortIfTidakDikelola($request, $jadwal);
        $jadwal->load([
            'tugas:id,budidaya_id,ditugaskan_ke,judul_tugas,deskripsi,status',
            'tugas.ditugaskanKe:id,name',
            'tugas.budidaya:id,tanaman_id,nama_kegiatan',
            'tugas.budidaya.tanaman:id,pertanian_id,nama_tanaman',
            'tugas.budidaya.tanaman.pertanian:id,nama_pertanian,lokasi',
        ]);

        return view('mandor.jadwal.show', [
            'jadwal' => $jadwal,
            'pertanian' => $jadwal->tugas?->budidaya?->tanaman?->pertanian,
            'statusLabels' => Tugas::STATUSES,
        ]);
    }
}
