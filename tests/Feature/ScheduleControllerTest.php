<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class ScheduleControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_sees_schedules_for_all_classes_in_their_school(): void
    {
        $this->seed();

        $admin = User::where('email', 'A_Ozola@gmail.com')->firstOrFail();
        $expectedClassIds = SchoolClass::whereHas('school', function (Builder $query): void {
            $query->where('name', 'Riga Secondary School No. 1');
        })->pluck('id')->sort()->values()->all();

        $response = $this->actingAs($admin)->get(route('schedule'));

        $response->assertOk();
        $response->assertSee('class="light-page"', false);
        $response->assertDontSee('slopstrap/slopstrap.css');
        $response->assertSee('Dave Brown');
        $response->assertSee('Linda Kalnina');
        $response->assertViewHas('classes', function (Collection $classes) use ($expectedClassIds): bool {
            return $classes->pluck('id')->sort()->values()->all() === $expectedClassIds;
        });
        $response->assertViewHas('schedules', function (Collection $schedules) use ($expectedClassIds): bool {
            return $schedules->flatten(1)->pluck('school_class_id')->unique()->sort()->values()->all() === $expectedClassIds;
        });
    }

    public function test_admin_can_filter_schedule_to_one_class(): void
    {
        $this->seed();

        $admin = User::where('email', 'A_Ozola@gmail.com')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10B')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('schedule', ['class_id' => $schoolClass->id]));

        $response->assertOk();
        $response->assertSee('Linda Kalnina');
        $response->assertDontSee('Dave Brown');
        $response->assertViewHas('selectedClassId', $schoolClass->id);
        $response->assertViewHas('schedules', function (Collection $schedules) use ($schoolClass): bool {
            return $schedules->flatten(1)->every(
                fn (Schedule $schedule): bool => $schedule->school_class_id === $schoolClass->id,
            );
        });
    }

    public function test_admin_cannot_filter_schedule_to_another_school(): void
    {
        $this->seed();

        $admin = User::where('email', 'A_Ozola@gmail.com')->firstOrFail();
        $otherSchoolClass = SchoolClass::where('class', '11A')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('schedule', ['class_id' => $otherSchoolClass->id]))
            ->assertNotFound();
    }
}
