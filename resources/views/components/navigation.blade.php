<header>
    @guest
    @endguest
    @auth
        <nav>
            <div>
                <p>
                   User: {{Auth::user()->name}} {{Auth::user()->surname}}
                </p>
                <p>
                    School: {{Auth::user()->schools->first()?->name}}
                </p>
                <p>
                    Class: {{ auth()->user()->classes->first()?->getAttribute('class') }}
                </p>
            </div>
            <div>
                <a href="/">
                    <button>
                        Start page
                    </button>
                </a>
            </div>
            <div>
                <a href="/schedule">
                    <button>
                        Schedule
                    </button>
                </a>
            </div>
            @if(Auth::user()->role == "Teacher")
                <div>
                    <a href="/grade">
                        <button>
                            Grading menu
                        </button>
                    </a>
                </div>
                <div>
                    <a href="/delay">
                        <button>
                            Delay menu
                        </button>
                    </a>
                </div>
            @endif
            <div>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </nav>
    @endauth
</header>
