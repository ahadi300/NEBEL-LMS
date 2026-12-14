<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $students = Student::with('institution')
                ->latest()
                ->paginate(10);
        } else {
            if (!$user->institution_id) {
                abort(403, 'Your account is not assigned to an institution.');
            }

            $students = Student::where('institution_id', $user->institution_id)
                ->latest()
                ->paginate(10);
        }

        return view('students.index', compact('students'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin() && !$user->institution_id) {
            abort(403, 'Your account is not assigned to an institution.');
        }

        $institutions = $user->isSuperAdmin()
            ? Institution::where('status', 'active')->orderBy('institution_name')->get()
            : collect();

        return view('students.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $rules = [
            'admission_number' => 'required|string|max:100|unique:students,admission_number',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => ['nullable', Rule::in(['Male', 'Female'])],
            'date_of_birth' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'class_name' => 'nullable|string|max:100',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:30',
            'status' => ['required', Rule::in(['active', 'inactive'])],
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

        Student::create(array_merge($validated, [
            'institution_id' => $institutionId,
        ]));

        return redirect()->route('students.index')
            ->with('success', 'Student registered successfully.');
    }

    public function edit(Request $request, Student $student)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin() &&
            $student->institution_id !== $user->institution_id) {
            abort(403);
        }

        $institutions = $user->isSuperAdmin()
            ? Institution::where('status', 'active')->orderBy('institution_name')->get()
            : collect();

        return view('students.edit', compact('student', 'institutions'));
    }

    public function update(Request $request, Student $student)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin() &&
            $student->institution_id !== $user->institution_id) {
            abort(403);
        }

        $rules = [
            'admission_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('students', 'admission_number')->ignore($student->id),
            ],
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => ['nullable', Rule::in(['Male', 'Female'])],
            'date_of_birth' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'class_name' => 'nullable|string|max:100',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:30',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];

        if ($user->isSuperAdmin()) {
            $rules['institution_id'] = 'required|exists:institutions,id';
        }

        $validated = $request->validate($rules);

        if ($user->isSuperAdmin()) {
            $student->institution_id = $validated['institution_id'];
            unset($validated['institution_id']);
        }

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student information updated successfully.');
    }

    public function destroy(Request $request, Student $student)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin() &&
            $student->institution_id !== $user->institution_id) {
            abort(403);
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
