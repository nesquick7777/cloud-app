<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $documents = $user->documents()->latest()->paginate(5);

        return view('documents.index', [
            'documents' => $documents,
            'user' => $user,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:102400'], // max 100 MB (Laravel ovdje broji u KB)
        ]);

        $user = $request->user();
        $file = $request->file('file');

        if ($file->getSize() > $user->remainingStorage()) {
            return back()->withErrors(['file' => 'Nemate dovoljno slobodnog prostora za ovu datoteku.']);
        }

        $path = $file->store('documents');

        $user->documents()->create([
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'extension' => strtolower($file->getClientOriginalExtension()),
            'size' => $file->getSize(),
        ]);

        return back()->with('success', 'Datoteka je uspješno uploadana.');
    }

    public function download(Request $request, Document $document)
    {
        $this->authorizeAccess($request, $document);

        return Storage::download($document->path, $document->original_name);
    }

    public function destroy(Request $request, Document $document)
    {
        $this->authorizeAccess($request, $document);

        Storage::delete($document->path);
        $document->delete();

        return back()->with('success', 'Datoteka je obrisana.');
    }

    private function authorizeAccess(Request $request, Document $document): void
    {
        $user = $request->user();

        if ($document->user_id !== $user->id && ! $user->hasRole('super_admin')) {
            abort(403);
        }
    }
}