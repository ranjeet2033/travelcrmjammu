@extends('layouts.auth')

@section('title', 'Create JustGroup Account')

@section('content')
    <h1 class="sembark-card-title">Create JustGroup Account</h1>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div class="sembark-field">
            <label for="name" class="sembark-label">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="sembark-input"
                value="{{ old('name') }}"
                placeholder="Your full name"
                required
                autofocus
            >
        </div>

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
            >
        </div>

        <div class="sembark-field">
            <label for="password" class="sembark-label">Password</label>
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
            <label for="password_confirmation" class="sembark-label">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="sembark-input"
                placeholder="Re-enter your password"
                required
            >
        </div>

        <button type="submit" class="sembark-btn">Create Account</button>
    </form>
@endsection

@section('below-card')
    <div class="sembark-below-card">
        Already have an account? <a href="{{ route('login') }}" class="sembark-link" style="text-decoration:underline;">Login here</a>
    </div>
@endsection
