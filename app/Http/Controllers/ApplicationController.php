<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of all applications
     */
    public function index()
    {
        return response()->json([
            'data' => Application::with(['student', 'scholarship'])->get(),
        ], 200);
    }

    /**
     * Store a newly created application
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'scholarship_id' => 'required|exists:scholarships,id',
            'status' => 'required|in:pending,approved,rejected',
            'application_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $application = Application::create($validated);

        return response()->json([
            'message' => 'Application created successfully',
            'data' => $application,
        ], 201);
    }

    /**
     * Display the specified application
     */
    public function show(string $id)
    {
        $application = Application::with(['student', 'scholarship'])->findOrFail($id);

        return response()->json([
            'data' => $application,
        ], 200);
    }

    /**
     * Update the specified application
     */
    public function update(Request $request, string $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|in:pending,approved,rejected',
            'remarks' => 'nullable|string',
        ]);

        $application->update($validated);

        return response()->json([
            'message' => 'Application updated successfully',
            'data' => $application,
        ], 200);
    }

    /**
     * Update application status
     */
    public function updateStatus(Request $request, string $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $application->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Application status updated successfully',
            'data' => $application,
        ], 200);
    }

    /**
     * Delete the specified application
     */
    public function destroy(string $id)
    {
        $application = Application::findOrFail($id);
        $application->delete();

        return response()->json([
            'message' => 'Application deleted successfully',
        ], 200);
    }
}
