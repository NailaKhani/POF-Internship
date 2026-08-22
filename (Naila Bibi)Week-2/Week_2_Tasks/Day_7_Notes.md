# Day 7: Models & Eloquent ORM

**Date:** 19-Aug-2026  
**Topic:** What is Eloquent ORM, Active Record Pattern, Creating Models, and Interacting with the Database  

---

## 1. What is Eloquent ORM?
ORM stands for **Object-Relational Mapping**. It is a technique that lets you query and manipulate data from a database using an object-oriented paradigm.

Laravel's built-in ORM is called **Eloquent**. 
- In traditional PHP, you write raw SQL queries like: `SELECT * FROM students;`
- In Laravel Eloquent, you simply write: `Student::all();`

Eloquent makes database operations extremely simple, readable, and secure against SQL injection attacks.

---

## 2. Active Record Pattern
Eloquent uses the **Active Record architectural pattern**. In this pattern:
- A **Model** class represents a database **table** (e.g., `Student` model represents the `students` table).
- An **Instance** of the model represents a single **row** in that table.
- Model **Properties** represent table **columns** (e.g., `$student->name`, `$student->email`).

### Laravel Naming Conventions:
Laravel uses smart pluralization conventions to map models to tables:
- Model Name: `Student` (Singular, CamelCase)
- Table Name: `students` (Plural, snake_case)

---

## 3. Creating a Model
To create a Model in Laravel, use the Artisan command:
```bash
php artisan make:model Student
```
This creates a clean PHP class in `app/Models/Student.php`.

### Mass Assignment ($fillable):
By default, Laravel protects your database from "mass assignment" security vulnerabilities. If you want to insert data in bulk using `Student::create(...)`, you must specify which columns are allowed to be filled inside your Model class:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // Define which columns can be filled in bulk
    protected $fillable = ['name', 'email', 'age', 'course'];
}
```

---

## 4. Database Interactions (CRUD Basics)

We can interact with our database using Eloquent methods inside Controllers, or quickly test queries using **Laravel Tinker** (`php artisan tinker`).

### Insert Data (Create)
```php
// Method 1: Using create()
Student::create([
    'name' => 'Naila Bibi',
    'email' => 'naila@example.com',
    'age' => 22,
    'course' => 'Laravel Development'
]);

// Method 2: Instantiating and saving
$student = new Student();
$student->name = 'Babar';
$student->email = 'babar@example.com';
$student->age = 24;
$student->course = 'Database Systems';
$student->save();
```

### Fetch Data (Read)
```php
$allStudents = Student::all(); // Fetch all rows

$student = Student::find(1); // Fetch student with ID 1

$laravelStudents = Student::where('course', 'Laravel Development')->get(); // Using where clause
```

### Update Data (Update)
```php
$student = Student::find(1);
$student->age = 23; // Modify age property
$student->save();   // Persist changes to database
```

### Delete Data (Delete)
```php
$student = Student::find(1);
$student->delete(); // Remove row from database
```

---

## 💻 Practical Task for Day 7
1. Run `php artisan make:model Student` to create the Model.
2. Edit the Model file to include the `$fillable` array.
3. Open Tinker (`php artisan tinker`) and insert 2 dummy student records.
4. Retrieve the students using Tinker and verify they are saved.

---

## Output Screenshot
![Database Records inserted via Tinker](screenshots/day7_output.png)
