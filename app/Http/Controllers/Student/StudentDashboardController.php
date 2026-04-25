<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AiAnalysisResult;
use App\Models\Report;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1️⃣ عدد الملفات المفحوصة
        $filesCount = $user->submissions()->count();

        // 2️⃣ متوسط نسبة الذكاء الاصطناعي
        $averageAi = AiAnalysisResult::whereHas('submission', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->avg('ai_percentage');

        $averageAi = round($averageAi ?? 0, 2);

        // 3️⃣ الفحوصات المتبقية اليوم
        $usedToday = $user->submissions()
            ->whereDate('created_at', today())
            ->count();

        $dailyLimit = $user->studentProfile->daily_limit;
        $remainingToday = max($dailyLimit - $usedToday, 0);

        // 4️⃣ أحدث التقارير
        $latestReports = Report::whereHas('submission', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->latest('generated_at')
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'filesCount',
            'averageAi',
            'remainingToday',
            'latestReports'
        ));
    }
}
