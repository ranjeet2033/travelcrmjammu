@extends('layouts.auth')

@section('title', 'Two-Factor Verification')

@section('content')
    <h1 class="sembark-card-title">2-Step Verification</h1>
    <p style="font-size:13px;color:#64748b;text-align:center;margin:-14px 0 20px;">
        Enter the 6-digit code from your authenticator app or use a recovery code.
    </p>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div class="sembark-field">
            <label for="code" class="sembark-label">Authenticator Code</label>
            <input
                type="text"
                id="code"
                name="code"
                class="sembark-input"
                inputmode="numeric"
                autocomplete="one-time-code"
                placeholder="123456"
                autofocus
            >
        </div>

        <div class="sembark-field">
            <label for="recovery_code" class="sembark-label">Or Recovery Code</label>
            <input
                type="text"
                id="recovery_code"
                name="recovery_code"
                class="sembark-input"
                placeholder="XXXXX-XXXXX"
            >
        </div>

        <button type="submit" class="sembark-btn">Verify &amp; Login</button>
    </form>

    <div style="margin-top:16px;text-align:center;">
        <a href="{{ route('login') }}" class="sembark-link">Back to Login</a>
    </div>
@endsection
