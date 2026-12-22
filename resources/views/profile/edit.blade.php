@extends('layouts.crud')

@section('title', 'Profile')

@section('content')
    <div class="mx-auto" style="max-width: 760px;">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Pengaturan Profile</h3>
            <p class="text-muted small mb-0">Kelola informasi akun, password, dan keamanan akun kamu.</p>
        </div>

        <div class="d-flex flex-column gap-4">
            <div class="lib-card p-4 p-md-5">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="lib-card p-4 p-md-5">
                @include('profile.partials.update-password-form')
            </div>

            <div class="lib-card p-4 p-md-5 border-danger-subtle">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
