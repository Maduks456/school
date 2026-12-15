<x-layout>
    @if(Auth::user()->role === 'Admin')
        <form action="{{ route('schedule') }}" method="GET">
            <label for="class_id">Select class:</label>
            <select id="class_id" name="class_id">
                <option value="">All classes</option>
                @foreach($classes as $schoolClass)
                    <option value="{{ $schoolClass->id }}" {{ $selectedClassId === $schoolClass->id ? 'selected' : '' }}>
                        {{ $schoolClass->class }} — {{ $schoolClass->school->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Show schedule</button>
        </form>
    @endif

    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
        @if($schedules->has($day))
            <h2>{{$day}}</h2>
            @foreach ($schedules->get($day) as $lesson)
                <p>
                    @if(Auth::user()->role == "Teacher" OR Auth::user()->role == "Admin")
                        Class {{ $lesson->schoolClass->class }} —
                    @endif
                    Period {{ $lesson->lesson_number }} —
                    {{ $lesson->userSubject->subject->subject }}
                    ({{ $lesson->userSubject->user->name }} {{ $lesson->userSubject->user->surname }})
                </p>
            @endforeach
        @endif
    @endforeach
</x-layout>
