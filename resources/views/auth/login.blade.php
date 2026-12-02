@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <h1>Sign In</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-field">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}">
        </div>

        <div class="auth-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <button type="submit" class="btn-submit">Sign In</button>
    </form>

    <p class="footer-link">
        Belum punya akun? <a href="{{ route('register') }}">Sign Up</a>
    </p>
@endsection