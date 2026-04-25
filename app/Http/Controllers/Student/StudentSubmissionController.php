<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AiAnalysisResult;
use App\Models\Report;
use App\Models\Submission;
use App\Services\AiDetectorService;
use Illuminate\Http\Request;

class StudentSubmissionController extends Controller
{
    public function create()
    {
        return view('student.scan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'text' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,docx,txt|max:5120',
        ]);

        if (!$request->text && !$request->file) {
            return back()->withErrors(['scan' => 'أدخل نص أو ارفع ملف']);
        }

        $user = auth()->user();
        $usedToday = $user->submissions()->whereDate('created_at', today())->count();

        if ($usedToday >= $user->studentProfile->daily_limit) {
            return back()->withErrors(['limit' => 'تم استنفاد الحد اليومي']);
        }

        // معالجة الملف (إذا وُجد)
        $rawText = $request->text;
        $title = 'فحص نصي';
        $type = 'text';

        if ($request->file) {
            $file = $request->file('file');
            $title = $file->getClientOriginalName();
            $type = 'file';

            // ⚠️ مؤقتًا: نفترض أن الملف نص عادي (txt)
            // لاحقًا: ستدعم PDF و DOCX
            if ($file->getClientOriginalExtension() === 'txt') {
                $rawText = file_get_contents($file->getRealPath());
            } else {
                $rawText = 'محتوى الملف غير قابل للقراءة مؤقتًا (يدعم فقط TXT الآن).';
            }
        }

        // إنشاء الفحص
        $submission = Submission::create([
            'user_id' => $user->id,
            'title' => $title,
            'type' => $type,
            'raw_text' => $rawText,
            'status' => 'completed', // لأننا نعالج فورًا
        ]);

        // 👇 هنا تبدأ عملية الفحص الحقيقي!
        $detector = new AiDetectorService();
        $result = $detector->analyze($rawText);

        // حفظ نتيجة التحليل
        AiAnalysisResult::create([
            'submission_id' => $submission->id,
            'ai_percentage' => $result['ai_percentage'],
            'human_percentage' => 100 - $result['ai_percentage'],
            'model_used' => 'Basic Keyword Detector',
            'confidence_level' => $result['ai_percentage'] > 30 ? 0.9 : 0.1,
            'raw_response' => json_encode($result),
            'highlighted_text' => $result['highlighted_text'],
        ]);

        // إنشاء التقرير
        Report::create([
            'submission_id' => $submission->id,
            'verdict' => $result['verdict'],
            'generated_at' => now(),
            'notes' => $result['verdict'] === 'suspicious'
                ? 'تم اكتشاف مؤشرات على استخدام الذكاء الاصطناعي.'
                : 'لم يتم اكتشاف مؤشرات على استخدام الذكاء الاصطناعي.',
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'تم إرسال الفحص وتحليله بنجاح!');
    }
}
