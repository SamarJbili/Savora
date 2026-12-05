@extends('layouts.app')

@section('title', 'Login')
@section('body_class', 'nav-solid auth-page')

@section('content')
<div class="auth-wrap" style="min-height:calc(100vh - 76px)">
    <div class="auth-side"><h2>Welcome back to Savora.</h2><p class="text-white-50">Sign in to manage your reservations and discover new tables.</p></div>
    <div class="auth-form">
        <div class="auth-box">
            <h1>Login</h1>
            <p class="text-muted mb-4">Enter your credentials to access your account.</p>
            {{-- TODO backend : action="{{ route('login') }}" method="POST" + @csrf --}}
            
<form method="POST" action="{{ route('website.login.submit') }}">
    @csrf

    <x-form.field
        name="email"
        label="Email address"
        type="email"
        required
    />

    <x-form.field
        name="password"
        label="Password"
        type="password"
        required
    />

    <div class="form-check mb-3">
        <input
            type="checkbox"
            name="remember"
            id="remember"
            value="1"
            class="form-check-input"
        >
        <label for="remember" class="form-check-label">
            Remember me
        </label>
    </div>

    <button type="submit" class="btn btn-accent w-100">
        Sign in
    </button>
</form>

            <p class="text-center mt-4 mb-0 text-muted">New here? <a href="{{ route('website.register') }}" class="fw-semibold text-accent text-decoration-none">Create an account</a></p>
        </div>
    </div>
</div>
@endsection
