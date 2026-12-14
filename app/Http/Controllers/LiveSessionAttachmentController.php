<?php

namespace App\Http\Controllers;

use App\Models\LiveSession;
use App\Models\LiveSessionAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LiveSessionAttachmentController extends Controller
{
    private function authorizeSessionAccess(
        Request $request,
        LiveSession $liveSession
    ): bool {
        $user = $request->user();

        $liveSession->loadMissing('course');

        if (!$liveSession->course) {
            abort(404, 'Course not found.');
        }

        if ($user->isSuperAdmin()) {
            return false;
        }

        if ($user->isInstitutionAdmin()) {
            abort_unless(
                $liveSession->course->institution_id == $user->institution_id,
                403
            );

            return false;
        }

        if ($user->isInstructor()) {
            abort_unless(
                $liveSession->instructor_id == $user->id,
                403
            );

            return true;
        }

        abort(403, 'You are not authorized to access this session.');
    }

    private function getAttachmentPath(
        LiveSession $liveSession,
        LiveSessionAttachment $attachment
    ): string {
        abort_unless(
            $attachment->live_session_id == $liveSession->id,
            404
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($attachment->file_path),
            404,
            'Attachment file not found.'
        );

        $absolutePath = $disk->path($attachment->file_path);

        abort_unless(
            is_file($absolutePath) && is_readable($absolutePath),
            404,
            'Attachment file is not readable.'
        );

        return $absolutePath;
    }

    private function getPreviewMimeType(string $extension): ?string
    {
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
        ];

        return $mimeTypes[strtolower($extension)] ?? null;
    }

    public function store(Request $request, LiveSession $liveSession)
    {
        $canUpload = $this->authorizeSessionAccess(
            $request,
            $liveSession
        );

        abort_unless(
            $canUpload,
            403,
            'Only the assigned instructor can upload attachments.'
        );

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'attachment' => [
                'required',
                'file',
                'max:20480',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png',
            ],
        ]);

        $file = $request->file('attachment');

        $storedPath = $file->store(
            'live-session-attachments/' . $liveSession->id,
            'local'
        );

        if (!$storedPath) {
            return back()->withErrors([
                'attachment' => 'Unable to save the uploaded file.',
            ]);
        }

        $liveSession->attachments()->create([
            'uploaded_by' => $request->user()->id,
            'title' => $validated['title'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'file_type' => $file->getMimeType()
                ?? 'application/octet-stream',
            'file_size' => $file->getSize(),
        ]);

        return back()->with(
            'success',
            'Attachment uploaded successfully.'
        );
    }

    public function download(
        Request $request,
        LiveSession $liveSession,
        LiveSessionAttachment $attachment
    ): BinaryFileResponse {
        $this->authorizeSessionAccess($request, $liveSession);

        $absolutePath = $this->getAttachmentPath(
            $liveSession,
            $attachment
        );

        return response()->download(
            $absolutePath,
            $attachment->file_name,
            [
                'Content-Type' => 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
            ]
        );
    }

    public function preview(
        Request $request,
        LiveSession $liveSession,
        LiveSessionAttachment $attachment
    ) {
        $this->authorizeSessionAccess($request, $liveSession);

        $absolutePath = $this->getAttachmentPath(
            $liveSession,
            $attachment
        );

        $extension = strtolower(
            pathinfo($attachment->file_name, PATHINFO_EXTENSION)
        );

        $mimeType = $this->getPreviewMimeType($extension);

        abort_unless(
            $mimeType !== null,
            415,
            'Preview is not available for this file type.'
        );

        return response()->file(
            $absolutePath,
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' .
                    addslashes(basename($attachment->file_name)) . '"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
            ]
        );
    }

    public function destroy(
        Request $request,
        LiveSession $liveSession,
        LiveSessionAttachment $attachment
    ) {
        $canUpload = $this->authorizeSessionAccess(
            $request,
            $liveSession
        );

        abort_unless($canUpload, 403);

        abort_unless(
            $attachment->live_session_id == $liveSession->id,
            404
        );

        Storage::disk('local')->delete($attachment->file_path);

        $attachment->delete();

        return back()->with(
            'success',
            'Attachment deleted successfully.'
        );
    }
}
