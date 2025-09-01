<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentApiController extends Controller
{
    public function register1(Request $request)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'picture' => 'required|file|mimes:pdf,jpeg,png,jpg,gif|max:2048',
            'dob' => 'required|date',
            'birth_certificate' => 'required|file|mimes:pdf,jpeg,png,jpg,gif|max:2048',
        ]);

        // Store data in session
        $request->session()->put('api_register1', $validatedData);

        return response()->json([
            'message' => 'Step 1 completed successfully',
            'data' => $validatedData
        ], 200);
    }

    public function register2(Request $request)
    {
        $validatedData = $request->validate([
            'father_name' => 'required|string|max:255',
            'father_tel' => 'required|string|max:15',
            'mother_name' => 'required|string|max:255',
            'mother_tel' => 'required|string|max:15',
            'tutor_name' => 'required|string|max:255',
            'tutor_tel' => 'required|string|max:15',
            'urgence_tel' => 'required|string|max:15',
        ]);

        $request->session()->put('api_register2', $validatedData);

        return response()->json([
            'message' => 'Step 2 completed successfully',
            'data' => $validatedData
        ], 200);
    }

    public function register3(Request $request)
    {
        $validatedData = $request->validate([
            'school_name' => 'required|string|max:255',
            'academic_background' => 'required|in:GCE,BACC',
            'gce_alevel_papers' => 'nullable|array',
            'gce_alevel_grades' => 'nullable|array',
            'gce_olevel_papers' => 'nullable|array',
            'gce_olevel_grades' => 'nullable|array',
            'bacc_average' => 'nullable|numeric',
            'bacc_series' => 'nullable|string|max:255',
        ]);

        $request->session()->put('api_register3', $validatedData);

        return response()->json([
            'message' => 'Step 3 completed successfully',
            'data' => $validatedData
        ], 200);
    }

    public function register4(Request $request)
    {
        $validatedData = $request->validate([
            'field' => 'required|string|max:255',
            'speciality' => 'required|string|max:255',
        ]);

        $request->session()->put('api_register4', $validatedData);

        return response()->json([
            'message' => 'Step 4 completed successfully',
            'data' => $validatedData
        ], 200);
    }

    public function register5(Request $request)
    {
        $validatedData = $request->validate([
            'motivation_reason' => 'required|string',
        ]);

        $request->session()->put('api_register5', $validatedData);

        return response()->json([
            'message' => 'Step 5 completed successfully',
            'data' => $validatedData
        ], 200);
    }

    public function register6(Request $request)
    {
        $validatedData = $request->validate([
            'other_background' => 'nullable|string',
        ]);

        // Combine all steps
        $studentData = array_merge(
            $request->session()->get('api_register1', []),
            $request->session()->get('api_register2', []),
            $request->session()->get('api_register3', []),
            $request->session()->get('api_register4', []),
            $request->session()->get('api_register5', []),
            $validatedData
        );

        // Create student
        $student = Student::create($studentData);

        // Clear session data
        $request->session()->forget([
            'api_register1',
            'api_register2',
            'api_register3',
            'api_register4',
            'api_register5'
        ]);

        return response()->json([
            'message' => 'Registration completed successfully',
            'data' => $student
        ], 201);
    }
}