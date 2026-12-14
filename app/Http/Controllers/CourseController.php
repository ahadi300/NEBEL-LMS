<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Course::with(['institution', 'instructor'])
            ->latest();

        if ($user->isSuperAdmin()) {
            // Super Admin can view all courses.
        } elseif ($user->isInstitutionAdmin()) {
            $query->where('institution_id', $user->institution_id);
        } elseif ($user->isInstructor()) {
            $query->where('instructor_id', $user->id);
        } else {
            abort(403);
        }

        $courses = $query->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, [
            'super_admin',
            'institution_admin',
            'instructor'
        ], true)) {
            abort(403);
        }

        if (!$user->isSuperAdmin() && !$user->institution_id) {
            abort(403, 'Your account is not assigned to an institution.');
        }

        $institutions = $user->isSuperAdmin()
            ? Institution::where('status', 'active')
                ->orderBy('institution_name')
                ->get()
            : collect();

        $instructors = $user->isSuperAdmin()
            ? User::where('role', 'instructor')
                ->orderBy('name')
                ->get()
            : ($user->isInstitutionAdmin()
                ? User::where('role', 'instructor')
                    ->where('institution_id', $user->institution_id)
                    ->orderBy('name')
                    ->get()
                : collect());

        return view('courses.create', compact(
            'institutions',
            'instructors'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, [
            'super_admin',
            'institution_admin',
            'instructor'
        ], true)) {
            abort(403);
        }

        if (!$user->isSuperAdmin() && !$user->institution_id) {
            abort(403, 'Your account is not assigned to an institution.');
        }

        $rules = [
            'course_code' => [
                'required',
                'string',
                'max:255',
                'unique:courses,course_code'
            ],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'duration_hours' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'duration_months' => ['nullable', 'integer', 'min:1'],
            'level' => [
                'required',
                Rule::in(['beginner', 'intermediate', 'advanced'])
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'published'])
            ],
        ];

        if ($user->isSuperAdmin()) {
            $rules['institution_id'] = [
                'required',
                'exists:institutions,id',
            ];

            $rules['instructor_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'instructor'),
            ];
        }

        $validated = $request->validate($rules);

        if ($user->isSuperAdmin()) {
            $institutionId = $validated['institution_id'];
            $instructorId = $validated['instructor_id'];

            $instructor = User::findOrFail($instructorId);

            if ((int) $instructor->institution_id !== (int) $institutionId) {
                return back()->withErrors([
                    'instructor_id' => 'The selected instructor does not belong to the selected institution.',
                ])->withInput();
            }

        } else {
            $institutionId = $user->institution_id;

            if ($user->isInstructor()) {
                $instructorId = $user->id;
            } else {
                $instructorId = $request->validate([
                    'instructor_id' => [
                        'required',
                        Rule::exists('users', 'id')->where(function ($query) use ($institutionId) {
                            $query->where('role', 'instructor')
                                ->where('institution_id', $institutionId);
                        }),
                    ],
                ])['instructor_id'];
            }
        }

        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('courses/thumbnails', 'public');
        }

        $slug = $this->generateUniqueSlug($validated['title']);

        Course::create([
            'institution_id' => $institutionId,
            'instructor_id' => $instructorId,
            'course_code' => $validated['course_code'],
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'duration_hours' => $validated['duration_hours'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'duration_months' => $validated['duration_months'] ?? null,
            'level' => $validated['level'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? now()
                : null,
        ]);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Request $request, Course $course)
    {
        $this->authorizeCourseAccess($request, $course);

        $user = $request->user();

        $institutions = $user->isSuperAdmin()
            ? Institution::where('status', 'active')
                ->orderBy('institution_name')
                ->get()
            : collect();

        $instructors = $user->isSuperAdmin() || $user->isInstitutionAdmin()
            ? User::where('role', 'instructor')
                ->where('institution_id', $course->institution_id)
                ->orderBy('name')
                ->get()
            : collect();

        return view('courses.edit', compact(
            'course',
            'institutions',
            'instructors'
        ));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeCourseAccess($request, $course);

        $user = $request->user();

        $validated = $request->validate([
            'course_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'course_code')->ignore($course->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'duration_hours' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'duration_months' => ['nullable', 'integer', 'min:1'],
            'level' => [
                'required',
                Rule::in(['beginner', 'intermediate', 'advanced'])
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived'])
            ],
        ]);

        if ($user->isSuperAdmin()) {
            $request->validate([
                'institution_id' => ['required', 'exists:institutions,id'],
                'instructor_id' => [
                    'required',
                    Rule::exists('users', 'id')->where('role', 'instructor'),
                ],
            ]);

            $instructor = User::findOrFail($request->instructor_id);

            if ((int) $instructor->institution_id !== (int) $request->institution_id) {
                return back()->withErrors([
                    'instructor_id' => 'The selected instructor does not belong to the selected institution.',
                ])->withInput();
            }

            $course->institution_id = $request->institution_id;
            $course->instructor_id = $request->instructor_id;

        } elseif ($user->isInstitutionAdmin()) {
            $request->validate([
                'instructor_id' => [
                    'required',
                    Rule::exists('users', 'id')->where(function ($query) use ($user) {
                        $query->where('role', 'instructor')
                            ->where('institution_id', $user->institution_id);
                    }),
                ],
            ]);

            $course->instructor_id = $request->instructor_id;
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('courses/thumbnails', 'public');
        }

        if (
            $validated['status'] === 'published' &&
            !$course->published_at
        ) {
            $course->published_at = now();
        }

        if ($validated['status'] !== 'published') {
            $course->published_at = null;
        }

        if ($course->title !== $validated['title']) {
            $validated['slug'] = $this->generateUniqueSlug(
                $validated['title'],
                $course->id
            );
        }

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Request $request, Course $course)
    {
        $this->authorizeCourseAccess($request, $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;

        $query = Course::withTrashed();

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        while ((clone $query)->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . Str::lower(Str::random(6));
        }

        return $slug;
    }

    private function authorizeCourseAccess(Request $request, Course $course): void
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return;
        }

        if (
            $user->isInstitutionAdmin() &&
            (int) $course->institution_id === (int) $user->institution_id
        ) {
            return;
        }

        if (
            $user->isInstructor() &&
            (int) $course->instructor_id === (int) $user->id
        ) {
            return;
        }

        abort(403, 'You are not authorized to manage this course.');
    }
}
