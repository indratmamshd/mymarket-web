@extends('layouts.auth')

@section('title', 'Sign Up')

@section('content')
    <h1>Sign Up</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>


        <button type="submit" class="btn-submit">Sign Up</button>
    </form>

    <p class="footer-link">
        Sudah punya akun? <a href="{{ route('login') }}">Sign In</a>
    </p>
@endsection