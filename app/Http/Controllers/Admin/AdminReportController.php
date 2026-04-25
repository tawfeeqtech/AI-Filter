<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Submission;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index()
    {
        // جلب التقارير مع معلومات الطالب والفحص
        $reports = Report::with([
            'submission.user',          // لعرض اسم الطالب
            'submission'                // لعرض عنوان الفحص
        ])
            ->latest('generated_at')       // الأحدث أولًا
            ->paginate(15);                // 15 تقرير في الصفحة

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        // تحميل العلاقات المطلوبة للعرض
        $report->load([
            'submission.user.studentProfile', // رقم الجامعة
            'submission.analysisResult'       // نسبة الذكاء الاصطناعي والنص المميز
        ]);

        return view('admin.reports.show', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        // إذا أردت لاحقًا إضافة ميزة "تمت المراجعة"
        // $request->validate(['status' => 'required|in:reviewed,flagged']);

        // $report->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث التقرير بنجاح.');
    }
}
