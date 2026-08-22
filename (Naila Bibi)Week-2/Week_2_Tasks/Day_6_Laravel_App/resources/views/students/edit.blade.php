<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: red; font-size: 0.9em; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #1e7e34; }
        a { color: #007bff; }
        .container { max-width: 500px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Student</h2>

        <form action="/students/{{ $student->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Age:</label>
                <input type="number" name="age" value="{{ old('age', $student->age) }}">
                @error('age') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Course:</label>
                <input type="text" name="course" value="{{ old('course', $student->course) }}">
                @error('course') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit">Update Student</button>
            &nbsp; <a href="/students">Back to List</a>
        </form>
    </div>
</body>
</html>
