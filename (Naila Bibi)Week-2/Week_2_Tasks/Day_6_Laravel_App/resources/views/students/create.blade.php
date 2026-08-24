@extends('layouts.app')
@section('title', 'Register Student')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="page-header">
            <h1><i class="bi bi-person-plus"></i> Register Student</h1>
            <p class="subtitle">Add a new student to the system</p>
        </div>

        @if(session('success'))
            <div class="alert-glass mb-4">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        <div class="glass-card">
            <form action="/students" method="POST" class="form-glass">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" value="{{ old('name') }}">
                    @error('name') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email address" value="{{ old('email') }}">
                    @error('email') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" placeholder="Enter age" value="{{ old('age') }}">
                    @error('age') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" placeholder="Enter course name" value="{{ old('course') }}">
                    @error('course') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn-accent">
                        <i class="bi bi-check-lg"></i> Register Student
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
