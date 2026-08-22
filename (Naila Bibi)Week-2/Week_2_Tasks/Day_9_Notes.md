# Day 9: Complete CRUD Operations

## What is CRUD?
CRUD stands for the four basic operations we perform on database data:
| Operation | HTTP Method | Description |
|-----------|------------|-------------|
| **C**reate | POST | Add new record |
| **R**ead | GET | Show/List records |
| **U**pdate | PUT/PATCH | Edit a record |
| **D**elete | DELETE | Remove a record |

## Routes for CRUD (Resource Routes)
Instead of writing 4+ routes manually, Laravel provides a shortcut called **Resource Routes**:
```php
Route::resource('students', StudentController::class);
```
This single line creates all 7 routes automatically:
| URL | Method | Action | Purpose |
|-----|--------|--------|---------|
| /students | GET | index | List all students |
| /students/create | GET | create | Show create form |
| /students | POST | store | Save new student |
| /students/{id} | GET | show | View one student |
| /students/{id}/edit | GET | edit | Show edit form |
| /students/{id} | PUT | update | Update student |
| /students/{id} | DELETE | destroy | Delete student |

## Controller Methods
```php
// Show all students
public function index() { ... }

// Show create form
public function create() { ... }

// Save new student
public function store(Request $request) { ... }

// Edit form
public function edit($id) { ... }

// Update student
public function update(Request $request, $id) { ... }

// Delete student
public function destroy($id) { ... }
```

## Practical Result
A fully working Student Management System with:
- A list page showing all students
- Add, Edit, and Delete buttons for each student
