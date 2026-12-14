<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LiveSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LiveSessionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = LiveSession::with([
            'course',
            'lesson',
            'instructor'
        ])->latest('scheduled_start_at');

        if ($user->isSuperAdmin()) {
            // Super Admin can view all live sessions.
        } elseif ($user->isInstitutionAdmin()) {
            $query->whereHas('course', function ($q) use ($user) {
                $q->where('institution_id', $user->institution_id);
            });
        } elseif ($user->isInstructor()) {
            $query->where('instructor_id', $user->id);
        } else {
            abort(403, 'You are not authorized to view live sessions.');
        }

        $liveSessions = $query->paginate(10);

        return view('live_sessions.index', compact('liveSessions'));
    }

    public function create(Request $request)
    {
        $courses = $this->getAccessibleCourses($request->user())
            ->with('lessons')
            ->orderBy('title')
            ->get();

        if ($courses->isEmpty()) {
            return redirect()->route('courses.index')
                ->with('error', 'You must have an assigned course before scheduling a live session.');
        }

        $instructors = $this->getAccessibleInstructors($request->user())
            ->orderBy('name')
            ->get();

        return view('live_sessions.create', compact('courses', 'instructors'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->whereNull('deleted_at'),
            ],
            'lesson_id' => [
                'nullable',
                'integer',
                Rule::exists('lessons', 'id')->whereNull('deleted_at'),
            ],
            'instructor_id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_start_at' => ['required', 'date', 'after:now'],
            'scheduled_end_at' => ['required', 'date', 'after:scheduled_start_at'],
            'recording_enabled' => ['nullable', 'boolean'],
        ]);

        $course = $this->getAccessibleCourses($user)
            ->whereKey($validated['course_id'])
            ->first();

        if (!$course) {
            abort(403, 'You are not authorized to schedule a session for this course.');
        }

        if (!empty($validated['lesson_id'])) {
            $lesson = Lesson::whereKey($validated['lesson_id'])
                ->where('course_id', $course->id)
                ->first();

            if (!$lesson) {
                return back()->withErrors([
                    'lesson_id' => 'The selected lesson does not belong to the selected course.',
                ])->withInput();
            }
        }

        $instructor = $this->getAccessibleInstructors($user)
            ->whereKey($validated['instructor_id'])
            ->first();

        if (!$instructor) {
            abort(403, 'You are not authorized to assign this instructor.');
        }

        $roomName = 'nebel-' . Str::lower(Str::random(24));

        LiveSession::create([
            'course_id' => $course->id,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'instructor_id' => $instructor->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'room_name' => $roomName,
            'scheduled_start_at' => $validated['scheduled_start_at'],
            'scheduled_end_at' => $validated['scheduled_end_at'],
            'status' => 'scheduled',
            'recording_enabled' => $request->boolean('recording_enabled'),
        ]);

        return redirect()->route('live-sessions.index')
            ->with('success', 'Live session scheduled successfully.');
    }

    public function show(Request $request, LiveSession $liveSession)
    {
        $this->authorizeSessionAccess($request->user(), $liveSession);

        $liveSession->load([
            'course',
            'lesson',
            'instructor',
            'attachments.uploader'
        ]);

        return view('live_sessions.show', compact('liveSession'));
    }

    public function edit(Request $request, LiveSession $liveSession)
    {
        $this->authorizeSessionAccess($request->user(), $liveSession);

        if ($liveSession->status !== 'scheduled') {
            return redirect()->route('live-sessions.index')
                ->with('error', 'Only scheduled sessions can be edited.');
        }

        $courses = $this->getAccessibleCourses($request->user())
            ->with('lessons')
            ->orderBy('title')
            ->get();

        $instructors = $this->getAccessibleInstructors($request->user())
            ->orderBy('name')
            ->get();

        return view('live_sessions.edit', compact(
            'liveSession',
            'courses',
            'instructors'
        ));
    }

    public function update(Request $request, LiveSession $liveSession)
    {
        $user = $request->user();

        $this->authorizeSessionAccess($user, $liveSession);

        if ($liveSession->status !== 'scheduled') {
            return redirect()->route('live-sessions.index')
                ->with('error', 'Only scheduled sessions can be edited.');
        }

        $validated = $request->validate([
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->whereNull('deleted_at'),
            ],
            'lesson_id' => [
                'nullable',
                'integer',
                Rule::exists('lessons', 'id')->whereNull('deleted_at'),
            ],
            'instructor_id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_start_at' => ['required', 'date', 'after:now'],
            'scheduled_end_at' => ['required', 'date', 'after:scheduled_start_at'],
            'recording_enabled' => ['nullable', 'boolean'],
        ]);

        $course = $this->getAccessibleCourses($user)
            ->whereKey($validated['course_id'])
            ->first();

        if (!$course) {
            abort(403, 'You are not authorized to assign this course.');
        }

        if (!empty($validated['lesson_id'])) {
            $lesson = Lesson::whereKey($validated['lesson_id'])
                ->where('course_id', $course->id)
                ->first();

            if (!$lesson) {
                return back()->withErrors([
                    'lesson_id' => 'The selected lesson does not belong to the selected course.',
                ])->withInput();
            }
        }

        $instructor = $this->getAccessibleInstructors($user)
            ->whereKey($validated['instructor_id'])
            ->first();

        if (!$instructor) {
            abort(403, 'You are not authorized to assign this instructor.');
        }

        $liveSession->update([
            'course_id' => $course->id,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'instructor_id' => $instructor->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'scheduled_start_at' => $validated['scheduled_start_at'],
            'scheduled_end_at' => $validated['scheduled_end_at'],
            'recording_enabled' => $request->boolean('recording_enabled'),
        ]);

        return redirect()->route('live-sessions.index')
            ->with('success', 'Live session updated successfully.');
    }

    public function destroy(Request $request, LiveSession $liveSession)
    {
        $this->authorizeSessionAccess($request->user(), $liveSession);

        if ($liveSession->status !== 'scheduled') {
            return redirect()->route('live-sessions.index')
                ->with('error', 'Only scheduled sessions can be deleted.');
        }

        $liveSession->delete();

        return redirect()->route('live-sessions.index')
            ->with('success', 'Live session deleted successfully.');
    }

    private function getAccessibleCourses($user)
    {
        $query = Course::query();

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isInstitutionAdmin()) {
            return $query->where('institution_id', $user->institution_id);
        }

        if ($user->isInstructor()) {
            return $query->where('instructor_id', $user->id);
        }

        abort(403, 'You are not authorized to access courses.');
    }

    private function getAccessibleInstructors($user)
    {
        $query = \App\Models\User::query()
            ->where('role', 'instructor');

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isInstitutionAdmin()) {
            return $query->where('institution_id', $user->institution_id);
        }

        if ($user->isInstructor()) {
            return $query->whereKey($user->id);
        }

        abort(403, 'You are not authorized to assign instructors.');
    }

    private function authorizeSessionAccess($user, LiveSession $liveSession): void
    {
        $course = $liveSession->course;

        if (!$course) {
            abort(404, 'Course not found.');
        }

        if ($user->isSuperAdmin()) {
            return;
        }

        if (
            $user->isInstitutionAdmin() &&
            $course->institution_id == $user->institution_id
        ) {
            return;
        }

        if (
            $user->isInstructor() &&
            $liveSession->instructor_id == $user->id
        ) {
            return;
        }

        abort(403, 'You are not authorized to manage this live session.');
    }
}
