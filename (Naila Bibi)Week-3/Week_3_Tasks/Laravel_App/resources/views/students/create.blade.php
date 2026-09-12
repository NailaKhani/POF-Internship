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
            <form action="/students" method="POST" enctype="multipart/form-data" class="form-glass">
                @csrf

                {{-- Profile Image --}}
                <div class="mb-4 text-center">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: var(--bg-card); border: 2px dashed var(--border); display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; overflow: hidden;" id="imagePreviewContainer">
                        <i class="bi bi-camera" style="font-size: 2rem; color: var(--text-secondary);" id="imagePreviewIcon"></i>
                        <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <label class="form-label d-block">Profile Picture <span class="text-danger">*</span></label>
                    <input type="file" name="profile_image" id="profileImageInput" class="form-control" accept="image/*" required onchange="previewImage(this)">
                    @error('profile_image') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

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

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-control" id="courseSelect" onchange="toggleOtherCourse(this)">
                        <option value="">-- Select a Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                        <option value="other" {{ old('course_id') === 'other' ? 'selected' : '' }}>✏️ Other (specify below)</option>
                    </select>
                    @error('course_id') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>
                <div class="mb-4" id="customCourseBox" style="display:{{ old('course_id') === 'other' ? 'block' : 'none' }};">
                    <label class="form-label">Specify Course Name</label>
                    <input type="text" name="custom_course" class="form-control" placeholder="e.g. Artificial Intelligence" value="{{ old('custom_course') }}">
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
@section('scripts')
<script>
function toggleOtherCourse(select) {
    const box = document.getElementById('customCourseBox');
    box.style.display = select.value === 'other' ? 'block' : 'none';
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            document.getElementById('imagePreviewIcon').style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
@endsection
