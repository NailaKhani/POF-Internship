@extends('layouts.app')
@section('title', 'All Students')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-mortarboard"></i> Student Management</h1>
    <p class="subtitle">Manage all registered students in the system</p>
</div>

@if(session('success'))
    <div class="alert-glass mb-4">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif

<!-- Stats Row -->
<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $students->count() }}</div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $students->unique('course_id')->count() }}</div>
            <div class="stat-label">Courses</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $students->count() > 0 ? round($students->avg('age')) : 0 }}</div>
            <div class="stat-label">Avg Age</div>
        </div>
    </div>
    <div class="col-md-3 d-flex align-items-center justify-content-center">
        <a href="/students/create" class="btn-accent w-100 justify-content-center" style="padding:18px;">
            <i class="bi bi-plus-circle"></i> Add New Student
        </a>
    </div>
</div>

<!-- Students Table -->
<div class="glass-card" style="padding: 0; overflow: hidden;">
    <table class="table-glass">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Course</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr>
                <td class="student-id">{{ $student->id }}</td>
                <td class="student-name">{{ $student->name }}</td>
                <td class="student-email">{{ $student->email }}</td>
                <td>{{ $student->age }}</td>
                <td><span class="badge-course">{{ $student->course ? $student->course->title : 'N/A' }}</span></td>
                <td style="text-align:center;">
                    <a href="/students/{{ $student->id }}/edit" class="btn-edit">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="/students/{{ $student->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete" onclick="return confirm('Delete this student?')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding: 40px; color: var(--text-secondary);">
                    <i class="bi bi-inbox" style="font-size: 2rem; display:block; margin-bottom:10px;"></i>
                    No students yet. Click "Add New Student" to get started!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
