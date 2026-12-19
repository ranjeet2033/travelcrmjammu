@extends('layouts.auth')

@section('title', 'Set New Password')

@section('content')
    <h1 class="sembark-card-title">Set New Password</h1>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="sembark-field">
            <label for="email" class="sembark-label">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                class="sembark-input"
                value="{{ old('email', $email) }}"
                required
                autofocus
            >
        </div>

        <div class="sembark-field">
            <label for="password" class="sembark-label">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="sembark-input"
                placeholder="Minimum 8 characters"
                required
            >
        </div>

        <div class="sembark-field">
            <label for="password_confirmation" class="sembark-label">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="sembark-input"
                placeholder="Re-enter your new password"
                required
            >
        </div>

        <button type="submit" class="sembark-btn">Reset Password</button>
    </form>
@endsection
