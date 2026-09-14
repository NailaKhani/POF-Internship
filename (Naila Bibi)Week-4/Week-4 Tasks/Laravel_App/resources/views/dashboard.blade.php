@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .dash-hero {
        background: radial-gradient(ellipse at top, rgba(0,212,255,0.08) 0%, transparent 60%);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 24px;
    }
    .dash-avatar {
        width: 70px; height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; flex-shrink: 0;
        box-shadow: 0 0 25px rgba(0,212,255,0.25);
    }
    .dash-hero h2 {
        font-size: 1.6rem; font-weight: 800; margin-bottom: 4px;
        background: linear-gradient(135deg, #fff, var(--accent));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .role-badge {
        padding: 3px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 700;
    }
    .role-admin { background:rgba(0,212,255,0.15); color:var(--accent); }
    .role-user  { background:rgba(123,47,247,0.15); color:#a78bfa; }
    .section-title {
        font-size: 1.1rem; font-weight: 700; color: var(--accent);
        margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        border-bottom: 1px solid var(--border); padding-bottom: 12px;
    }
    .quick-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 16px; margin-bottom: 30px; }
    .quick-card {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: 14px; padding: 24px; text-decoration: none;
        transition: all 0.3s ease; display: flex; flex-direction: column; gap: 8px;
    }
    .quick-card:hover { border-color:rgba(0,212,255,0.3); transform:translateY(-4px); box-shadow:0 10px 25px rgba(0,212,255,0.1); background:var(--bg-card-hover); }
    .quick-card .qc-icon { font-size: 1.8rem; }
    .quick-card .qc-title { font-weight: 700; color: var(--text-primary); font-size: 0.95rem; }
    .quick-card .qc-desc  { font-size: 0.78rem; color: var(--text-secondary); }
</style>

{{-- ===== HERO WELCOME SECTION ===== --}}
<div class="dash-hero">
    <div class="dash-avatar">
        @if(Auth::user()->role === 'admin') 🛡️ @else 👤 @endif
    </div>
    <div>
        <h2>Welcome, {{ Auth::user()->name }}!</h2>
        <p style="color:var(--text-secondary);font-size:0.9rem;margin-bottom:8px;">{{ Auth::user()->email }}</p>
        <span class="role-badge {{ Auth::user()->role === 'admin' ? 'role-admin' : 'role-user' }}">
            {{ strtoupper(Auth::user()->role) }}
        </span>
    </div>
</div>

@if(Auth::user()->role === 'admin')
{{-- ==================== ADMIN VIEW ==================== --}}

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">{{ \App\Models\Student::count() }}</div><div class="stat-label">Total Students</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">{{ \App\Models\Course::count() }}</div><div class="stat-label">Total Courses</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">{{ \App\Models\User::count() }}</div><div class="stat-label">Users</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">{{ \App\Models\Student::whereNotNull('course_id')->count() }}</div><div class="stat-label">Enrolled</div></div></div>
</div>

<div class="row g-4">
    {{-- Students Table --}}
    <div class="col-md-8">
        <div class="glass-card">
            <div class="section-title">
                <i class="bi bi-people"></i> Student Management
                <a href="/students/create" class="btn-accent ms-auto" style="padding:6px 16px;font-size:0.82rem;">
                    <i class="bi bi-plus-lg"></i> Add Student
                </a>
            </div>

            {{-- Search Box --}}
            <form method="GET" action="{{ route('dashboard') }}" class="mb-3" id="searchForm">
                <div style="position:relative;">
                    <i class="bi bi-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:0.9rem;"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by name or email..."
                        class="form-control"
                        style="padding-left:40px;background:rgba(255,255,255,0.03);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;"
                        oninput="this.form.submit()"
                    >
                    @if($search)
                        <a href="{{ route('dashboard') }}" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:0.9rem;" title="Clear search">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
                @if($search)
                    <small style="color:var(--text-secondary);font-size:0.78rem;margin-top:6px;display:block;">
                        <i class="bi bi-info-circle"></i>
                        Showing results for: <strong style="color:var(--accent);">"{{ $search }}"</strong>
                        — {{ $students->total() }} student(s) found
                    </small>
                @endif
            </form>

            <table class="table-glass w-100 align-middle">
                <thead><tr><th>Profile</th><th>Name</th><th>Email</th><th>Age</th><th>Course</th><th style="text-align:center;">Actions</th></tr></thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>
                            @if($student->profile_image)
                                <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent);">
                            @else
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--bg-card); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: var(--text-secondary);">
                                    👤
                                </div>
                            @endif
                        </td>
                        <td class="student-name">
                            {{ $student->name }}
                            <div class="student-id" style="font-size:0.75rem; color:var(--text-secondary);">ID: #{{ $student->id }}</div>
                        </td>
                        <td class="student-email">{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td><span class="badge-course">{{ $student->course ? $student->course->title : 'N/A' }}</span></td>
                        <td style="text-align:center;">
                            <a href="/students/{{ $student->id }}/edit" class="btn-edit"><i class="bi bi-pencil"></i></a>
                            &nbsp;
                            <form method="POST" action="/students/{{ $student->id }}" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn-delete" onclick="return confirm('Delete this student?')"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--text-secondary);padding:30px;">
                        @if($search)
                            <i class="bi bi-search"></i> No students found for "{{ $search }}".
                            <a href="{{ route('dashboard') }}" style="color:var(--accent);">Clear search</a>
                        @else
                            No students yet. <a href="/students/create" style="color:var(--accent);">Add one!</a>
                        @endif
                    </td></tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination Links --}}
            @if($students->hasPages())
            <div style="margin-top:20px;display:flex;justify-content:center;gap:6px;align-items:center;flex-wrap:wrap;">
                {{-- Prev --}}
                @if($students->onFirstPage())
                    <span style="padding:6px 14px;border-radius:8px;background:rgba(255,255,255,0.03);color:var(--text-secondary);font-size:0.85rem;cursor:not-allowed;border:1px solid var(--border);"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a href="{{ $students->previousPageUrl() }}" style="padding:6px 14px;border-radius:8px;background:rgba(255,255,255,0.06);color:var(--text-primary);font-size:0.85rem;text-decoration:none;border:1px solid var(--border);transition:all 0.2s;"><i class="bi bi-chevron-left"></i></a>
                @endif

                {{-- Page Numbers --}}
                @foreach($students->links()->elements[0] as $page => $url)
                    @if($page == $students->currentPage())
                        <span style="padding:6px 14px;border-radius:8px;background:var(--accent);color:#000;font-size:0.85rem;font-weight:700;border:1px solid var(--accent);">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:6px 14px;border-radius:8px;background:rgba(255,255,255,0.06);color:var(--text-primary);font-size:0.85rem;text-decoration:none;border:1px solid var(--border);transition:all 0.2s;">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if($students->hasMorePages())
                    <a href="{{ $students->nextPageUrl() }}" style="padding:6px 14px;border-radius:8px;background:rgba(255,255,255,0.06);color:var(--text-primary);font-size:0.85rem;text-decoration:none;border:1px solid var(--border);transition:all 0.2s;"><i class="bi bi-chevron-right"></i></a>
                @else
                    <span style="padding:6px 14px;border-radius:8px;background:rgba(255,255,255,0.03);color:var(--text-secondary);font-size:0.85rem;cursor:not-allowed;border:1px solid var(--border);"><i class="bi bi-chevron-right"></i></span>
                @endif
            </div>
            <div style="text-align:center;margin-top:8px;color:var(--text-secondary);font-size:0.78rem;">
                Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} students
            </div>
            @endif

        </div>
    </div>

    {{-- Users + Courses sidebar --}}
    <div class="col-md-4">
        <div class="glass-card mb-4">
            <div class="section-title"><i class="bi bi-people-fill"></i> All Users</div>
            @foreach(\App\Models\User::all() as $user)
            <div style="padding:10px 0;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <div style="font-weight:600;font-size:0.9rem;">{{ $user->name }}</div>
                    <div style="color:var(--text-secondary);font-size:0.78rem;">{{ $user->email }}</div>
                </div>
                <span class="role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">{{ $user->role }}</span>
            </div>
            @endforeach
        </div>

        <div class="glass-card">
            <div class="section-title"><i class="bi bi-book"></i> Courses</div>
            @foreach(\App\Models\Course::withCount('students')->get() as $course)
            <div style="padding:10px 0;border-bottom:1px solid var(--border);">
                <div style="font-weight:600;font-size:0.88rem;">{{ $course->title }}</div>
                <div style="color:var(--text-secondary);font-size:0.78rem;">{{ $course->students_count }} student(s)</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@else
{{-- ==================== REGULAR USER VIEW ==================== --}}

