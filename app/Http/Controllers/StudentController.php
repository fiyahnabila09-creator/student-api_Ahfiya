<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students - List all students
    public function index()
    {
        $students = Student::all();
        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

    // GET /api/students/{id} - Get student by ID
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $student
        ]);
    }

    // POST /api/students - Create a student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nim' => 'required|string|unique:students',
            'email' => 'required|email|unique:students',
            'major' => 'required|string',
        ]);

        $student = Student::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $student
        ], 201);
    }

    // PUT /api/students/{id} - Update a student
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string',
            'nim' => 'required|string|unique:students,nim,' . $id,
            'email' => 'required|email|unique:students,email,' . $id,
            'major' => 'required|string',
        ]);

        $student->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $student
        ]);
    }

    // DELETE /api/students/{id} - Delete a student
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully'
        ]);
    }
}