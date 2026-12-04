<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class JadwalControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: Pertanian, 1: Tanaman, 2: KegiatanBudidaya, 3: User}
     */
    private function pertanianUntukMandor(User $mandor, string $nama, string $lokasi): array
    {
        $pertanian = Pertanian::factory()->create([
            'nama_pertanian' => $nama,
            'lokasi' => $lokasi,
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $pekerja = User::factory()->pekerja()->create(['name' => $nama.' Worker']);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => $nama.' Crop',
        ]);
        $kegiatan = KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => $nama.' Activity',
        ]);

        return [$pertanian, $tanaman, $kegiatan, $pekerja];
    }

    private function tugasUntuk(KegiatanBudidaya $kegiatan, User $mandor, User $pekerja, string $judul, string $status): Tugas
    {
        return Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $judul,
            'status' => $status,
        ]);
    }

    public function test_daily_agenda_only_displays_scheduled_tasks_from_selected_farm(): void
    {
        $mandor = User::factory()->mandor()->create();
        [$pertanian, , $kegiatan, $pekerja] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $task = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Scheduled task on farm one', 'berlangsung');
        $schedule = JadwalPekerjaan::factory()->create([
            'tugas_id' => $task->id,
            'tanggal' => '2020-06-10',
            'waktu_mulai' => '08:30:00',
            'waktu_selesai' => null,
        ]);
        $unscheduledTask = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Task without schedule', 'terjadwal');

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index', [
            'pertanian_id' => $pertanian->id,
            'mode' => 'day',
            'tanggal' => '2020-06-10',
        ]));

        $response
            ->assertOk()
            ->assertSee($task->judul_tugas)
            ->assertDontSee($unscheduledTask->judul_tugas)
            ->assertViewHas('agenda', fn (Collection $agenda): bool => $agenda->count() === 1
                && $agenda->first()->is($schedule));
    }

    public function test_calendar_displays_complete_partial_and_unspecified_schedule_times(): void
    {
        $mandor = User::factory()->mandor()->create();
        [$pertanian, , $kegiatan, $pekerja] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $scheduleCases = [
            ['Task without a time', null, null],
            ['Task with a start time', '08:30:00', null],
            ['Task with an end time', null, '10:00:00'],
            ['Task with a time range', '11:00:00', '12:30:00'],
        ];

        foreach ($scheduleCases as [$title, $start, $end]) {
            $task = $this->tugasUntuk($kegiatan, $mandor, $pekerja, $title, 'terjadwal');
            JadwalPekerjaan::factory()->create([
                'tugas_id' => $task->id,
                'tanggal' => '2026-11-20',
                'waktu_mulai' => $start,
                'waktu_selesai' => $end,
            ]);
        }

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index', [
            'pertanian_id' => $pertanian->id,
            'mode' => 'day',
            'tanggal' => '2026-11-20',
        ]));

        $response
            ->assertOk()
            ->assertSee('Waktu belum ditentukan')
            ->assertSee('Mulai 08:30')
            ->assertSee('Selesai 10:00')
            ->assertSee('11:00 - 12:30')
            ->assertDontSee('- 10:00');
    }

    public function test_daily_agenda_includes_tasks_from_selected_farm_and_excludes_other_farms(): void
    {
        $mandor = User::factory()->mandor()->create();
        [$pertanian, , $kegiatan, $pekerja] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        [, , $kegiatanLain, $pekerjaLain] = $this->pertanianUntukMandor($mandor, 'Farm Two', 'Field South');
        $task = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Irrigation in selected farm', 'berlangsung');
        $otherTask = $this->tugasUntuk($kegiatanLain, $mandor, $pekerjaLain, 'Irrigation in other farm', 'berlangsung');
        $schedule = JadwalPekerjaan::factory()->create([
            'tugas_id' => $task->id,
            'tanggal' => '2020-06-10',
        ]);
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $otherTask->id,
            'tanggal' => '2020-06-10',
        ]);
        $unscheduledTask = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Task without schedule', 'terjadwal');

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index', [
            'pertanian_id' => $pertanian->id,
            'mode' => 'day',
            'tanggal' => '2020-06-10',
        ]));

        $response
            ->assertOk()
            ->assertSee($task->judul_tugas)
            ->assertDontSee($otherTask->judul_tugas)
            ->assertDontSee($unscheduledTask->judul_tugas)
            ->assertViewHas('agenda', fn (Collection $agenda): bool => $agenda->count() === 1
                && $agenda->first()->is($schedule));
    }

    public function test_week_calendar_filters_by_task_status_and_includes_past_dates(): void
    {
        $mandor = User::factory()->mandor()->create();
        [$pertanian, , $kegiatan, $pekerja] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $completedTask = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Completed field work', 'selesai');
        $activeTask = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Active field work', 'berlangsung');
        $completedSchedule = JadwalPekerjaan::factory()->create([
            'tugas_id' => $completedTask->id,
            'tanggal' => '2020-06-10',
        ]);
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $activeTask->id,
            'tanggal' => '2020-06-11',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index', [
            'pertanian_id' => $pertanian->id,
            'mode' => 'week',
            'status' => 'selesai',
            'tanggal' => '2020-06-10',
        ]));

        $response
            ->assertOk()
            ->assertSee($completedTask->judul_tugas)
            ->assertDontSee($activeTask->judul_tugas)
            ->assertViewHas('calendarDays', fn (Collection $days): bool => $days->count() === 7)
            ->assertViewHas('agenda', fn (Collection $agenda): bool => $agenda->count() === 1
                && $agenda->first()->is($completedSchedule));
    }

    public function test_month_calendar_marks_scheduled_days_and_renders_full_calendar_grid(): void
    {
        $mandor = User::factory()->mandor()->create();
        [$pertanian, , $kegiatan, $pekerja] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $task = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Late November task', 'terjadwal');
        $schedule = JadwalPekerjaan::factory()->create([
            'tugas_id' => $task->id,
            'tanggal' => '2026-11-30',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index', [
            'pertanian_id' => $pertanian->id,
            'mode' => 'month',
            'tanggal' => '2026-11-15',
        ]));

        $response
            ->assertOk()
            ->assertSee($task->judul_tugas)
            ->assertViewHas('calendarDays', fn (Collection $days): bool => $days->count() === 42
                && $days->first()['date']->toDateString() === '2026-10-26'
                && $days->last()['date']->toDateString() === '2026-12-06'
                && $days->contains(fn (array $day): bool => $day['items']->contains('id', $schedule->id)));
    }

    public function test_detail_displays_task_worker_location_plant_and_current_status(): void
    {
        $mandor = User::factory()->mandor()->create();
        [$pertanian, $tanaman, $kegiatan, $pekerja] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $task = $this->tugasUntuk($kegiatan, $mandor, $pekerja, 'Inspect crop rows', 'selesai');
        $schedule = JadwalPekerjaan::factory()->create([
            'tugas_id' => $task->id,
            'tanggal' => '2020-06-10',
            'waktu_mulai' => '08:30:00',
            'waktu_selesai' => null,
            'keterangan' => 'Inspection note',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.show', $schedule));

        $response
            ->assertOk()
            ->assertSee($task->judul_tugas)
            ->assertSee($pekerja->name)
            ->assertSee($pertanian->lokasi)
            ->assertSee($tanaman->nama_tanaman)
            ->assertSee('Selesai')
            ->assertSee('08:30')
            ->assertSee('Inspection note');
    }

    public function test_index_requires_a_farm_selection_when_mandor_has_multiple_memberships(): void
    {
        $mandor = User::factory()->mandor()->create();
        [, , $firstActivity, $firstWorker] = $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $task = $this->tugasUntuk($firstActivity, $mandor, $firstWorker, 'Task in first farm', 'terjadwal');
        JadwalPekerjaan::factory()->create(['tugas_id' => $task->id, 'tanggal' => '2020-06-10']);
        $this->pertanianUntukMandor($mandor, 'Farm Two', 'Field South');

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index'));

        $response
            ->assertOk()
            ->assertSee('Pilih pertanian untuk melihat jadwal.')
            ->assertDontSee($task->judul_tugas);
    }

    public function test_index_returns_not_found_for_unapproved_farm_selection(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.index', [
            'pertanian_id' => $pertanianLain->id,
        ]));

        $response->assertNotFound();
    }

    public function test_detail_returns_not_found_for_schedule_outside_active_membership(): void
    {
        $mandor = User::factory()->mandor()->create();
        $this->pertanianUntukMandor($mandor, 'Farm One', 'Field North');
        $otherMandor = User::factory()->mandor()->create();
        [, , $activity, $worker] = $this->pertanianUntukMandor($otherMandor, 'Farm Two', 'Field South');
        $task = $this->tugasUntuk($activity, $otherMandor, $worker, 'Private schedule', 'terjadwal');
        $schedule = JadwalPekerjaan::factory()->create(['tugas_id' => $task->id]);

        $response = $this->actingAs($mandor)->get(route('mandor.jadwal.show', $schedule));

        $response->assertNotFound();
    }

    public function test_non_mandor_cannot_open_schedule_calendar(): void
    {
        $pekerja = User::factory()->pekerja()->create();

        $response = $this->actingAs($pekerja)->get(route('mandor.jadwal.index'));

        $response->assertForbidden();
    }

    public function test_mandor_schedule_routes_are_read_only(): void
    {
        $this->assertTrue(Route::has('mandor.jadwal.index'));
        $this->assertTrue(Route::has('mandor.jadwal.show'));

        foreach ([
            'mandor.jadwal.create',
            'mandor.jadwal.store',
            'mandor.jadwal.edit',
            'mandor.jadwal.update',
            'mandor.jadwal.destroy',
        ] as $routeName) {
            $this->assertFalse(Route::has($routeName), $routeName.' must not be available.');
        }
    }
}
