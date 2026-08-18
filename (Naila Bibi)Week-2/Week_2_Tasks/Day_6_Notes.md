# Day 6: Database Configuration & Migrations

**Date:** 18-Aug-2026  
**Topic:** Connecting Laravel to MySQL & Creating Database Tables using Migrations  

---

## 1. Database Configuration in Laravel
Laravel stores all its environment-specific configuration (like database credentials) in the `.env` file at the root of the project. 

The configuration keys for database connection are:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pof_student_db   # The name of our database in MySQL
DB_USERNAME=root             # Default XAMPP MySQL username
DB_PASSWORD=                 # Default XAMPP MySQL password is empty
```

---

## 2. What are Migrations?
In procedural PHP, we manually go to phpMyAdmin and create tables. If we share our code with another developer, they also have to manually create those tables. 

**Migrations** act like version control for your database. They allow developers to define database tables, columns, and indexes using PHP code, which can then be shared and executed on any environment.

### Advantages of Migrations:
- **Database Agnostic:** The same code works on MySQL, PostgreSQL, SQLite, or SQL Server.
- **Team Collaboration:** Every developer on the team can have the exact same database schema by running a single command.
- **Rollback:** Easily undo the last database change if something goes wrong.

---

## 3. Creating a Migration
To create a new migration for a table (e.g., a `students` table), we use the Artisan command:
```bash
php artisan make:migration create_students_table
```

This creates a PHP file in the `database/migrations/` folder. The file contains a class with two main methods:
1. `up()`: Defines the schema when running migrations (creates tables/columns).
2. `down()`: Reverses the migration (drops/deletes tables).

### Schema Builder Example:
```php
public function up(): void
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();                  // Auto-increment primary key ID
        $table->string('name');        // VARCHAR column for Student Name
        $table->string('email')->unique(); // Unique Email column
        $table->integer('age');        // INT column for Age
        $table->string('course');      // VARCHAR column for Course Name
        $table->timestamps();          // Automatically creates created_at and updated_at
    });
}
```

---

## 4. Running Migrations
To execute the migrations and create the tables in your database:
```bash
php artisan migrate
```

If the database specified in `.env` (`pof_student_db`) does not exist, Laravel will ask if you want to create it. You can type **yes**.

### Rolling Back Migrations:
If you make a mistake and want to undo the last migration batch:
```bash
php artisan migrate:rollback
```

To reset the database completely and re-run all migrations from scratch (destroys all existing data):
```bash
php artisan migrate:fresh
```

---

## 💻 Practical Task for Day 6
1. Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Configure `.env` database name to `pof_student_db`.
3. Create the `students` table migration using Artisan.
4. Run the migration and verify the new table inside phpMyAdmin.

---

## Output Screenshot
![Database Table in phpMyAdmin](screenshots/day6_output.png)
