# Day 4: Laravel Installation, Folder Structure, Artisan & Environment

**Date:** 14-Aug-2026
**Topic:** Installing Laravel, understanding its structure, and key concepts.

---

## 1. What is Laravel?
Laravel is a free, open-source PHP web framework based on the **MVC** architecture (which we learned in Day 1). It provides elegant tools for common web development tasks like routing, authentication, database operations, and more — so developers can focus on building the actual application.

**Why Laravel?**
- Clean, readable syntax ("elegant code")
- Built-in tools: Auth, Routing, ORM (Eloquent), Blade Templating
- Huge community and excellent documentation
- Industry standard for PHP backend development

---

## 2. Installing Laravel

We use Composer to create a new Laravel project. The command is:
```bash
composer create-project laravel/laravel project-name
```

---

## 3. Laravel Folder Structure
Once installed, this is how the project is organized:

```
my-laravel-app/
│
├── app/                  ← Core application code (Models, Controllers, Middleware)
│   ├── Http/
│   │   └── Controllers/  ← All Controllers go here
│   └── Models/           ← All Models (Database interaction) go here
│
├── bootstrap/            ← App bootstrapping files (don't touch usually)
├── config/               ← Configuration files (database, mail, etc.)
├── database/
│   ├── migrations/       ← Database table blueprints (like a schema)
│   └── seeders/          ← Dummy data for testing
│
├── public/               ← Web server points here. Contains index.php (entry point)
├── resources/
│   └── views/            ← All Blade template files (.blade.php) go here
│
├── routes/
│   └── web.php           ← All web routes are defined here
│
├── storage/              ← Logs, uploaded files, cached data
├── tests/                ← Automated test files
├── vendor/               ← All Composer packages (don't touch!)
│
├── .env                  ← Environment configuration (DB credentials, App URL)
├── composer.json         ← Project dependencies list
└── artisan               ← The Artisan CLI tool (the magic wand of Laravel!)
```

---

## 4. The `.env` File (Environment Configuration)
The `.env` file is one of the **most important** files in a Laravel project. It contains sensitive configuration that should NOT be committed to GitHub (like database passwords).

Key settings inside `.env`:
```
APP_NAME=POF-Inventory        # Your application name
APP_ENV=local                  # Environment (local/production)
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pof_db            # Your database name
DB_USERNAME=root              # Your DB username
DB_PASSWORD=                  # Your DB password (empty in XAMPP by default)
```
> **Important:** The `.env` file is listed in `.gitignore` — meaning Git automatically ignores it and never uploads it to GitHub. This protects your passwords.

---

## 5. Artisan CLI (Command Line Interface)
Artisan is Laravel's built-in command-line tool. It automates repetitive tasks so you don't have to write boilerplate code manually.

Run artisan commands from the terminal inside your project folder using:
```bash
php artisan <command>
```

### Most Important Artisan Commands:

| Command | Description |
|---------|-------------|
| `php artisan serve` | Start the local development server at `http://localhost:8000` |
| `php artisan make:controller UserController` | Create a new Controller file |
| `php artisan make:model Student` | Create a new Model file |
| `php artisan make:migration create_students_table` | Create a new database migration |
| `php artisan migrate` | Run all pending migrations (creates tables in DB) |
| `php artisan route:list` | Show all registered routes in the app |
| `php artisan key:generate` | Generate a new application key (APP_KEY in .env) |
| `php artisan tinker` | Open an interactive PHP shell to test your code |

---

**Practical Task:** Create the first Laravel project using Composer.

## Output Screenshot

![Day 4 Laravel Default Welcome Page](screenshots/day4_laravel_welcome.png)
