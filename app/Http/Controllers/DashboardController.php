<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Patient;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'departmentsCount' => Department::count(),
            'patientsCount' => Patient::count(),
            'recentPatients' => Patient::with('department')->latest()->take(6)->get(),
            'departments' => Department::withCount('patients')->orderBy('name')->get(),
        ]);
    }
}
