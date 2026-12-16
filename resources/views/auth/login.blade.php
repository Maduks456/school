<x-layout theme="dark" title="Login">
    <main class="slop-content-layer slop-container slop-section slop-grid-bg">
        <section class="slop-card auth-card">
            <span class="slop-pill">M.A.D. Class</span>
            <h1 class="slop-h2">Welcome back</h1>
            <p class="slop-lead">Log in to view your school information.</p>

            @if ($errors->any())
                <div class="slop-alert auth-errors" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="slop-form">
                @csrf
                <label for="email">Email</label>
                <input class="slop-w-full"  id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>

                <label for="password">Password</label>
                <input class="slop-w-full" id="password" type="password" name="password" autocomplete="current-password" required>

                <button class="slop-btn slop-btn-primary" type="submit">Log in</button>
            </form>
        </section>
    </main>
</x-layout>
