<x-layout theme="dark" :title="$title">
    <main class="slop-content-layer slop-container slop-section">
        <section class="slop-card auth-card">
            <h1 class="slop-h2">{{ $title }}</h1>

            @if (session('status'))
                <div class="slop-alert" role="status">{{ session('status') }}</div>
            @endif

            @if ($classes->isEmpty())
                <p class="slop-muted">You do not teach any scheduled classes.</p>
            @else
                <form action="{{ route($createRoute) }}" method="GET" class="slop-form">
                    <label for="class_id">Class</label>
                    <select class="slop-w-full" id="class_id" name="class_id" required>
                        <option value="">Choose a class</option>
                        @foreach ($classes as $classOption)
                            <option value="{{ $classOption->id }}" {{ $selectedClassId === $classOption->id ? 'selected' : '' }}>
                                {{ $classOption->class }} — {{ $classOption->school->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="slop-btn slop-btn-ghost" type="submit">Choose class</button>
                </form>
            @endif

            @if ($schoolClass !== null)
                <h2 class="slop-h3 slop-mt-2">Class {{ $schoolClass->class }}</h2>

                <form action="{{ route($storeRoute) }}" method="POST" class="slop-form">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $schoolClass->id }}">

                    <label for="student_id">Student</label>
                    <select class="slop-w-full" id="student_id" name="student_id" required>
                        <option value="">Choose a student</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" {{ (string) old('student_id') === (string) $student->id ? 'selected' : '' }}>
                                {{ $student->name }} {{ $student->surname }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="slop-muted">{{ $message }}</p>
                    @enderror

                    <label for="subject_id">Subject</label>
                    <select class="slop-w-full" id="subject_id" name="subject_id" required>
                        <option value="">Choose a subject</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ (string) old('subject_id') === (string) $subject->id ? 'selected' : '' }}>
                                {{ $subject->subject }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <p class="slop-muted">{{ $message }}</p>
                    @enderror

                    @if ($recordType === 'grade')
                        <label for="grade">Grade (1–10)</label>
                        <input class="slop-w-full" id="grade" name="grade" type="number" min="1" max="10" step="1" value="{{ old('grade') }}" required>
                        @error('grade')
                            <p class="slop-muted">{{ $message }}</p>
                        @enderror
                    @endif

                    <button class="slop-btn slop-btn-primary" type="submit">{{ $title }}</button>
                </form>
            @endif
        </section>
    </main>
</x-layout>
