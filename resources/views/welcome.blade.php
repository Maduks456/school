<x-layout theme="dark" title="M.A.D. Class">
    @guest
        <main class="slop-content-layer slop-container slop-section slop-grid-bg slop-center">
            <section class="slop-card welcome-card">
                <span class="slop-pill">School portal</span>
                <h1 class="slop-h1">Welcome to <span class="slop-text-gradient">M.A.D. Class</span></h1>
                <p class="slop-lead">Sign in to see your schedule and school information.</p>
                <a class="slop-btn slop-btn-primary slop-btn-lg" href="{{ route('login') }}">Log in</a>
            </section>
        </main>
    @endguest
    @auth
        <main class="slop-content-layer slop-container slop-section">
            <section class="slop-card welcome-card">
                <h1 class="slop-h2">Welcome, {{ auth()->user()->name }}</h1>
                <p class="slop-muted">Your school information is ready.</p>
                <a class="slop-btn slop-btn-primary" href="{{ route('schedule') }}">View schedule</a>
            </section>

            @if(auth()->user()->role === 'Student')
                <div class="slop-grid-2">
                    <section class="slop-card">
                        <h2 class="slop-h3">Your grades</h2>
                        @if(auth()->user()->grades->isEmpty())
                            <p class="slop-muted">There are no grades for you yet.</p>
                        @else
                            <ul>
                                @foreach(auth()->user()->grades as $grade)
                                    <li>{{ $grade->subject->subject }}: {{ $grade->grade }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                    <section class="slop-card">
                        <h2 class="slop-h3">Delays</h2>
                        @if(auth()->user()->delays->isEmpty())
                            <p class="slop-muted">You have no recorded delays.</p>
                        @else
                            <p class="slop-muted">Recorded delays: {{ auth()->user()->delays->count() }}</p>
                        @endif
                    </section>
                </div>
            @endif
        </main>
    @endauth 
</x-layout>
