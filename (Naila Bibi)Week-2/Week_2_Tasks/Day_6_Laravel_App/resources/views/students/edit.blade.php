@extends('layouts.app')
@section('title', 'Edit Student')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="page-header">
            <h1><i class="bi bi-pencil-square"></i> Edit Student</h1>
            <p class="subtitle">Update information for {{ $student->name }}</p>
        </div>

        <div class="glass-card">
            <form action="/students/{{ $student->id }}" method="POST" class="form-glass">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}">
                    @error('name') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}">
                    @error('email') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" value="{{ old('age', $student->age) }}">
                    @error('age') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" value="{{ old('course', $student->course) }}">
                    @error('course') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn-accent">
                        <i class="bi bi-check-lg"></i> Update Student
                    </button>
                    <a href="/students" class="btn-glass">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
