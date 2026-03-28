<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    /**
     * Display a listing of all scholarships
     */
    public function index()
    {
        return response()->json([
            'data' => Scholarship::all(),
        ], 200);
    }

    /**
     * Store a newly created scholarship
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'slots' => 'required|integer|min:1',
        ]);

        $scholarship = Scholarship::create($validated);

        return response()->json([
            'message' => 'Scholarship created successfully',
            'data' => $scholarship,
        ], 201);
    }

    /**
     * Display the specified scholarship
     */
    public function show(string $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return response()->json([
            'data' => $scholarship,
        ], 200);
    }

    /**
     * Update the specified scholarship
     */
    public function update(Request $request, string $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'slots' => 'sometimes|integer|min:1',
        ]);

        $scholarship->update($validated);

        return response()->json([
            'message' => 'Scholarship updated successfully',
            'data' => $scholarship,
        ], 200);
    }

    /**
     * Delete the specified scholarship
     */
    public function destroy(string $id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return response()->json([
            'message' => 'Scholarship deleted successfully',
        ], 200);
    }
}

