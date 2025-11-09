<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\PermissionRequest;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with('uploader')->latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function personal()
    {
        $documents = Document::where('uploader_id', Auth::id())->latest()->get();
        return view('documents.personal', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file',
            'status' => 'required|in:umum,rahasia',
        ]);

        try {
            $file = $request->file('file');

            // generate unique filename to avoid collisions and preserve extension
            $ext = $file->getClientOriginalExtension();
            $filename = uniqid('doc_') . '_' . time() . ($ext ? '.' . $ext : '');
            $path = $file->storeAs('documents', $filename);

            if (!Storage::exists($path)) {
                Log::error('Failed to store uploaded file', ['path' => $path]);
                return back()->withErrors(['file' => 'Gagal menyimpan file di server. Silakan coba lagi.']);
            }

            $doc = Document::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'file_path' => $path,
                'uploader_id' => Auth::id(),
                'status' => $data['status'],
            ]);

            return redirect()->route('documents.personal')->with('status', 'Dokumen berhasil diupload');
        } catch (\Exception $e) {
            Log::error('Upload exception', ['message' => $e->getMessage()]);
            return back()->withErrors(['file' => 'Terjadi kesalahan saat mengupload file: ' . $e->getMessage()]);
        }
    }

    public function show(Document $document)
    {
        $user = Auth::user();

        // determine whether the user is allowed to access document actions (download)
        $allowed = true;
        if ($document->status === 'rahasia') {
            $allowed = $this->checkDownloadAllowed($document, $user);
            if ($user && ($user->role === 'admin' || $user->id === $document->uploader_id)) {
                $allowed = true;
            }
        }

        // Preview feature removed; render simple document view with download option
        return view('documents.preview', compact('document', 'allowed'));
    }

    /**
     * Serve a file inline for embedding in an iframe (PDFs/images).
     */
    public function inline(Document $document)
    {
        $path = $document->file_path;
        
        // Generate public URL if file exists
        if (Storage::exists($path)) {
            try {
                // If file is in storage/app/public, get its public URL
                if (Storage::disk('public')->exists($path)) {
                    return redirect(Storage::disk('public')->url($path));
                }
                
                // For private storage, serve through controller
                $full = storage_path('app/' . $path);
                $mime = mime_content_type($full) ?: 'application/octet-stream';
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                // Handle PDF files
                if ($extension === 'pdf' || $mime === 'application/pdf') {
                    return response()->file($full, [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => 'inline; filename="' . $document->title . '.pdf"',
                    ]);
                }
                
                // Handle images
                if (str_starts_with($mime, 'image/')) {
                    return response()->file($full, [
                        'Content-Type' => $mime,
                        'Content-Disposition' => 'inline; filename="' . $document->title . '.' . $extension . '"',
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Preview error: ' . $e->getMessage());
            }
        }

        // If anything fails, show not found
        abort(404, 'File tidak dapat ditampilkan');
    }

    protected function checkDownloadAllowed(Document $document, $user)
    {
        if (!$user) return false;
        if ($user->role === 'admin') return true;
        if ($user->id === $document->uploader_id) return true;

        // check approved permission_request
        $pr = PermissionRequest::where('document_id', $document->id)
            ->where('requester_id', $user->id)
            ->where('status', 'approved')
            ->where('used', false)
            ->first();

        return (bool) $pr;
    }

    public function download(Document $document)
    {
        $user = Auth::user();

        $path = $document->file_path;
        // try to serve using Storage::download first, but be defensive and try alternative paths if needed
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $downloadName = $document->title . ($extension ? '.' . $extension : '');

        // authorization checks for private documents
        if ($document->status === 'rahasia') {
            if (! $user) {
                return redirect()->route('login');
            }
            if (! ($user->role === 'admin' || $user->id === $document->uploader_id)) {
                $pr = PermissionRequest::where('document_id', $document->id)
                    ->where('requester_id', $user->id)
                    ->where('status', 'approved')
                    ->where('used', false)
                    ->first();
                if (! $pr) {
                    return redirect()->route('documents.show', $document)->withErrors(['permission' => 'Anda belum memiliki izin untuk mengunduh dokumen ini. Silakan minta perizinan.']);
                }
                // mark one-time permission as used
                $pr->used = true;
                $pr->save();
            }
        }

        // attempt to download via Storage facade (preferred)
        try {
            if (Storage::exists($path)) {
                return Storage::download($path, $downloadName);
            }
        } catch (\Exception $e) {
            Log::warning('Storage::download failed', ['path' => $path, 'error' => $e->getMessage(), 'document_id' => $document->id]);
        }

        // fallback: check common filesystem locations
        $candidates = [
            storage_path('app/' . $path),
            storage_path('app/public/' . $path),
            public_path('storage/' . $path),
        ];

        foreach ($candidates as $candidate) {
            if (file_exists($candidate)) {
                return response()->download($candidate, $downloadName);
            }
        }

        Log::warning('Requested file missing for download (all checks failed)', ['path' => $path, 'document_id' => $document->id]);
        return back()->withErrors(['file' => 'File tidak ditemukan di server. Silakan hubungi administrator atau upload ulang dokumen.']);
    }

    public function edit(Document $document)
    {
        $user = Auth::user();
        
        // only document owner can edit
        if ($user->id !== $document->uploader_id) {
            return back()->withErrors(['permission' => 'Anda hanya dapat mengedit dokumen yang Anda upload.']);
        }

        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $user = Auth::user();
        
        // only document owner can update
        if ($user->id !== $document->uploader_id) {
            return back()->withErrors(['permission' => 'Anda hanya dapat mengedit dokumen yang Anda upload.']);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:umum,rahasia',
        ]);

        $document->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => $data['status']
        ]);

        return redirect()->route('documents.personal')
            ->with('status', 'Dokumen berhasil diupdate');
    }

    /**
     * Delete a document (uploader or admin).
     */
    public function destroy(Document $document)
    {
        $user = Auth::user();

        // only uploader or admin can delete
        if ($user->role !== 'admin' && $user->id !== $document->uploader_id) {
            return back()->withErrors(['permission' => 'Anda tidak berwenang menghapus dokumen ini.']);
        }

        // delete file if exists
        if ($document->file_path && Storage::exists($document->file_path)) {
            Storage::delete($document->file_path);
        }

        $document->delete();

        // redirect to appropriate page
        if ($user->role === 'admin') {
            return redirect()->route('admin.documents')->with('status', 'Dokumen dihapus');
        }

        return redirect()->route('documents.personal')->with('status', 'Dokumen dihapus');
    }
}
