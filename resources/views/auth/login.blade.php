<x-layout>
<h1>Login</h1>
<div>
    <form action="login" method="POST">
        @csrf            
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            @endif
        <label>
            Email: 
            <input type="email" name="email" value="{{old('email')}}" placeholder="example@example.com" required>
        </label>
        <label>
            Password:
            <input type="password" placeholder="..." name="password" require>
        </label>
        <input type="submit">
    </form>
</div>
</x-layout>