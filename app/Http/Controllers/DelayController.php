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
        $teacher = $this->requireTeacher($request);
        $formOptions = $this->getTeacherFormOptions($request, $teacher);

        return view('teacher-records.create', $formOptions + [
            'title' => 'Add a delay',
            'createRoute' => 'delays.create',
            'storeRoute' => 'delays.store',
            'recordType' => 'delay',
        ]);
    }
    public function store(Request $request): RedirectResponse
    {
        $teacher = $this->requireTeacher($request);

        $data = $request->validate([
            'class_id' => 'required|integer|min:1',
            'student_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $this->authorizeRecord($teacher, $data);

        Delay::create([
            'user_id' => $data['student_id'],
            'subject_id' => $data['subject_id'],
        ]);

        return redirect()->route('delays.create', [
            'class_id' => $data['class_id']
        ])->with('status', 'Delay added.');
    }
}
