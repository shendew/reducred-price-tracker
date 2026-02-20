<x-layout>
    <form class="auth-form" action="{{ route('auth.login') }}" method="post">
        @csrf
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Login</button>
        <a href="{{ route('auth.register') }}">New to Reduced, register here</a>

        @if($errors->any())
            @foreach ($errors->all() as $error)
                <p class="text-red-500 text-sm mt-2">{{ $error }}</p>
            @endforeach
        @endif
    </form>
</x-layout>