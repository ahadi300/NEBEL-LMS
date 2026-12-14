<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstructorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $instructor = $request->user();

        return view('instructor.dashboard', compact('instructor'));
    }
}

