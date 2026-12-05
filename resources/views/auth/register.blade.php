@extends('layouts.app')

@section('title', 'Register')
@section('body_class', 'nav-solid auth-page')

@section('content')
<div class="auth-wrap" style="min-height:calc(100vh - 76px)">
    <div class="auth-side"><h2>Your next great meal starts here.</h2><p class="text-white-50">Join thousands of diners reserving tables in seconds.</p></div>
    <div class="auth-form">
        <div class="auth-box">
            <h1>Create account</h1>
            <p class="text-muted mb-4">It takes less than a minute.</p>
            {{-- TODO backend : action="{{ route('register') }}" method="POST" --}}
            <form action="#" method="POST" data-demo-redirect="{{ route('website.reservations') }}" novalidate>
                @csrf
                <x-form.field name="name" label="Full name" icon="fa-user" placeholder="Your full name" required />
                <x-form.field name="email" label="Email address" type="email" icon="fa-envelope" placeholder="you@example.com" required />
                <x-form.field name="password" label="Password" type="password" icon="fa-lock" placeholder="At least 8 characters" required minlength="8" />
                <x-form.field name="password_confirmation" label="Confirm password" type="password" icon="fa-lock" placeholder="Repeat password" required />
                <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="terms" required><label class="form-check-label small" for="terms">I agree to the Terms &amp; Privacy Policy</label></div>
                <button class="btn btn-accent w-100 py-2" type="submit">Create account</button>
            </form>
            <p class="text-center mt-4 mb-0 text-muted">Already registered? <a href="{{ route('website.login') }}" class="fw-semibold text-accent text-decoration-none">Login</a></p>
        </div>
    </div>
</div>
@endsection
