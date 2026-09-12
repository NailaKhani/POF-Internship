# Day 11: Eloquent Relationships (Students & Courses)

## 1. What are Eloquent Relationships?
In a real-world application, tables in a database are rarely completely independent. They relate to each other. For example:
- A **Course** has many **Students** (One-to-Many)
- A **Student** belongs to a **Course** (One-to-Many Inverse)

Eloquent makes managing these relationships incredibly easy.

## 2. Setting Up the Database

First, we need a `courses` table and we need to update our `students` table to link to it.

1. **Create the Course Model and Migration:**
   ```bash
   php artisan make:model Course -m
   ```
2. **Update the courses migration:**
   ```php
   $table->string('title');
   $table->text('description')->nullable();
   ```
3. **Link Students to Courses:**
   We need to add a `course_id` to the `students` table and remove the old text-based `course` column.
   ```bash
   php artisan make:migration add_course_id_to_students_table
   ```
   ```php
   // Inside the new migration:
   $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
   $table->dropColumn('course');
   ```

## 3. Defining Relationships in Models

**In `app/Models/Course.php` (A course has many students):**
```php
public function students()
{
    return $this->hasMany(Student::class);
}
```

**In `app/Models/Student.php` (A student belongs to a course):**
```php
public function course()
{
    return $this->belongsTo(Course::class);
}
```

## 4. Using the Relationships

Instead of manually querying the database for related data, we can now use Eloquent's dynamic properties:

**Fetching a Student's Course Name:**
```php
// Instead of $student->course, which used to be a string
echo $student->course->title; 
```

**Fetching all Students in a Course:**
```php
$course = Course::find(1);
foreach ($course->students as $student) {
    echo $student->name;
}
```

## 5. What We Built Today
- Created the `Course` model and database table.
- Upgraded the `students` table to use a `course_id` foreign key.
- Populated some dummy courses using Tinker.
- Updated the Student Registration/Edit forms to use a `<select>` dropdown populated from the `courses` table.
- Updated the Student List table to display `$student->course->title`.
