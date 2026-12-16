<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

abstract class TeacherRecordController extends Controller
{
    /**
     * @return array{classes: \Illuminate\Database\Eloquent\Collection<int, SchoolClass>, selectedClassId: ?int, schoolClass: ?SchoolClass, students: \Illuminate\Database\Eloquent\Collection<int, User>, subjects: Collection<int, Subject>}
     */
    protected function getTeacherFormOptions(Request $request, User $teacher): array
    {
        $filters = $request->validate(['class_id' => ['nullable', 'integer', 'min:1']]);
        $classes = SchoolClass::query()
            ->with('school')
            ->whereHas('schedules.userSubject', function (Builder $query) use ($teacher): void {
                $query->where('user_id', $teacher->id);
            })
            ->orderBy('school_id')
            ->orderBy('class')
            ->get();
        $selectedClassId = isset($filters['class_id']) ? (int) $filters['class_id'] : null;
        $schoolClass = $selectedClassId === null ? null : $classes->firstWhere('id', $selectedClassId);

        abort_if($selectedClassId !== null && $schoolClass === null, 404);

        $students = $schoolClass === null
            ? collect()
            : $schoolClass->users()->where('role', 'Student')->orderBy('name')->orderBy('surname')->get();
        $subjects = $schoolClass === null
            ? collect()
            : Schedule::query()
                ->where('school_class_id', $schoolClass->id)
                ->whereHas('userSubject', function (Builder $query) use ($teacher): void {
                    $query->where('user_id', $teacher->id);
                })
                ->with('userSubject.subject')
                ->get()
                ->pluck('userSubject.subject')
                ->unique('id')
                ->sortBy('subject')
                ->values();

        return compact('classes', 'selectedClassId', 'schoolClass', 'students', 'subjects');
    }

    /**
     * @param  array{class_id: int|string, student_id: int|string, subject_id: int|string}  $validated
     */
    protected function authorizeRecord(User $teacher, array $validated): void
    {
        $studentBelongsToClass = User::query()
            ->whereKey($validated['student_id'])
            ->where('role', 'Student')
            ->whereHas('classes', function (Builder $query) use ($validated): void {
                $query->where('school_classes.id', $validated['class_id']);
            })
            ->exists();
        $teacherTeachesSubjectInClass = Schedule::query()
            ->where('school_class_id', $validated['class_id'])
            ->whereHas('userSubject', function (Builder $query) use ($teacher, $validated): void {
                $query->where('user_id', $teacher->id)
                    ->where('subject_id', $validated['subject_id']);
            })
            ->exists();

        abort_unless($studentBelongsToClass && $teacherTeachesSubjectInClass, 404);
    }

    protected function requireTeacher(Request $request): User
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->role === 'Teacher', 403);

        return $user;
    }
}
