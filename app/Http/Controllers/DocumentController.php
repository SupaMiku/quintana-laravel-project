<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of all documents
     */
    public function index()
    {
        return response()->json([
            'data' => Document::with(['student', 'application'])->get(),
        ], 200);
    }

    /**
     * Store a newly created document (file upload)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'application_id' => 'nullable|exists:applications,id',
            'document_type' => 'required|in:certificate_of_registration,id_picture,certificate_of_indigency,other',
            'file' => 'required|file|max:5120',
        ]);

        $filePath = $request->file('file')->store('documents', 'public');

        $document = Document::create([
            'student_id' => $validated['student_id'],
            'application_id' => $validated['application_id'] ?? null,
            'document_type' => $validated['document_type'],
            'file_path' => $filePath,
            'upload_date' => now(),
        ]);

        return response()->json([
            'message' => 'Document uploaded successfully',
            'data' => $document,
        ], 201);
    }

    /**
     * Display the specified document
     */
    public function show(string $id)
    {
        $document = Document::with(['student', 'application'])->findOrFail($id);

        return response()->json([
            'data' => $document,
        ], 200);
    }

    /**
     * Download a document
     */
    public function download(string $id)
    {
        $document = Document::findOrFail($id);

        if (!Storage::disk('public')->exists($document->file_path)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return Storage::disk('public')->download($document->file_path);
    }

    /**
     * Delete the specified document
     */
    public function destroy(string $id)
    {
        $document = Document::findOrFail($id);

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'message' => 'Document deleted successfully',
        ], 200);
    }
}
