@extends('layouts.admin')

@section('title', 'تفاصيل التقرير')

@section('content')
    <h1>تفاصيل التقرير 📄</h1>
    <a href="{{ route('admin.reports.index') }}"
       style="color: var(--admin-blue); display: inline-block; margin-bottom: 20px; text-decoration: none;">
        ← العودة إلى التقارير
    </a>

    <div class="data-section">
        <!-- معلومات الطالب -->
        <h2>معلومات الطالب</h2>
        <p><strong>الاسم:</strong> {{ $report->submission->user->name }}</p>
        <p><strong>البريد الإلكتروني:</strong> {{ $report->submission->user->email }}</p>
        <p><strong>رقم الجامعة:</strong> {{ $report->submission->user->studentProfile?->university_number ?? 'غير متوفر' }}</p>

        <!-- نتائج الفحص -->
        <h2 style="margin-top: 30px;">نتائج الفحص</h2>
        <p><strong>اسم الملف:</strong> {{ $report->submission->title }}</p>
        <p><strong>تاريخ الفحص:</strong> {{ $report->generated_at->format('Y-m-d H:i') }}</p>
        <p><strong>الحالة:</strong>
            @if ($report->verdict === 'safe')
                <span style="color: #16a34a; font-weight: bold;">آمن</span>
            @else
                <span style="color: #ef4444; font-weight: bold;">مشبوه</span>
            @endif
        </p>

        @if ($report->submission->analysisResult)
            <p><strong>نسبة الذكاء الاصطناعي:</strong> {{ number_format($report->submission->analysisResult->ai_percentage, 2) }}%</p>
        @endif

        <!-- النص الأصلي -->
        <h2 style="margin-top: 30px;">النص الأصلي</h2>
        <div style="background: #f8fafc; padding: 15px; border-radius: 10px; white-space: pre-wrap; max-height: 300px; overflow-y: auto; direction: rtl;">
            {{ $report->submission->raw_text ?? 'لا يوجد نص' }}
        </div>

        <!-- النص مع التمييز -->
        @if ($report->submission->analysisResult && $report->submission->analysisResult->highlighted_text)
            <h2 style="margin-top: 30px;">النص مع التمييز</h2>
            <div style="background: #fef3c7; padding: 15px; border-radius: 10px; max-height: 300px; overflow-y: auto; direction: rtl;">
                {!! $report->submission->analysisResult->highlighted_text !!}
            </div>
        @endif

        <!-- ملاحظات النظام -->
        @if ($report->notes)
            <h2 style="margin-top: 30px;">ملاحظات النظام</h2>
            <div style="background: #f0f9ff; padding: 15px; border-radius: 10px; direction: rtl;">
                {{ $report->notes }}
            </div>
        @endif
    </div>

    <style>
        .suspicious {
            background-color: #fee2e2;
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
@endsection
