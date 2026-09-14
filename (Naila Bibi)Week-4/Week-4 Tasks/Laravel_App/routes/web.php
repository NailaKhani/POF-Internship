<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// =============================================
// PUBLIC ROUTES (No login required)
// =============================================
Route::get('/', function () {
    return view('home', [
        'title'    => 'Home',
        'greeting' => '🏭 POFIT Student Portal',
        'subtitle' => 'Pakistan Ordnance Factories — Student Management System',
        'features' => [
            ['icon' => '🎓', 'title' => 'Student Registration', 'desc' => 'Students can register themselves with name, email, age and course.'],
            ['icon' => '📚', 'title' => 'Course Tracking',      'desc' => 'Organize students by course with smart dropdown.'],
            ['icon' => '🔒', 'title' => 'Admin Management',     'desc' => 'Secure admin panel to manage all student records.'],
        ],
    ]);
});

Route::get('/about', function () {
    return view('about', [
        'title' => 'About Intern',
        'intern' => [
            'name'       => 'Naila Bibi',
            'role'       => 'Web Development Intern',
            'department' => 'POFIT',
            'duration'   => '4 Weeks',
            'skills'     => ['HTML', 'CSS', 'Bootstrap', 'PHP', 'Laravel', 'MySQL']
        ],
        'schedule' => [
            'Week 1' => 'Laravel Basics & Routing',
            'Week 2' => 'Controllers, Views & Blade Components',
            'Week 3' => 'Eloquent ORM, Authentication & Middleware',
            'Week 4' => 'REST APIs & Sanctum'
        ]
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        'title'   => 'Contact Us',
        'address' => 'Pakistan Ordnance Factories (POF), Wah Cantt, Pakistan',
        'dept'    => 'POF Institute of Technology (POFIT)',
        'email'   => 'info@pof.gov.pk',
        'phone'   => '+92 51 9055 12345'
    ]);
});

// Public Student Self-Registration (No login needed)
Route::get('/register-student', [StudentController::class, 'publicCreate'])->name('student.public.create');
Route::post('/register-student', [StudentController::class, 'publicStore'])->name('student.public.store');

// =============================================
// ADMIN ONLY ROUTES (Login + Admin role)
// =============================================

// Dashboard (Admin only)
Route::get('/dashboard', function (Request $request) {
    $search   = $request->get('search', '');
    $students = Student::with('course')
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(5)
        ->withQueryString(); // keep ?search= in pagination links

    return view('dashboard', compact('students', 'search'));
})->middleware(['auth', 'admin'])->name('dashboard');

// Profile (Admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Students CRUD (Admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('students', StudentController::class);
});

require __DIR__.'/auth.php';
