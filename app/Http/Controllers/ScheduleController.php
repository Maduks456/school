<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $validated = $request->validate(['class_id' => ['nullable', 'integer', 'min:1']]);

        $query = Schedule::query()
            ->with(['userSubject.subject', 'userSubject.user', 'schoolClass'])
            ->orderBy('lesson_number');
        $classes = collect();
        $selectedClassId = null;

        if ($user->role === 'Teacher') {
            $query->whereHas('userSubject', function (Builder $query) use ($user): void {
                $query->where('user_id', $user->id);
            });
        } elseif ($user->role === 'Admin') {
            $schoolIds = $user->schools()->pluck('schools.id');
            $classesQuery = SchoolClass::query()
                ->with('school')
                ->orderBy('school_id')
                ->orderBy('class');

            if ($schoolIds->isNotEmpty()) {
                $query->whereIn('school_id', $schoolIds);
                $classesQuery->whereIn('school_id', $schoolIds);
            }

            $classes = $classesQuery->get();
            $selectedClassId = isset($validated['class_id']) ? (int) $validated['class_id'] : null;

            if ($selectedClassId !== null) {
                abort_if($classes->firstWhere('id', $selectedClassId) === null, 404);
                $query->where('school_class_id', $selectedClassId);
            }
        } else {
            $schoolClass = $user->classes()->first();

            if ($schoolClass === null) {
                $schedules = collect();

                return view('schedule', compact('schedules', 'classes', 'selectedClassId'));
            }

            $query->where('school_class_id', $schoolClass->id);
        }

        $schedules = $query->get()->groupBy('day');

        return view('schedule', compact('schedules', 'classes', 'selectedClassId'));
    }
}
