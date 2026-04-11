<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReportController;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', function (Request $request) {
        return response()->json(['data' => $request->user()], 200);
    });
    Route::get('/auth/users', [AuthController::class, 'getAllUsers']);
    Route::post('/auth/users', [AuthController::class, 'addUser']);
    Route::put('/auth/users/{id}', [AuthController::class, 'editUser']);
    Route::delete('/auth/users/{id}', [AuthController::class, 'deleteUser']);

    Route::apiResource('students', StudentController::class);
    Route::apiResource('scholarships', ScholarshipController::class);
    Route::apiResource('applications', ApplicationController::class);
    Route::patch('/applications/{id}/status', [ApplicationController::class, 'updateStatus']);
    Route::apiResource('documents', DocumentController::class);
    Route::get('/documents/{id}/download', [DocumentController::class, 'download']);
    
    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/dashboard', [ReportController::class, 'dashboard']);
    Route::get('/reports/applicants', [ReportController::class, 'applicantsReport']);
    Route::get('/reports/applicants/export/pdf', [ReportController::class, 'exportApplicantsReportPdf']);
    Route::get('/reports/approved-scholars', [ReportController::class, 'approvedScholarsReport']);
    Route::get('/reports/approved-scholars/export/pdf', [ReportController::class, 'exportApprovedScholarsReportPdf']);
    Route::get('/reports/pending-applications', [ReportController::class, 'pendingApplicationsReport']);
    Route::get('/reports/{id}', [ReportController::class, 'show']);
    Route::delete('/reports/{id}', [ReportController::class, 'destroy']);
});
