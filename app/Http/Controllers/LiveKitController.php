<?php

namespace App\Http\Controllers;

use App\Models\LiveSession;
use App\Services\LiveKitTokenService;
use Illuminate\Http\Request;

class LiveKitController extends Controller
{
    public function classroom(Request $request, LiveSession $liveSession)
    {
        $this->authorizeClassroomAccess(
            $request,
            $liveSession,
            false
        );

        $liveSession->load([
            'course',
            'lesson',
            'instructor',
            'attachments.uploader',
            'recordings.uploader',
        ]);

        return view('live_sessions.classroom', compact('liveSession'));
    }

    public function token(
        Request $request,
        LiveSession $liveSession,
        LiveKitTokenService $tokenService
    ) {
        $user = $request->user();

        // Students can view recordings but cannot join LiveKit rooms.
        if ($user->isStudent()) {
            abort(403, 'Students cannot join LiveKit rooms.');
        }

        $canPublish = $this->authorizeClassroomAccess(
            $request,
            $liveSession,
            true
        );

        $token = $tokenService->generateToken(
            $liveSession->room_name,
            'user-' . $user->id,
            $canPublish
        );

        return response()->json([
            'success' => true,
            'server_url' => config('livekit.url'),
            'room_name' => $liveSession->room_name,
            'participant_identity' => 'user-' . $user->id,
            'can_publish' => $canPublish,
            'token' => $token,
        ]);
    }

    private function authorizeClassroomAccess(
        Request $request,
        LiveSession $liveSession,
        bool $forToken = false
    ): bool {
        $user = $request->user();

        $liveSession->loadMissing('course');

        if (!$liveSession->course) {
            abort(404, 'Course not found.');
        }

        // Only scheduled and live sessions can issue classroom tokens.
        if ($forToken) {
            if (!in_array($liveSession->status, ['scheduled', 'live'], true)) {
                abort(403, 'This live session is not available for joining.');
            }
        } else {
            // Completed sessions are available for recording access.
            if (!in_array($liveSession->status, ['scheduled', 'live', 'completed'], true)) {
                abort(403, 'This live session is not available.');
            }
        }

        // Super Admin can access all sessions as an observer.
        if ($user->isSuperAdmin()) {
            return false;
        }

        // Institution Admin can access sessions belonging to their institution.
        if ($user->isInstitutionAdmin()) {
            if (
                $liveSession->course->institution_id != $user->institution_id
            ) {
                abort(403, 'You are not authorized to access this session.');
            }

            return false;
        }

        // Only the assigned instructor can publish media.
        if ($user->isInstructor()) {
            if ($liveSession->instructor_id != $user->id) {
                abort(403, 'You are not authorized to access this session.');
            }

            return true;
        }

        // Students can only view completed sessions for enrolled courses.
        if ($user->isStudent()) {
            if ($forToken) {
                abort(403, 'Students cannot join LiveKit rooms.');
            }

            if ($liveSession->status !== 'completed') {
                abort(403, 'Students can only access completed sessions.');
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

            return false;
        }

        abort(403, 'You are not authorized to access this session.');
    }
}
