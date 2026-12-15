<x-layout>
    @guest
        <h1>Hey You should Login</h1>
        <div>
            <a href="/login">
                <button>Login</button>
            </a>
        </div>
    @endguest
    @auth
        <h1>You log in</h1>
        @if(auth()->user()->role == "Student")
            <div>
                <div>
                    @if(auth()->user()->grades->isEmpty())
                        <p>There isn't any grades for you</p>
                    @else
                        @foreach(auth()->user()->grades as $grade)
                            {{$grade->grade}}
                            {{$grade->subject->subject}}
                        @endforeach
                    @endif
                </div>
            </div>
            <div>
                <div>
                    @if(auth()->user()->delays->isEmpty())
                        <p>You havent missed a lesson WOOOOO!</p>
                    @else
                        Missed classes: {{auth()->user()->delays->count()}}
                    @endif
                </div>
            </div>
        @endif
    @endauth 
</x-layout>