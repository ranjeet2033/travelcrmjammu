@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <h1 class="sembark-card-title">Reset Password</h1>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="sembark-field">
            <label for="email" class="sembark-label">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                class="sembark-input"
                value="{{ old('email') }}"
                placeholder="username@domain.com"
                required
                autofocus
            >
        </div>

        <button type="submit" class="sembark-btn">Send Reset Link</button>
    </form>

    <div style="margin-top:18px;text-align:center;">
        <a href="{{ route('login') }}" class="sembark-link">Back to Login</a>
    </div>
@endsection
