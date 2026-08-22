# Day 8: Forms, Validation & Requests

## 1. What are Forms and Validation?
In web applications, **Forms** are used to collect data from users (e.g., a registration form). **Validation** is the process of checking if the provided data is correct and follows the required rules (like making sure an email is valid, or a password is long enough).

## 2. HTTP Requests in Laravel
Laravel handles incoming HTTP requests through the `Illuminate\Http\Request` object. We use it to get input data, files, cookies, etc.
- GET Request: To fetch data (e.g., show a form).
- POST Request: To submit data (e.g., submit the form).

## 3. Creating a Form in Laravel
Laravel forms need a special token to protect against CSRF (Cross-Site Request Forgery) attacks. We add `@csrf` inside our `<form>` tag.

### Example Form (`resources/views/students/create.blade.php`)
```html
<form action="/students" method="POST">
    @csrf
    
    <label>Name:</label>
    <input type="text" name="name">
    
    <!-- Display Error if Validation Fails -->
    @error('name')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <button type="submit">Register</button>
</form>
```

## 4. Validation Rules
Laravel makes validation very easy using the `$request->validate()` method in the Controller.

Common rules:
- `required`: Field cannot be empty.
- `string`: Must be text.
- `email`: Must be a valid email format.
- `min:3`: Minimum 3 characters.
- `max:255`: Maximum 255 characters.

### Example Controller Logic
```php
public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'age' => 'required|integer|min:10',
        'course' => 'required|string',
    ]);

    // If validation passes, create the record in the database
    Student::create($validatedData);

    return redirect('/students/create')->with('success', 'Student registered successfully!');
}
```

## 5. Old Input
When validation fails, Laravel redirects back to the form automatically. To keep the user's previously typed data, use the `old()` helper.
```html
<input type="text" name="name" value="{{ old('name') }}">
```

## 6. Flash Messages
We can send temporary messages (like "Success!") back to the view using the `with()` method during redirection.
```html
@if(session('success'))
    <div style="color: green;">{{ session('success') }}</div>
@endif
```
