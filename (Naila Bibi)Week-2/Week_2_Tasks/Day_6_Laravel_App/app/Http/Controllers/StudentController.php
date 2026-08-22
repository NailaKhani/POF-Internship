<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // READ - List all students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // CREATE - Show form
    public function create()
    {
        return view('students.create');
    }

    // CREATE - Save to database
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email',
            'age'    => 'required|integer|min:5',
            'course' => 'required|string',
        ]);

        Student::create($request->all());

        return redirect('/students')->with('success', 'Student registered successfully!');
    }

    // UPDATE - Show edit form
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // UPDATE - Save changes
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email,' . $id,
            'age'    => 'required|integer|min:5',
            'course' => 'required|string',
        ]);

        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect('/students')->with('success', 'Student updated successfully!');
    }

    // DELETE - Remove student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }
}
