<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;

class InstitutionDashboardController extends Controller
{
    public function index(Request $request)
    {
        $institution = $request->user()->institution;

        if (!$institution) {
            abort(403, 'Your account is not assigned to an institution.');
        }

        $totalUsers = User::where('institution_id', $institution->id)
            ->count();

        $totalInstructors = User::where('institution_id', $institution->id)
            ->where('role', 'instructor')
            ->count();

        $totalStudents = Student::where('institution_id', $institution->id)
            ->count();

        $totalAdmins = User::where('institution_id', $institution->id)
            ->where('role', 'institution_admin')
            ->count();

        return view('institution.dashboard', compact(
            'institution',
            'totalUsers',
            'totalInstructors',
            'totalStudents',
            'totalAdmins'
        ));
    }
}
