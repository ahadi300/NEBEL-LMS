<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstitutionController extends Controller
{
    public function index()
    {
        $institutions = Institution::latest()->paginate(10);

        return view('institutions.index', compact('institutions'));
    }

    public function create()
    {
        return view('institutions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_name' => 'required|string|max:255',
            'institution_code' => 'required|string|max:100|unique:institutions,institution_code',
            'institution_type' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        Institution::create($validated);

        return redirect()->route('institutions.index')
            ->with('success', 'Taasisi imesajiliwa kikamilifu!');
    }

    public function edit(Institution $institution)
    {
        return view('institutions.edit', compact('institution'));
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'institution_name' => 'required|string|max:255',
            'institution_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('institutions', 'institution_code')
                    ->ignore($institution->id),
            ],
            'institution_type' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $institution->update($validated);

        return redirect()->route('institutions.index')
            ->with('success', 'Taarifa za taasisi zimeboreshwa!');
    }

    public function destroy(Institution $institution)
    {
        $institution->delete();

        return redirect()->route('institutions.index')
            ->with('success', 'Taasisi imefutwa kikamilifu!');
    }

    public function activate(Institution $institution)
    {
        $institution->update(['status' => 'active']);

        return back()->with('success', 'Taasisi imewezeshwa!');
    }

    public function deactivate(Institution $institution)
    {
        $institution->update(['status' => 'inactive']);

        return back()->with('success', 'Taasisi imesitishwa!');
    }
}
