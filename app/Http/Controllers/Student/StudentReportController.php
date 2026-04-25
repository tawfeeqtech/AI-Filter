<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    public function index()
    {
        $reports = Report::whereHas('submission', function ($q) {
            $q->where('user_id', auth()->id());
        })
            ->latest('generated_at')
            ->paginate(10);

        return view('student.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        abort_if($report->submission->user_id !== auth()->id(), 403);

        return view('student.reports.show', compact('report'));
    }
}
