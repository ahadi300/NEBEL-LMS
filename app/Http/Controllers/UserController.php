<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('institution')
            ->where('role', '!=', 'super_admin')
            ->latest()
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $institutions = Institution::where('status', 'active')
            ->orderBy('institution_name')
            ->get();

        return view('users.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => [
                'required',
                Rule::in(['institution_admin', 'instructor', 'student']),
            ],
            'institution_id' => 'required|exists:institutions,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'Mtumiaji amesajiliwa kikamilifu!');
    }

    public function edit(User $user)
    {
        if ($user->role === 'super_admin') {
            abort(403);
        }

        $institutions = Institution::where('status', 'active')
            ->orderBy('institution_name')
            ->get();

        return view('users.edit', compact('user', 'institutions'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role === 'super_admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['institution_admin', 'instructor', 'student']),
            ],

            'institution_id' => 'required|exists:institutions,id',

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'Taarifa za mtumiaji zimeboreshwa!');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'super_admin') {
            abort(403);
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Mtumiaji amefutwa kikamilifu!');
    }
}
