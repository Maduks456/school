@props(['slopstrap' => false])

<header>
    @guest
    <div ></div>
    @endguest
    @auth
        <nav class="site-nav">
            <div>
                <p>
                   User: {{Auth::user()->name}} {{Auth::user()->surname}}
                </p>
                <p>
                    School: {{Auth::user()->schools->first()?->name}}
                </p>
                @if(Auth::user()->role == "Student")
                    <p>
                        Class: {{ auth()->user()->classes->first()?->getAttribute('class') }}
                    </p>
                @endif
            </div>
            <div>
                <a href="/">
                    <button class="{{ $slopstrap ? 'slop-btn slop-btn-ghost slop-btn-sm' : '' }}">
                        Start page
                    </button>
                </a>
            </div>
            <div>
                <a href="/schedule">
                    <button class="{{ $slopstrap ? 'slop-btn slop-btn-ghost slop-btn-sm' : '' }}">
                        Schedule
                    </button>
                </a>
            </div>
            @if(Auth::user()->role == "Teacher")
                <div>
                    <a href="/grade">
                        <button class="{{ $slopstrap ? 'slop-btn slop-btn-ghost slop-btn-sm' : '' }}">
                            Grading menu
                        </button>
                    </a>
                </div>
                <div>
                    <a href="/delay">
                        <button class="{{ $slopstrap ? 'slop-btn slop-btn-ghost slop-btn-sm' : '' }}">
                            Delay menu
                        </button>
                    </a>
                </div>
            @endif
            <div>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="{{ $slopstrap ? 'slop-btn slop-btn-ghost slop-btn-sm' : '' }}" type="submit">Logout</button>
                </form>
            </div>
        </nav>
    @endauth
</header>
