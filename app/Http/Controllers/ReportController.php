<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Report;
use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display a listing of all reports
     */
    public function index()
    {
        return response()->json([
            'data' => Report::all(),
        ], 200);
    }

    /**
     * Generate an applicants report
     */
    public function applicantsReport()
    {
        $applications = Application::with(['student', 'scholarship'])->get();

        $report = Report::create([
            'title' => 'Applicants Report',
            'type' => 'applicants',
            'generated_date' => now(),
            'data' => $applications->toArray(),
        ]);

        return response()->json([
            'message' => 'Applicants report generated successfully',
            'data' => $report,
        ], 201);
    }

    /**
     * Generate an approved scholars report
     */
    public function approvedScholarsReport()
    {
        $approvedApplications = Application::where('status', 'approved')
            ->with(['student', 'scholarship'])
            ->get();

        $report = Report::create([
            'title' => 'Approved Scholars Report',
            'type' => 'approved_scholars',
            'generated_date' => now(),
            'data' => $approvedApplications->toArray(),
        ]);

        return response()->json([
            'message' => 'Approved scholars report generated successfully',
            'data' => $report,
        ], 201);
    }

    /**
     * Generate a pending applications report
     */
    public function pendingApplicationsReport()
    {
        $pendingApplications = Application::where('status', 'pending')
            ->with(['student', 'scholarship'])
            ->get();

        $report = Report::create([
            'title' => 'Pending Applications Report',
            'type' => 'pending_applications',
            'generated_date' => now(),
            'data' => $pendingApplications->toArray(),
        ]);

        return response()->json([
            'message' => 'Pending applications report generated successfully',
            'data' => $report,
        ], 201);
    }

    /**
     * Get dashboard statistics
     */
    public function dashboard()
    {
        $totalApplicants = Application::count();
        $approvedCount = Application::where('status', 'approved')->count();
        $pendingCount = Application::where('status', 'pending')->count();
        $rejectedCount = Application::where('status', 'rejected')->count();

        return response()->json([
            'total_applicants' => $totalApplicants,
            'approved_applications' => $approvedCount,
            'pending_applications' => $pendingCount,
            'rejected_applications' => $rejectedCount,
        ], 200);
    }

    /**
     * Display the specified report
     */
    public function show(string $id)
    {
        $report = Report::findOrFail($id);

        return response()->json([
            'data' => $report,
        ], 200);
    }

    /**
     * Delete the specified report
     */
    public function destroy(string $id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        return response()->json([
            'message' => 'Report deleted successfully',
        ], 200);
    }
}
