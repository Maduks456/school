<x-layout>
    <h1>{{ $title }}</h1>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @if ($classes->isEmpty())
        <p>You do not teach any scheduled classes.</p>
    @else
        <form action="{{ route($createRoute) }}" method="GET">
            <label for="class_id">Class</label>
            <select id="class_id" name="class_id" required>
                <option value="">Choose a class</option>
                @foreach ($classes as $classOption)
                    <option value="{{ $classOption->id }}" {{ $selectedClassId === $classOption->id ? 'selected' : '' }}>
                        {{ $classOption->class }} — {{ $classOption->school->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Choose class</button>
        </form>
    @endif

    @if ($schoolClass !== null)
        <h2>Class {{ $schoolClass->class }}</h2>

        <form action="{{ route($storeRoute) }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $schoolClass->id }}">

            <label for="student_id">Student</label>
            <select id="student_id" name="student_id" required>
                <option value="">Choose a student</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" {{ (string) old('student_id') === (string) $student->id ? 'selected' : '' }}>
                        {{ $student->name }} {{ $student->surname }}
                    </option>
                @endforeach
            </select>
            @error('student_id')
                <p>{{ $message }}</p>
            @enderror

            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id" required>
                <option value="">Choose a subject</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ (string) old('subject_id') === (string) $subject->id ? 'selected' : '' }}>
                        {{ $subject->subject }}
                    </option>
                @endforeach
            </select>
            @error('subject_id')
                <p>{{ $message }}</p>
            @enderror

            @if ($recordType === 'grade')
                <label for="grade">Grade (1–10)</label>
                <input id="grade" name="grade" type="number" min="1" max="10" step="1" value="{{ old('grade') }}" required>
                @error('grade')
                    <p>{{ $message }}</p>
                @enderror
            @endif

            <button type="submit">{{ $title }}</button>
        </form>
    @endif
</x-layout>
