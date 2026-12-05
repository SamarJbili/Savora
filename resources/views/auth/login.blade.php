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
            <form action="#" method="POST" data-demo-redirect="{{ route('website.reservations') }}" novalidate>
                @csrf
                <x-form.field name="email" label="Email address" type="email" icon="fa-envelope" placeholder="you@example.com" required />
                <x-form.field name="password" label="Password" type="password" icon="fa-lock" placeholder="••••••••" required />
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="remember"><label class="form-check-label small" for="remember">Remember me</label></div>
                    <a href="#" class="small text-accent text-decoration-none">Forgot password?</a>
                </div>
                <button class="btn btn-accent w-100 py-2" type="submit">Sign in</button>
            </form>
            <p class="text-center mt-4 mb-0 text-muted">New here? <a href="{{ route('website.register') }}" class="fw-semibold text-accent text-decoration-none">Create an account</a></p>
        </div>
    </div>
</div>
@endsection
