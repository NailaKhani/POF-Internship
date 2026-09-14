@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-shield-lock"></i> Admin Dashboard</h1>
    <p class="subtitle">Welcome, {{ Auth::user()->name }}! You have full admin access.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ \App\Models\Student::count() }}</div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ \App\Models\Course::count() }}</div>
            <div class="stat-label">Total Courses</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ \App\Models\User::count() }}</div>
            <div class="stat-label">Registered Users</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ \App\Models\User::where('role','admin')->count() }}</div>
            <div class="stat-label">Admins</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="glass-card">
            <h4 style="color: var(--accent); margin-bottom: 20px;"><i class="bi bi-people"></i> All Users</h4>
            <table class="table-glass w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\User::all() as $user)
                    <tr>
                        <td class="student-id">{{ $user->id }}</td>
                        <td class="student-name">{{ $user->name }}</td>
                        <td class="student-email">{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span style="background:rgba(0,212,255,0.15);color:var(--accent);padding:3px 12px;border-radius:20px;font-size:0.8rem;font-weight:600;">Admin</span>
                            @else
                                <span style="background:rgba(123,47,247,0.15);color:#a78bfa;padding:3px 12px;border-radius:20px;font-size:0.8rem;">User</span>
                            @endif
                        </td>
                        <td style="color:var(--text-secondary);font-size:0.85rem;">{{ $user->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card">
            <h4 style="color: var(--accent); margin-bottom: 20px;"><i class="bi bi-book"></i> All Courses</h4>
            @foreach(\App\Models\Course::withCount('students')->get() as $course)
            <div style="padding: 12px 0; border-bottom: 1px solid var(--border);">
                <div style="font-weight: 600; color: var(--text-primary);">{{ $course->title }}</div>
                <div style="color: var(--text-secondary); font-size: 0.82rem; margin-top: 4px;">
                    {{ $course->students_count }} student(s) enrolled
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="/students" class="btn-accent">
        <i class="bi bi-mortarboard"></i> Manage Students
    </a>
    &nbsp;
    <a href="/dashboard" class="btn-glass">
        <i class="bi bi-house-door"></i> Back to Dashboard
    </a>
</div>
@endsection