<div class="quick-grid">
    <a href="/students" class="quick-card">
        <div class="qc-icon">🎓</div>
        <div class="qc-title">View Students</div>
        <div class="qc-desc">Browse all registered students</div>
    </a>
    <a href="/students/create" class="quick-card">
        <div class="qc-icon">➕</div>
        <div class="qc-title">Add Student</div>
        <div class="qc-desc">Register a new student</div>
    </a>
    <a href="{{ route('profile.edit') }}" class="quick-card">
        <div class="qc-icon">👤</div>
        <div class="qc-title">My Profile</div>
        <div class="qc-desc">Update your account details</div>
    </a>
    <a href="/about" class="quick-card">
        <div class="qc-icon">ℹ️</div>
        <div class="qc-title">About</div>
        <div class="qc-desc">Internship info & schedule</div>
    </a>
</div>

<div class="glass-card">
    <div class="section-title"><i class="bi bi-people"></i> Recent Students</div>
    <table class="table-glass w-100 align-middle">
        <thead><tr><th>Profile</th><th>Name</th><th>Email</th><th>Age</th><th>Course</th></tr></thead>
        <tbody>
            @forelse(\App\Models\Student::with('course')->latest()->get() as $student)
            <tr>
                <td>
                    @if($student->profile_image)
                        <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent);">
                    @else
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--bg-card); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: var(--text-secondary);">
                            👤
                        </div>
                    @endif
                </td>
                <td class="student-name">
                    {{ $student->name }}
                    <div class="student-id" style="font-size:0.75rem; color:var(--text-secondary);">ID: #{{ $student->id }}</div>
                </td>
                <td class="student-email">{{ $student->email }}</td>
                <td>{{ $student->age }}</td>
                <td><span class="badge-course">{{ $student->course ? $student->course->title : 'N/A' }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-secondary);padding:30px;">No students yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

@endsection
