# Day 10: Blade Layouts, Components & Bootstrap

## 1. What are Blade Layouts?
Instead of repeating the same HTML (header, navbar, footer) on every page, we create a **master layout** once and all pages extend it.

### Master Layout (`resources/views/layouts/app.blade.php`)
- Contains the common HTML structure (head, navbar, footer)
- Uses `@yield('content')` to define where child page content goes
- Uses `@yield('title')` for dynamic page titles

### Child Pages
```php
@extends('layouts.app')       // Use the master layout
@section('title', 'My Page')  // Set the page title
@section('content')           // Define this page's content
    <h1>Hello!</h1>
@endsection
```

## 2. Blade Components
Reusable UI pieces (like buttons, cards, alerts) that you can use anywhere.

### Creating a Component
```bash
php artisan make:component Alert
```
This creates:
- `app/View/Components/Alert.php` — The logic
- `resources/views/components/alert.blade.php` — The HTML

### Using a Component
```html
<x-alert type="success" message="Student saved!" />
```

## 3. Bootstrap Integration
Bootstrap is a CSS framework that makes building professional UIs easy and fast.

### Adding Bootstrap via CDN
```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

### Useful Bootstrap Classes
| Class | Purpose |
|-------|---------|
| `container` | Centers and limits content width |
| `row` / `col` | Grid system for layouts |
| `btn btn-primary` | Styled buttons |
| `table table-striped` | Beautiful tables |
| `card` | Content cards with shadows |
| `alert alert-success` | Colored alert messages |
| `navbar` | Navigation bar |
| `form-control` | Styled form inputs |

## 4. What We Built Today
- A professional dark-themed master layout with glassmorphism navbar
- All student CRUD pages now use `@extends('layouts.app')`
- Bootstrap 5 integrated for professional styling
- Reusable Blade components (Alert)
- Responsive design that works on all screen sizes
