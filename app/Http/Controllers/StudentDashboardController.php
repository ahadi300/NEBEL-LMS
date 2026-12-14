<?php

namespace App\Http\Controllers;

use App\Models\LiveSession;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user()->student;

        $courses = collect();
        $completedSessions = collect();
        $courseCount = 0;

        if ($student) {
            $courses = $student->courses()
                ->wherePivotIn('status', ['active', 'completed'])
                ->get();

            $courseCount = $courses->count();

            $courseIds = $courses->pluck('id');

            $completedSessions = LiveSession::with([
                'course',
                'instructor',
                'recordings' => function ($query) {
                    $query->where('status', 'ready')
                        ->latest();
                },
            ])
                ->whereIn('course_id', $courseIds)
                ->where('status', 'completed')
                ->whereHas('recordings', function ($query) {
                    $query->where('status', 'ready');
                })
                ->latest('actual_end_at')
                ->get();
        }

        return view('student.dashboard', compact(
            'student',
            'courses',
            'courseCount',
            'completedSessions'
        ));
    }
}
