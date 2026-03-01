<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        return \response()->json(Student::all());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'age' => ['nullable', 'integer', 'min:0'],
        ]);

        $student = Student::create($data);

        return \response()->json($student, Response::HTTP_CREATED);
    }

    public function show(Student $student): JsonResponse
    {
        return \response()->json($student);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:students,email,' . $student->id],
            'age' => ['nullable', 'integer', 'min:0'],
        ]);

        $student->update($data);

        return \response()->json($student);
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return \response()->json(null, Response::HTTP_NO_CONTENT);
    }
}

