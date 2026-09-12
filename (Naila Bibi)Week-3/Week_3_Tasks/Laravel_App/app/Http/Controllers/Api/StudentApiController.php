<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class StudentApiController extends Controller
{
    /**
     * Day 16 & 19: Get all students with course relationship (eager loaded)
     */
    public function index(): JsonResponse
    {
        $students = Student::with('course')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Students retrieved successfully',
            'count'   => $students->count(),
            'data'    => StudentResource::collection($students),
        ], 200);
    }

    /**
     * Day 16 & 19: Get a single student with course relationship
     */
    public function show(int $id): JsonResponse
    {
        $student = Student::with('course')->find($id);

        // Day 19: Proper 404 Error Handling
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Student retrieved successfully',
            'data'    => new StudentResource($student),
        ], 200);
    }

    /**
     * Day 17 & 19: Create a new student with validation & proper error handling
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name'          => 'required|string|max:255',
                'email'         => 'required|email|unique:students,email',
                'age'           => 'required|integer|min:1|max:120',
                'course_id'     => 'required|exists:courses,id',
                'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // Handle optional image upload
            if ($request->hasFile('profile_image')) {
                $validated['profile_image'] = $request->file('profile_image')
                    ->store('profile_images', 'public');
            }

            $student = Student::create($validated);
            // Load the course relationship for the response
            $student->load('course');

            return response()->json([
                'success' => true,
                'message' => 'Student created successfully',
                'data'    => new StudentResource($student),
            ], 201);

        } catch (ValidationException $e) {
            // Day 19: Clean validation error response
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Day 17 & 19: Update an existing student with validation & error handling
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $student = Student::find($id);

        // Day 19: Proper 404 Error Handling
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
            ], 404);
        }

        try {
            $validated = $request->validate([
                'name'          => 'sometimes|required|string|max:255',
                'email'         => 'sometimes|required|email|unique:students,email,' . $id,
                'age'           => 'sometimes|required|integer|min:1|max:120',
                'course_id'     => 'sometimes|required|exists:courses,id',
                'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // Handle optional image upload
            if ($request->hasFile('profile_image')) {
                $validated['profile_image'] = $request->file('profile_image')
                    ->store('profile_images', 'public');
            }

            $student->update($validated);
            $student->load('course');

            return response()->json([
                'success' => true,
                'message' => 'Student updated successfully',
                'data'    => new StudentResource($student),
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Day 17 & 19: Delete a student with proper error handling
     */
    public function destroy(int $id): JsonResponse
    {
        $student = Student::find($id);

        // Day 19: Proper 404 Error Handling
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully',
        ], 200);
    }
}
