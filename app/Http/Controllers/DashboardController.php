<?php

namespace App\Http\Controllers;

use App\Models\Institution;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInstitutions = Institution::count();

        $activeInstitutions = Institution::where(
            'status',
            'active'
        )->count();

        $inactiveInstitutions = Institution::where(
            'status',
            'inactive'
        )->count();

        $recentInstitutions = Institution::latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalInstitutions',
            'activeInstitutions',
            'inactiveInstitutions',
            'recentInstitutions'
        ));
    }
}
