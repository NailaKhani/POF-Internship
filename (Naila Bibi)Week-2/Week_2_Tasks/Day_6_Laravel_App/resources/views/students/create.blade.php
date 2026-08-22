<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: red; font-size: 0.9em; }
        .success { color: green; font-weight: bold; margin-bottom: 20px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .container { max-width: 500px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register New Student</h2>
        
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form action="/students" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Age:</label>
                <input type="number" name="age" value="{{ old('age') }}">
                @error('age') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Course:</label>
                <input type="text" name="course" value="{{ old('course') }}">
                @error('course') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
