@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-person-circle"></i> My Profile</h1>
    <p class="subtitle">Manage your account information and security settings</p>
</div>

<div class="row g-4">
    {{-- Profile Information --}}
    <div class="col-md-6">
        <div class="glass-card">
            <h4 style="color:var(--accent);margin-bottom:6px;"><i class="bi bi-person"></i> Profile Information</h4>
            <p style="color:var(--text-secondary);font-size:0.85rem;margin-bottom:24px;">Update your account's name and email address.</p>
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    {{-- Update Password --}}
    <div class="col-md-6">
        <div class="glass-card">
            <h4 style="color:var(--accent);margin-bottom:6px;"><i class="bi bi-lock"></i> Update Password</h4>
            <p style="color:var(--text-secondary);font-size:0.85rem;margin-bottom:24px;">Ensure your account is using a strong, secure password.</p>
            @include('profile.partials.update-password-form')
        </div>
    </div>

    {{-- Delete Account --}}
    <div class="col-12">
        <div class="glass-card" style="border-color:rgba(255,107,107,0.2);">
            <h4 style="color:#ff6b6b;margin-bottom:6px;"><i class="bi bi-exclamation-triangle"></i> Danger Zone</h4>
            <p style="color:var(--text-secondary);font-size:0.85rem;margin-bottom:24px;">Once your account is deleted, all resources will be permanently removed.</p>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
