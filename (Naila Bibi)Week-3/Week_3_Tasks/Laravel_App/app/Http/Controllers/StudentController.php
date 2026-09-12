<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // =============================================
    // ADMIN CRUD METHODS
    // =============================================

    // READ - List all students
    public function index()
    {
        return redirect()->route('dashboard');
    }

    // CREATE - Show admin form
    public function create()
    {
        $courses = Course::all();
        return view('students.create', compact('courses'));
    }

    // CREATE - Admin saves student
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:students,email',
            'age'         => 'required|integer|min:5',
            'course_id'   => 'nullable',
            'custom_course' => 'nullable|string|max:255',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $courseId = $this->resolveCourse($request);

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('students', 'public');
        }

        Student::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'age'           => $request->age,
            'course_id'     => $courseId,
            'profile_image' => $imagePath,
        ]);

        return redirect('/dashboard')->with('success', 'Student registered successfully!');
    }

    // UPDATE - Show edit form (Route Model Binding)
    public function edit(Student $student)
    {
        $courses = Course::all();
        return view('students.edit', compact('student', 'courses'));
    }

    // UPDATE - Save changes (Route Model Binding)
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:students,email,' . $student->id,
            'age'           => 'required|integer|min:5',
            'course_id'     => 'nullable',
            'custom_course' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $courseId = $this->resolveCourse($request);

        $imagePath = $student->profile_image;
        if ($request->hasFile('profile_image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('profile_image')->store('students', 'public');
        }

        $student->update([
            'name'          => $request->name,
            'email'         => $request->email,
            'age'           => $request->age,
            'course_id'     => $courseId,
            'profile_image' => $imagePath,
        ]);

        return redirect('/dashboard')->with('success', 'Student updated successfully!');
    }

    // DELETE (Route Model Binding)
    public function destroy(Student $student)
    {
        if ($student->profile_image && Storage::disk('public')->exists($student->profile_image)) {
            Storage::disk('public')->delete($student->profile_image);
        }
        $student->delete();
        return redirect('/dashboard')->with('success', 'Student deleted successfully!');
    }

    // =============================================
    // PUBLIC STUDENT SELF-REGISTRATION
    // =============================================

    // Show public registration form
    public function publicCreate()
    {
        $courses = Course::all();
        return view('students.public-register', compact('courses'));
    }

    // Save public student registration
    public function publicStore(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:students,email',
            'age'           => 'required|integer|min:5|max:100',
            'course_id'     => 'nullable',
            'custom_course' => 'nullable|string|max:255',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $courseId = $this->resolveCourse($request);

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('students', 'public');
        }

        Student::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'age'           => $request->age,
            'course_id'     => $courseId,
            'profile_image' => $imagePath,
        ]);

        return redirect()->route('student.public.create')
            ->with('success', '🎉 Registration successful! Your record has been submitted.');
    }

    // =============================================
    // HELPER: Handle "Other" course option
    // =============================================
    private function resolveCourse(Request $request): ?int
    {
        // If "other" was selected and a custom course name was provided
        if ($request->course_id === 'other' && !empty($request->custom_course)) {
            $course = Course::firstOrCreate(['title' => trim($request->custom_course)]);
            return $course->id;
        }

        return $request->course_id ?: null;
    }
}
