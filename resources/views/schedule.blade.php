<x-layout theme="light" title="Schedule">
    <main class="light-main schedule-main">
        <h1>Schedule</h1>

        @if(Auth::user()->role === 'Admin')
            <form action="{{ route('schedule') }}" method="GET" class="light-filter">
                <label for="class_id">Select class</label>
                <select id="class_id" name="class_id">
                    <option value="">All classes</option>
                    @foreach($classes as $schoolClass)
                        <option value="{{ $schoolClass->id }}" {{ $selectedClassId === $schoolClass->id ? 'selected' : '' }}>
                            {{ $schoolClass->class }} — {{ $schoolClass->school->name }}
                        </option>
                    @endforeach
                </select>
                <button class="light-button" type="submit">Show schedule</button>
            </form>
        @endif

        @if($schedules->isEmpty())
            <p class="light-card">No lessons are scheduled.</p>
        @else
            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                @if($schedules->has($day))
                    <section class="light-card schedule-day">
                        <h2>{{ $day }}</h2>
                        <div class="schedule-lessons">
                            @foreach ($schedules->get($day) as $lesson)
                                <p class="schedule-lesson">
                                    @if(Auth::user()->role === 'Teacher' || Auth::user()->role === 'Admin')
                                        <span>Class {{ $lesson->schoolClass->class }}</span>
                                    @endif
                                    <span>Period {{ $lesson->lesson_number }}</span>
                                    <strong>{{ $lesson->userSubject->subject->subject }}</strong>
                                    <span>{{ $lesson->userSubject->user->name }} {{ $lesson->userSubject->user->surname }}</span>
                                </p>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
    </main>
</x-layout>
