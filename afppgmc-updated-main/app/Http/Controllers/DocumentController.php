<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a list of documents for the logged-in user.
     */
    public function index()
    {
        $documents = Auth::user()->documents()->get(); // ✅ documents() relation exists

        // Generate next sequential document number for modal
        $lastDocument = Document::latest('id')->first();
        if ($lastDocument) {
            $lastNumber = (int) str_replace('DOC-', '', $lastDocument->document_number);
            $documentNumber = 'DOC-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $documentNumber = 'DOC-0001';
        }

        return view('documents.index', compact('documents', 'documentNumber'));
    }

    /**
     * Store a new document (from modal with file upload).
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|string|max:50',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:2048', // optional file
        ]);

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('documents', 'public');
        }

        // Generate sequential document number
        $lastDocument = Document::latest('id')->first();
        if ($lastDocument) {
            $lastNumber = (int) str_replace('DOC-', '', $lastDocument->document_number);
            $documentNumber = 'DOC-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $documentNumber = 'DOC-0001';
        }

        Document::create([
            'user_id' => Auth::id(),
            'document_number' => $documentNumber,
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'file_path' => $filePath,
        ]);

        return redirect()->route('document.index')->with('success', 'Document added successfully!');
    }

    /**
     * Display a single document.
     */
    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    /**
     * Show the edit form for a document.
     */
    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    /**
     * Update a document.
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|string|max:50',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:2048', // optional file
        ]);

        // Delete old file if new file uploaded
        if ($request->hasFile('file')) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            $document->file_path = $request->file('file')->store('documents', 'public');
        }

        $document->update([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'file_path' => $document->file_path,
        ]);

        return redirect()->route('document.index')->with('success', 'Document updated successfully!');
    }

    /**
     * Delete a document.
     */
    public function destroy(Document $document)
    {
        // Delete file if exists
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('document.index')->with('success', 'Document deleted successfully!');
    }
}
