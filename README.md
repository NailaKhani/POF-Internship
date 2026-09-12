# POF Internship 2026 - Laravel & Web Development Journey 🚀

Welcome to my internship repository! I am **Naila Bibi**, currently completing a Software Development Internship at **Pakistan Ordnance Factories (POF), Wah Cantt**.

---

## 📅 Internship Details

| Field | Details |
|---|---|
| **Organization** | Pakistan Ordnance Factories (POF), Wah Cantt |
| **Department** | IT / Software Development (POFIT) |
| **Duration** | 4 Weeks |
| **Core Focus** | PHP, Laravel, MVC Architecture, REST APIs, Sanctum Authentication |

---

## 📁 Repository Structure

```
POF-Internship/
│
├── schedule.md                         # Official 4-week training schedule
│
├── Week_1/                             # PHP & Laravel Fundamentals
│   └── (PHP basics, OOP, Laravel intro)
│
├── (Naila Bibi)Week-2.zip              # Week 2 - Laravel MVC & Blade
│
├── (Naila Bibi)Week-3/                 # Week 3 & 4 - Full Laravel App + REST API
│   ├── Week_3_Tasks/
│   │   └── Laravel_App/               # Complete Laravel Application
│   │       ├── app/
│   │       │   ├── Http/
│   │       │   │   ├── Controllers/
│   │       │   │   │   ├── Api/
│   │       │   │   │   │   ├── AuthController.php       # Sanctum Auth API
│   │       │   │   │   │   └── StudentApiController.php # Student CRUD API
│   │       │   │   │   ├── CourseController.php
│   │       │   │   │   └── StudentController.php
│   │       │   │   └── Resources/
│   │       │   │       ├── StudentResource.php          # API Resource
│   │       │   │       └── CourseResource.php           # API Resource
│   │       │   └── Models/
│   │       │       ├── Student.php                      # BelongsTo Course
│   │       │       ├── Course.php                       # HasMany Students
│   │       │       └── User.php                         # HasApiTokens (Sanctum)
│   │       └── routes/
│   │           ├── web.php
│   │           └── api.php                              # All API routes
│   │
│   ├── Week_3_Internship_Report.docx  # Week 3 official report
│   └── Week_4_Report.docx             # Week 4 official report
│
├── Project Proposal.docx              # Final project proposal
└── README.md
```

---

## 📚 Week-by-Week Progress

### ✅ Week 1 – PHP & Laravel Fundamentals (Day 1–5)
- PHP basics: variables, loops, functions, arrays, OOP
- Laravel installation via Composer
- MVC architecture concept
- Routing, Controllers, Views basics
- Blade templating introduction

### ✅ Week 2 – Laravel MVC & Blade (Day 6–10)
- Blade layouts, components, and template inheritance
- Forms and server-side validation
- CRUD operations (Create, Read, Update, Delete)
- Bootstrap 5 UI integration
- Student Management System built with full CRUD

### ✅ Week 3 – Database, Eloquent ORM & Advanced Features (Day 11–15)
- MySQL database setup with XAMPP
- Migrations and seeders
- Eloquent ORM: models, relationships (BelongsTo, HasMany)
- File uploads (profile images)
- Search and pagination
- Resource Controllers and Route Model Binding
- Complete Student Module with Course relationship

### ✅ Week 4 – Laravel REST API Development (Day 16–20)

| Day | Topics | Status |
|---|---|---|
| Day 16 | REST API Fundamentals, HTTP Methods, API Routes, JSON Responses | ✅ Done |
| Day 17 | API CRUD with Validation, Postman Testing | ✅ Done |
| Day 18 | API Authentication using Sanctum, API Tokens, Protected Routes | ✅ Done |
| Day 19 | API Resources, Relationships, Error Handling, Status Codes | ✅ Done |
| Day 20 | Mini API Project, API Documentation, Testing & Best Practices | ✅ Done |

---

## 🔌 REST API Endpoints (Week 4)

### Authentication (Public)
| Method | Endpoint | Description |
|---|---|---|
| `POST` | `/api/register` | Register new user — returns Bearer token |
| `POST` | `/api/login` | Login — returns Bearer token |
| `POST` | `/api/logout` | Logout — invalidates token (Auth required) |

### Students (🔒 Protected — Bearer Token Required)
| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/students` | Get all students with course info |
| `GET` | `/api/students/{id}` | Get a single student by ID |
| `POST` | `/api/students` | Create a new student |
| `PUT` | `/api/students/{id}` | Update an existing student |
| `DELETE` | `/api/students/{id}` | Delete a student |

---

## 🏗️ Final Project Features

- [x] Authentication (Register / Login / Logout)
- [x] Dashboard
- [x] Student CRUD (Web + API)
- [x] Course CRUD
- [x] File Upload (Profile Images)
- [x] Search & Pagination
- [x] REST API with JSON responses
- [x] Sanctum Token Authentication
- [x] API Resources (clean response formatting)
- [x] API Documentation

---

## 🛠️ Tech Stack & Tools

| Category | Technology |
|---|---|
| **Language** | PHP 8.2 |
| **Framework** | Laravel 12.x |
| **Authentication** | Laravel Sanctum |
| **Database** | MySQL 8.x |
| **Local Server** | XAMPP |
| **API Testing** | Postman |
| **Frontend** | Blade, Bootstrap 5 |
| **Version Control** | Git & GitHub |
| **Editor** | Visual Studio Code |
| **Package Manager** | Composer |

---

## 🧠 Key Concepts Learned

- RESTful API design principles
- Token-based authentication with Laravel Sanctum
- API Resources for clean JSON output
- Eloquent ORM relationships (BelongsTo, HasMany)
- Eager loading to prevent N+1 query problem
- HTTP Status Codes (200, 201, 401, 404, 422)
- Server-side validation and error handling
- Postman for API testing

---

*Documenting my journey to become a better software engineer. Happy Coding!* ✨

**Naila Bibi** | POF Internship 2026
