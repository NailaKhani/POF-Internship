# Day 12: Authentication (Laravel Breeze)

## 1. What is Laravel Breeze?
Building an authentication system (Login, Registration, Password Reset, Email Verification) from scratch is time-consuming and error-prone. 
**Laravel Breeze** is an official package that gives you a fully working, secure authentication system out of the box in seconds. It uses standard Blade templates and Tailwind CSS (though we can customize it).

## 2. Installing Breeze
We use Composer to download the package, and Artisan to install it into our application.

```bash
composer require laravel/breeze --dev
php artisan breeze:install
```
*(During installation, we choose the standard "Blade" stack with no extra features like dark mode or Alpine.js for simplicity)*

## 3. Compiling Assets
Breeze provides front-end assets (CSS and JS) that need to be compiled. Laravel uses `Vite` for this.
```bash
npm install
npm run build
```

## 4. Database Migrations
Breeze comes with pre-built migrations for the `users`, `password_reset_tokens`, and `personal_access_tokens` tables.
```bash
php artisan migrate
```

## 5. What Breeze Adds to Our App
1. **Routes:** It creates an `auth.php` file in the `routes` folder, containing all login/register URLs.
2. **Controllers:** It creates controllers in `app/Http/Controllers/Auth/` (e.g., `RegisteredUserController`, `AuthenticatedSessionController`).
3. **Views:** It generates login/registration forms in `resources/views/auth/`.
4. **Dashboard:** It provides a protected `/dashboard` route that only logged-in users can see.

## 6. How We Integrated It
We installed Breeze and compiled the assets. We can now visit:
- `http://127.0.0.1:8080/login`
- `http://127.0.0.1:8080/register`

Our next step in Day 13 will be to integrate our existing beautiful UI with this new authentication system and protect our Student Management routes!
