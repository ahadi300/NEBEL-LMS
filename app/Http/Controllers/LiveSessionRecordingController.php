<?php

namespace App\Http\Controllers;

use App\Models\LiveSession;
use App\Models\LiveSessionRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LiveSessionRecordingController extends Controller
{
    private string $disk = 'local';

    /**
     * Upload a manual MP4 recording.
     */
    public function store(Request $request, LiveSession $liveSession)
    {
        $user = $request->user();

        if (!$user->isInstructor()) {
            abort(403, 'Only the assigned instructor can upload recordings.');
        }

        if ($liveSession->instructor_id != $user->id) {
            abort(403, 'You are not authorized to upload recordings for this session.');
        }

        if ($liveSession->status === 'cancelled') {
            abort(403, 'Recordings cannot be uploaded to a cancelled session.');
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'recording' => [
                'required',
                'file',
                'mimes:mp4',
                'max:256000',
            ],
        ]);

        $file = $request->file('recording');

        $filePath = $file->store(
            'live-session-recordings/' . $liveSession->id,
            $this->disk
        );

        if (!$filePath) {
            return back()->withErrors([
                'recording' => 'The recording could not be saved. Please try again.',
            ]);
        }

        LiveSessionRecording::create([
            'live_session_id' => $liveSession->id,
            'uploaded_by' => $user->id,
            'egress_id' => null,
            'title' => $validated['title']
                ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'mime_type' => 'video/mp4',
            'file_size' => Storage::disk($this->disk)->size($filePath),
            'status' => 'ready',
            'started_at' => null,
            'ended_at' => null,
            'error_message' => null,
        ]);

        return back()->with(
            'success',
            'Recording uploaded successfully.'
        );
    }

    /**
     * Stream a recording using Laravel's binary file response.
     */
    public function watch(
        Request $request,
        LiveSession $liveSession,
        LiveSessionRecording $recording
    ) {
        $this->authorizeRecordingAccess(
            $request,
            $liveSession,
            $recording
        );

        if ($recording->status !== 'ready' || !$recording->file_path) {
            abort(404, 'Recording is not available.');
        }

        $disk = Storage::disk($this->disk);

        if (!$disk->exists($recording->file_path)) {
            abort(404, 'Recording file not found.');
        }

        $filePath = $disk->path($recording->file_path);

        if (!is_file($filePath) || !is_readable($filePath)) {
            abort(404, 'Recording file cannot be read.');
        }

        $fileSize = filesize($filePath);

        if ($fileSize === false || $fileSize <= 0) {
            abort(404, 'Recording file is empty or invalid.');
        }

        return response()->file(
            $filePath,
            [
                'Content-Type' => 'video/mp4',
                'Content-Disposition' => 'inline; filename="' .
                    $this->safeFileName($recording->file_name) . '"',
                'Accept-Ranges' => 'bytes',
                'Cache-Control' => 'private, no-cache, must-revalidate',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Download a recording as an MP4 file.
     */
    public function download(
        Request $request,
        LiveSession $liveSession,
        LiveSessionRecording $recording
    ) {
        $this->authorizeRecordingAccess(
            $request,
            $liveSession,
            $recording
        );

        if ($recording->status !== 'ready' || !$recording->file_path) {
            abort(404, 'Recording is not available.');
        }

        $disk = Storage::disk($this->disk);

        if (!$disk->exists($recording->file_path)) {
            abort(404, 'Recording file not found.');
        }

        $filePath = $disk->path($recording->file_path);

        return response()->download(
            $filePath,
            $this->downloadFileName($recording->file_name),
            [
                'Content-Type' => 'video/mp4',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Delete a recording according to the user's permissions.
     */
    public function destroy(
        Request $request,
        LiveSession $liveSession,
        LiveSessionRecording $recording
    ) {
        $this->ensureRecordingBelongsToSession(
            $liveSession,
            $recording
        );

        $user = $request->user();

        $canDelete = false;

        if ($user->isSuperAdmin()) {
            $canDelete = true;
        } elseif ($user->isInstructor()) {
            $canDelete =
                $liveSession->instructor_id == $user->id
                && $recording->uploaded_by == $user->id
                && empty($recording->egress_id);
        }

        if (!$canDelete) {
            abort(403, 'You are not authorized to delete this recording.');
        }

        if ($recording->file_path) {
            Storage::disk($this->disk)->delete($recording->file_path);
        }

        $recording->delete();

        return back()->with(
            'success',
            'Recording deleted successfully.'
        );
    }

    /**
     * Authorize users to view or download a recording.
     */
    private function authorizeRecordingAccess(
        Request $request,
        LiveSession $liveSession,
        LiveSessionRecording $recording
    ): void {
        $this->ensureRecordingBelongsToSession(
            $liveSession,
            $recording
        );

        $user = $request->user();

        $liveSession->loadMissing('course');

        if (!$liveSession->course) {
            abort(404, 'Course not found.');
        }

        // Super Admin can access all recordings.
        if ($user->isSuperAdmin()) {
            return;
        }

        // Institution Admin can access recordings in their institution.
        if ($user->isInstitutionAdmin()) {
            if (
                $liveSession->course->institution_id != $user->institution_id
            ) {
                abort(403, 'You are not authorized to access this recording.');
            }

            return;
        }

        // Assigned Instructor can access recordings for their sessions.
        if ($user->isInstructor()) {
            if ($liveSession->instructor_id != $user->id) {
                abort(403, 'You are not authorized to access this recording.');
            }

            return;
        }

        // Students can only access recordings from completed sessions.
        if ($user->isStudent()) {
            if ($liveSession->status !== 'completed') {
                abort(403, 'Recordings are only available for completed sessions.');
            }

            $student = $user->student;

            if (!$student) {
                abort(403, 'Student profile not found.');
            }

            $isEnrolled = $student->courses()
                ->where('courses.id', $liveSession->course_id)
                ->wherePivotIn('status', ['active', 'completed'])
                ->exists();

            if (!$isEnrolled) {
                abort(403, 'You are not enrolled in this course.');
            }

            return;
        }

        abort(403, 'You are not authorized to access this recording.');
    }

    /**
     * Ensure the recording belongs to the requested live session.
     */
    private function ensureRecordingBelongsToSession(
        LiveSession $liveSession,
        LiveSessionRecording $recording
    ): void {
        if ($recording->live_session_id != $liveSession->id) {
            abort(404, 'Recording not found in this live session.');
        }
    }

    /**
     * Return a safe filename for HTTP headers.
     */
    private function safeFileName(?string $fileName): string
    {
        $name = basename($fileName ?: 'recording.mp4');

        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);

        if (!str_ends_with(strtolower($name), '.mp4')) {
            $name .= '.mp4';
        }

        return $name;
    }

    /**
     * Return a download filename with an MP4 extension.
     */
    private function downloadFileName(?string $fileName): string
    {
        return $this->safeFileName($fileName);
    }
}
