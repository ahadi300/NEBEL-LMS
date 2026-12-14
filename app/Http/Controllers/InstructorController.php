<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $instructors = User::with('institution')
                ->where('role', 'instructor')
                ->latest()
                ->paginate(10);
        } else {
            if (!$user->institution_id) {
                abort(403, 'Your account is not assigned to an institution.');
            }

            $instructors = User::with('institution')
                ->where('institution_id', $user->institution_id)
                ->where('role', 'instructor')
                ->latest()
                ->paginate(10);
        }

        return view('instructors.index', compact('instructors'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin() && !$user->institution_id) {
            abort(403, 'Your account is not assigned to an institution.');
        }

        $institutions = $user->isSuperAdmin()
            ? Institution::where('status', 'active')
                ->orderBy('institution_name')
                ->get()
            : collect();

        return view('instructors.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];

        if ($user->isSuperAdmin()) {
            $rules['institution_id'] = 'required|exists:institutions,id';
        } else {
            if (!$user->institution_id) {
                abort(403, 'Your account is not assigned to an institution.');
            }
        }

        $validated = $request->validate($rules);

        $institutionId = $user->isSuperAdmin()
            ? $validated['institution_id']
            : $user->institution_id;

        unset($validated['institution_id']);

        User::create(array_merge($validated, [
            'role' => 'instructor',
            'institution_id' => $institutionId,
        ]));

        return redirect()->route('instructors.index')
            ->with('success', 'Instructor registered successfully.');
    }

    public function edit(Request $request, User $instructor)
    {
        $user = $request->user();

        if ($instructor->role !== 'instructor') {
            abort(404);
        }

        if (!$user->isSuperAdmin() &&
            $instructor->institution_id !== $user->institution_id) {
            abort(403);
        }

        $institutions = $user->isSuperAdmin()
            ? Institution::where('status', 'active')
                ->orderBy('institution_name')
                ->get()
            : collect();

        return view('instructors.edit', compact(
            'instructor',
            'institutions'
        ));
    }

    public function update(
        Request $request,
        User $instructor
    ) {
        $user = $request->user();

        if ($instructor->role !== 'instructor') {
            abort(404);
        }

        if (!$user->isSuperAdmin() &&
            $instructor->institution_id !== $user->institution_id) {
            abort(403);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $instructor->id,
            'password' => 'nullable|string|min:8|confirmed',
        ];

        if ($user->isSuperAdmin()) {
            $rules['institution_id'] = 'required|exists:institutions,id';
        }

        $validated = $request->validate($rules);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($user->isSuperAdmin()) {
            $instructor->institution_id = $validated['institution_id'];
            unset($validated['institution_id']);
        }

        $instructor->update($validated);

        return redirect()->route('instructors.index')
            ->with('success', 'Instructor information updated successfully.');
    }

    public function destroy(
        Request $request,
        User $instructor
    ) {
        $user = $request->user();

        if ($instructor->role !== 'instructor') {
            abort(404);
        }

        if (!$user->isSuperAdmin() &&
            $instructor->institution_id !== $user->institution_id) {
            abort(403);
        }

        $instructor->delete();

        return redirect()->route('instructors.index')
            ->with('success', 'Instructor deleted successfully.');
    }
}
