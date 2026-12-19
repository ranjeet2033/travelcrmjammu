@extends('layouts.auth')

@section('title', 'Login to JustGroup')

@section('content')
    <h1 class="sembark-card-title">Login to JustGroup</h1>

    <form method="POST" action="{{ route('login.submit') }}">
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

        <div class="sembark-field">
            <label for="password" class="sembark-label">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="sembark-input"
                required
            >
        </div>

        <button type="submit" class="sembark-btn">Login</button>
    </form>

    @if (app()->environment(['local', 'testing']) || config('app.debug'))
        <form method="POST" action="{{ route('login.demo') }}" class="sembark-demo-wrap">
            @csrf
            <button type="submit" class="sembark-demo-pill" title="Sign in with Demo Account (demo@sembark.com)">DEMO</button>
        </form>
    @else
        <div class="sembark-demo-wrap">
            <span class="sembark-demo-pill">DEMO</span>
        </div>
    @endif

    <div style="margin-top:8px;">
        <a href="{{ route('password.request') }}" class="sembark-link">Forgot password ? Click here to reset.</a>
    </div>
@endsection

@section('below-card')
    <div class="sembark-below-card">
        Need Account ?
        <a href="{{ route('register') }}" class="sembark-link" style="text-decoration:underline;">
            Click Here
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;margin-left:2px;">
                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                <polyline points="15 3 21 3 21 9"></polyline>
                <line x1="10" y1="14" x2="21" y2="3"></line>
            </svg>
        </a>
    </div>
@endsection
