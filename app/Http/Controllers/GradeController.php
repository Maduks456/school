<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends TeacherRecordController
{
    public function create(Request $request): View
    {
        $teacher = $this->requireTeacher($request);
        $formOptions = $this->getTeacherFormOptions($request, $teacher);

        return view('teacher-records.create', $formOptions + [
            'title' => 'Add a grade',
            'createRoute' => 'grades.create',
            'storeRoute' => 'grades.store',
            'recordType' => 'grade',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = $this->requireTeacher($request);
        $validated = $request->validate([
            'class_id' => 'required|integer|min:1',
            'student_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|integer|min:1|max:10',
        ]);

        $this->authorizeRecord($teacher, $validated);

        Grade::create([
            'grade' => $validated['grade'],
            'user_id' => $validated['student_id'],
            'subject_id' => $validated['subject_id'],
        ]);

        return redirect()
            ->route('grades.create', ['class_id' => $validated['class_id']])
            ->with('status', 'Grade added.');
    }
}
