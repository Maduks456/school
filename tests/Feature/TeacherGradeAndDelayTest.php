<?php

namespace Tests\Feature;

use App\Models\Delay;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class TeacherGradeAndDelayTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_teacher_can_add_grade_for_student_in_taught_class(): void
    {
        $this->seed();

        $teacher = User::where('email', 'D_Brown@gmail.com')->firstOrFail();
        $student = User::where('email', 'xxTommyx@gmail.com')->firstOrFail();
        $mathematics = Subject::where('subject', 'Mathematics')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();

        $response = $this->actingAs($teacher)->post(route('grades.store'), [
            'class_id' => $schoolClass->id,
            'student_id' => $student->id,
            'subject_id' => $mathematics->id,
            'grade' => 8,
        ]);

        $response->assertRedirect(route('grades.create', ['class_id' => $schoolClass->id]));
        $this->assertDatabaseHas('grades', [
            'user_id' => $student->id,
            'subject_id' => $mathematics->id,
            'grade' => 8,
        ]);
    }

    public function test_teacher_can_add_delay_for_student_in_taught_class(): void
    {
        $this->seed();

        $teacher = User::where('email', 'D_Brown@gmail.com')->firstOrFail();
        $student = User::where('email', 'xxTommyx@gmail.com')->firstOrFail();
        $physics = Subject::where('subject', 'Physics')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();

        $response = $this->actingAs($teacher)->post(route('delays.store'), [
            'class_id' => $schoolClass->id,
            'student_id' => $student->id,
            'subject_id' => $physics->id,
        ]);

        $response->assertRedirect(route('delays.create', ['class_id' => $schoolClass->id]));
        $this->assertDatabaseHas('delays', [
            'user_id' => $student->id,
            'subject_id' => $physics->id,
        ]);
    }

    public function test_teacher_only_sees_classes_and_subjects_they_teach(): void
    {
        $this->seed();

        $teacher = User::where('email', 'D_Brown@gmail.com')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();

        $this->actingAs($teacher)
            ->get(route('grades.create', ['class_id' => $schoolClass->id]))
            ->assertOk()
            ->assertSee('slopstrap/slopstrap.css')
            ->assertSee('class="slop-card auth-card"', false)
            ->assertViewHas('classes', function (Collection $classes): bool {
                return $classes->pluck('class')->all() === ['10A'];
            })
            ->assertViewHas('subjects', function (Collection $subjects): bool {
                return $subjects->pluck('subject')->sort()->values()->all() === ['Mathematics', 'Physics'];
            });
    }

    public function test_teacher_cannot_add_grade_for_a_subject_they_do_not_teach_in_the_class(): void
    {
        $this->seed();

        $teacher = User::where('email', 'D_Brown@gmail.com')->firstOrFail();
        $student = User::where('email', 'xxTommyx@gmail.com')->firstOrFail();
        $chemistry = Subject::where('subject', 'Chemistry')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();
        $gradeCount = Grade::count();

        $this->actingAs($teacher)
            ->post(route('grades.store'), [
                'class_id' => $schoolClass->id,
                'student_id' => $student->id,
                'subject_id' => $chemistry->id,
                'grade' => 8,
            ])
            ->assertNotFound();

        $this->assertSame($gradeCount, Grade::count());
    }

    public function test_teacher_cannot_add_grade_for_a_student_outside_the_class(): void
    {
        $this->seed();

        $teacher = User::where('email', 'D_Brown@gmail.com')->firstOrFail();
        $student = User::where('email', 'K_Abols@gmail.com')->firstOrFail();
        $mathematics = Subject::where('subject', 'Mathematics')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();
        $gradeCount = Grade::count();

        $this->actingAs($teacher)
            ->post(route('grades.store'), [
                'class_id' => $schoolClass->id,
                'student_id' => $student->id,
                'subject_id' => $mathematics->id,
                'grade' => 8,
            ])
            ->assertNotFound();

        $this->assertSame($gradeCount, Grade::count());
    }

    public function test_grade_must_be_between_one_and_ten(): void
    {
        $this->seed();

        $teacher = User::where('email', 'D_Brown@gmail.com')->firstOrFail();
        $student = User::where('email', 'xxTommyx@gmail.com')->firstOrFail();
        $mathematics = Subject::where('subject', 'Mathematics')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();
        $gradeCount = Grade::count();

        $this->actingAs($teacher)
            ->post(route('grades.store'), [
                'class_id' => $schoolClass->id,
                'student_id' => $student->id,
                'subject_id' => $mathematics->id,
                'grade' => 11,
            ])
            ->assertSessionHasErrors(['grade']);

        $this->assertSame($gradeCount, Grade::count());
    }

    public function test_non_teacher_cannot_add_grades_or_delays(): void
    {
        $this->seed();

        $admin = User::where('email', 'A_Ozola@gmail.com')->firstOrFail();
        $student = User::where('email', 'xxTommyx@gmail.com')->firstOrFail();
        $mathematics = Subject::where('subject', 'Mathematics')->firstOrFail();
        $schoolClass = SchoolClass::where('class', '10A')->firstOrFail();
        $gradeCount = Grade::count();
        $delayCount = Delay::count();

        $this->actingAs($admin)
            ->get(route('grades.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('delays.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('grades.store'), [
                'class_id' => $schoolClass->id,
                'student_id' => $student->id,
                'subject_id' => $mathematics->id,
                'grade' => 8,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('delays.store'), [
                'class_id' => $schoolClass->id,
                'student_id' => $student->id,
                'subject_id' => $mathematics->id,
            ])
            ->assertForbidden();

        $this->assertSame($gradeCount, Grade::count());
        $this->assertSame($delayCount, Delay::count());
    }
}
