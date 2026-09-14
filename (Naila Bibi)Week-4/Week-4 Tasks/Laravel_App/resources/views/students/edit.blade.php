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
            <form action="/students/{{ $student->id }}" method="POST" enctype="multipart/form-data" class="form-glass">
                @csrf
                @method('PUT')

                {{-- Profile Image --}}
                <div class="mb-4 text-center">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: var(--bg-card); border: 2px dashed var(--border); display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; overflow: hidden;" id="imagePreviewContainer">
                        @if($student->profile_image)
                            <img id="imagePreview" src="{{ asset('storage/' . $student->profile_image) }}" alt="Preview" style="display: block; width: 100%; height: 100%; object-fit: cover;">
                            <i class="bi bi-camera" style="font-size: 2rem; color: var(--text-secondary); display: none;" id="imagePreviewIcon"></i>
                        @else
                            <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            <i class="bi bi-camera" style="font-size: 2rem; color: var(--text-secondary);" id="imagePreviewIcon"></i>
                        @endif
                    </div>
                    <label class="form-label d-block">Profile Picture (Optional)</label>
                    <input type="file" name="profile_image" id="profileImageInput" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <small style="color:var(--text-secondary); font-size: 0.75rem;">Leave empty to keep existing picture</small>
                    @error('profile_image') <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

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

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-control" id="courseSelect" onchange="toggleOtherCourse(this)">
                        <option value="">-- Select a Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $student->course_id) == $course->id ? 'selected' : '' }}>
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
