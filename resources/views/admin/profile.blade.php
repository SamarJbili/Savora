@extends('layouts.admin')
@section('title', 'My Profile')

@section('content')
<x-admin.page-header title="My profile" subtitle="Manage your administrator account.">
    <form method="POST" action="{{ route('website.logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
    </form>
</x-admin.page-header>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel text-center">
            <img class="avatar mb-3" id="avatarPreviewImg" style="width:110px;height:110px" src="{{ $admin['avatar'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'">
            <h4 class="mb-0">{{ $admin['name'] }}</h4><p class="text-muted">Administrator</p>
            <label class="btn btn-outline-green btn-sm">Change photo<input type="file" accept="image/*" class="d-none" id="avatarInput"></label>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel mb-4">
            <h5 class="mb-3">Personal information</h5>
            <form action="#" method="POST" data-demo-form data-message="Profile updated (demo)." novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="{{ $admin['name'] }}" required></div>
                    <div class="col-md-6"><label class="form-label" for="email">Email</label><input type="email" class="form-control" id="email" name="email" value="{{ $admin['email'] }}" required></div>
                    <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" value="{{ $admin['phone'] }}"></div>
                </div>
                <button class="btn btn-accent mt-4" type="submit">Save changes</button>
            </form>
        </div>
        <div class="panel">
            <h5 class="mb-3">Change password</h5>
            <form action="#" method="POST" data-demo-form data-message="Password updated (demo)." novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="current_password">Current password</label><input type="password" class="form-control" id="current_password" name="current_password" required></div>
                    <div class="col-md-6"><label class="form-label" for="new_password">New password</label><input type="password" class="form-control" id="new_password" name="new_password" minlength="8" required></div>
                    <div class="col-md-6"><label class="form-label" for="new_password_confirmation">Confirm new password</label><input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required></div>
                </div>
                <button class="btn btn-green mt-4" type="submit">Update password</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('avatarInput').addEventListener('change', (e) => {
        const f = e.target.files[0]; if (f) document.getElementById('avatarPreviewImg').src = URL.createObjectURL(f);
    });
</script>
@endpush
