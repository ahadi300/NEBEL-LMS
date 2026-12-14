<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Lesson::with('course')->latest();

        if ($user->isSuperAdmin()) {
            // Super Admin can view all lessons.
        } elseif ($user->isInstitutionAdmin()) {
            $query->whereHas('course', function ($q) use ($user) {
                $q->where('institution_id', $user->institution_id);
            });
        } elseif ($user->isInstructor()) {
            $query->whereHas('course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            });
        } else {
            abort(403, 'You are not authorized to view lessons.');
        }

        $lessons = $query->paginate(10);

        return view('lessons.index', compact('lessons'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        $courses = $this->getAccessibleCourses($user)
            ->orderBy('title')
            ->get();

        if ($courses->isEmpty()) {
            return redirect()->route('courses.index')
                ->with('error', 'You must have an assigned course before creating lessons.');
        }

        return view('lessons.create', compact('courses'));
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'lesson_type' => [
                'required',
                Rule::in(['video', 'live_class', 'text', 'pdf']),
            ],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'lesson_order' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $course = $this->getAccessibleCourses($user)
            ->where('id', $validated['course_id'])
            ->first();

        if (!$course) {
            abort(403, 'You are not authorized to add lessons to this course.');
        }

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);

        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        Lesson::create($validated);

        return redirect()->route('lessons.index')
            ->with('success', 'Lesson created successfully.');
    }

    public function edit(Request $request, Lesson $lesson)
    {
        $this->authorizeLessonAccess($request->user(), $lesson);

        $courses = $this->getAccessibleCourses($request->user())
            ->orderBy('title')
            ->get();

        return view('lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $user = $request->user();

        $this->authorizeLessonAccess($user, $lesson);

        $validated = $request->validate([
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->whereNull('deleted_at'),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'lesson_type' => [
                'required',
                Rule::in(['video', 'live_class', 'text', 'pdf']),
            ],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'lesson_order' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $course = $this->getAccessibleCourses($user)
            ->where('id', $validated['course_id'])
            ->first();

        if (!$course) {
            abort(403, 'You are not authorized to assign this lesson to the selected course.');
        }

        if ($lesson->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        }

        if ($validated['status'] === 'published' && !$lesson->published_at) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        }

        $lesson->update($validated);

        return redirect()->route('lessons.index')
            ->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Request $request, Lesson $lesson)
    {
        $this->authorizeLessonAccess($request->user(), $lesson);

        $lesson->delete();

        return redirect()->route('lessons.index')
            ->with('success', 'Lesson deleted successfully.');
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

    private function authorizeLessonAccess($user, Lesson $lesson): void
    {
        $course = $lesson->course;

        if (!$course) {
            abort(404, 'Course not found.');
        }

        if ($user->isSuperAdmin()) {
            return;
        }

        if (
            $user->isInstitutionAdmin() &&
            $course->institution_id === $user->institution_id
        ) {
            return;
        }

        if (
            $user->isInstructor() &&
            $course->instructor_id === $user->id
        ) {
            return;
        }

        abort(403, 'You are not authorized to manage this lesson.');
    }
}
