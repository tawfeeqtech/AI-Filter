<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use App\Models\Submission;
use App\Models\Subscription;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $studentRoleId = Role::where('name', 'student')->value('id');

        $totalStudents = User::where('role_id', $studentRoleId)->count();
        $latestStudents = User::where('role_id', $studentRoleId)->latest()->take(10)->get();
        $totalSubmissions = Submission::count();
        $suspiciousReports = Report::where('verdict', 'suspicious')->count();
        $totalRevenue = Subscription::sum('amount');

        return view('admin.dashboard', compact(
            'totalStudents',
            'latestStudents',
            'totalSubmissions',
            'suspiciousReports',
            'totalRevenue'
        ));
    }
}
