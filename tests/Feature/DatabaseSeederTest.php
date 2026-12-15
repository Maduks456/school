<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeded_schedules_are_assigned_and_numbered_per_class_and_day(): void
    {
        $this->seed();

        $schedules = Schedule::with('userSubject')->get();
        $schoolClasses = SchoolClass::all();
        $tommy = User::where('name', 'Tommy')->where('surname', 'Grass')->firstOrFail();
        $tommyClass = $tommy->classes()->firstOrFail();
        $class10A = SchoolClass::where('class', '10A')->firstOrFail();

        $this->assertCount(4, $schoolClasses);
        $this->assertCount(50, $schedules);

        $tommySchedules = $schedules->where('school_class_id', $tommyClass->id);
        $this->assertCount(20, $tommySchedules);

        $class10ATeacherIds = $schedules
            ->where('school_class_id', $class10A->id)
            ->map(fn (Schedule $schedule): int => (int) $schedule->userSubject->user_id)
            ->unique();

        $this->assertCount(2, $class10ATeacherIds);

        foreach ($schoolClasses as $schoolClass) {
            $classSchedules = $schedules->where('school_class_id', $schoolClass->id);
            $periodsPerDay = $schoolClass->class === '10A' ? 4 : 2;

            $this->assertCount($periodsPerDay * 5, $classSchedules);

            foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day) {
                $lessons = $classSchedules->where('day', $day);

                $this->assertCount($periodsPerDay, $lessons);
                $this->assertSame(
                    range(1, $periodsPerDay),
                    $lessons->sortBy('lesson_number')->pluck('lesson_number')->values()->all(),
                );
            }
        }

        $teacherTimeSlots = $schedules->groupBy(fn (Schedule $schedule): string => implode('|', [
            $schedule->day,
            (string) $schedule->lesson_number,
            (string) $schedule->userSubject->user_id,
        ]));

        foreach ($teacherTimeSlots as $assignments) {
            $this->assertCount(1, $assignments);
        }
    }
}
