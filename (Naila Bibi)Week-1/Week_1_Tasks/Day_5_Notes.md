# Day 5: Routing, Controllers, Blade Templates & Passing Data

**Date:** 15-Aug-2026
**Topic:** Building a Multi-Page Laravel Website

---

## 1. Routing (routes/web.php)
A **Route** tells Laravel: *"When a user visits this URL, run this code."*

All web routes are defined in `routes/web.php`.

### Route Syntax:
```php
Route::get('/url', function () {
    return 'Hello World!';
});

// Or point to a Controller method:
Route::get('/url', [ControllerName::class, 'methodName']);
```

### Common Route Types:
| Route | Description |
|-------|-------------|
| `Route::get()` | For displaying pages (GET request) |
| `Route::post()` | For form submissions (POST request) |
| `Route::put()` | For updating data |
| `Route::delete()` | For deleting data |
| `Route::resource()` | Creates all 7 CRUD routes at once! |

### Route with Parameters:
```php
// URL: /student/5
Route::get('/student/{id}', function ($id) {
    return "Student ID: " . $id;
});
```

---

## 2. Controllers
A **Controller** is a PHP class that groups related request handling logic. Instead of putting all logic in `routes/web.php`, we move it into a Controller.

### Creating a Controller via Artisan:
```bash
php artisan make:controller PageController
```
This creates: `app/Http/Controllers/PageController.php`

### Controller Structure:
```php
<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home'); // Returns the home.blade.php view
    }

    public function about()
    {
        $data = ['name' => 'Naila', 'company' => 'POF'];
        return view('about', $data); // Passes data to the view
    }
}
```

### Connecting Route to Controller:
```php
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
```

---

## 3. Blade Templates
**Blade** is Laravel's powerful but simple templating engine. Blade files have the `.blade.php` extension and are stored in `resources/views/`.

### Why Blade?
- Write cleaner HTML with embedded PHP logic
- Use `{{ }}` to output variables (auto-escaped for security)
- Inherit layouts to avoid repeating HTML (DRY principle)

### Blade Syntax Cheat-Sheet:
```blade
{{-- This is a Blade comment --}}

{{-- Output a variable (safe, auto-escaped) --}}
{{ $name }}

{{-- If Statement --}}
@if ($isLoggedIn)
    <p>Welcome back!</p>
@else
    <p>Please login.</p>
@endif

{{-- Foreach Loop --}}
@foreach ($students as $student)
    <li>{{ $student->name }}</li>
@endforeach

{{-- Extending a Layout --}}
@extends('layouts.app')

{{-- Filling a section in the layout --}}
@section('content')
    <h1>Page Content Here</h1>
@endsection
```

---

## 4. Blade Layouts (Template Inheritance)
Instead of copying the `<head>`, navbar, and footer in every page, we create one **master layout** and all pages extend it.

### Master Layout (`resources/views/layouts/app.blade.php`):
```blade
<!DOCTYPE html>
<html>
<head>
    <title>POF App - @yield('title')</title>
</head>
<body>
    <nav><!-- Navbar here --></nav>

    <main>
        @yield('content') {{-- Page-specific content goes here --}}
    </main>

    <footer><!-- Footer here --></footer>
</body>
</html>
```

### Child Page (`resources/views/home.blade.php`):
```blade
@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Welcome to the Home Page!</h1>
@endsection
```

---

**Practical Task:** Build a multi-page website (Home, About, Contact) using Routes, Controllers, and Blade Templates.

## Output Screenshots

### Home Page
![Home Page](screenshots/day5_home.png)

### About Page
![About Page](screenshots/day5_about.png)

### Contact Page
![Contact Page](screenshots/day5_contact.png)
