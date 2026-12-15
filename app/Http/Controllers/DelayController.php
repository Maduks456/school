<?php

namespace App\Http\Controllers;

use App\Models\Delay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DelayController extends TeacherRecordController
{
    public function create(Request $request): View
    {
        $teacher = $this->teacher($request);
        $formData = $this->formData($request, $teacher);

        return view('teacher-records.create', $formData + [
            'title' => 'Add a delay',
            'createRoute' => 'delays.create',
            'storeRoute' => 'delays.store',
            'recordType' => 'delay',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = $this->teacher($request);
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'min:1'],
            'student_id' => ['required', 'integer', 'exists:users,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
        ]);

        $this->ensureCanRecord($teacher, $validated);

        Delay::create([
            'user_id' => $validated['student_id'],
            'subject_id' => $validated['subject_id'],
        ]);

        return redirect()
            ->route('delays.create', ['class_id' => $validated['class_id']])
            ->with('status', 'Delay added.');
    }
}
