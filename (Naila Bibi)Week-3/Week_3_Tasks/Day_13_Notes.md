# Day 13: Middleware, Authorization, Roles & Permissions

## 1. What is Middleware?
Middleware acts like a **security guard** that sits between an incoming request and your application. It checks conditions (like "is the user logged in?") before allowing the request through.

Common built-in middleware:
- `auth` — Only allow logged-in users
- `guest` — Only allow non-logged-in users (for login page)
- `throttle` — Limit number of requests (rate limiting)

## 2. Protecting Routes with Middleware
Instead of checking `if (!Auth::check())` in every controller, we add middleware directly to routes.

**In `routes/web.php`:**
```php
// Only logged-in users can access these routes
Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class);
});
```
Now if a guest (not logged in) tries to visit `/students`, Laravel automatically redirects them to `/login`.

## 3. What are Roles & Permissions?
In a real app, you might have:
- **Admin** — Can do everything (create, edit, delete)
- **Student** — Can only view their own records
- **Guest** — Cannot access anything private

## 4. Adding a `role` Column to Users Table
We add a `role` column to the `users` table to identify who is an admin.
```bash
php artisan make:migration add_role_to_users_table --table=users
```
```php
// Migration:
$table->string('role')->default('user'); // 'admin' or 'user'
```

## 5. Creating Admin Middleware
```bash
php artisan make:middleware AdminMiddleware
```
Inside `app/Http/Middleware/AdminMiddleware.php`:
```php
public function handle($request, Closure $next)
{
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $next($request);
    }
    abort(403, 'Access Denied! Admins only.');
}
```

## 6. Registering & Using the Middleware
We register it in `bootstrap/app.php` and then apply it to our protected admin routes.

## 7. What We Built Today
- Protected all `/students` routes with the `auth` middleware.
- Added a `role` column to the `users` table.
- Created a custom `AdminMiddleware`.
- Set the first registered user (Admin) as an admin via Tinker.
- Built a simple Admin Dashboard view that is only accessible to admins.
