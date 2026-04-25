<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل التقرير | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #f4f7f6;
            --sidebar-color: #ffffff;
            --main-color: #2dd4bf;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body { background-color: var(--bg-color); display: flex; min-height: 100vh; }

        .sidebar {
            width: 260px; background: var(--sidebar-color); border-left: 1px solid #e2e8f0;
            display: flex; flex-direction: column; padding: 20px; position: fixed; height: 100%;
        }

        .logo { font-size: 1.5rem; font-weight: bold; color: var(--main-color); margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }

        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 15px; }
        .sidebar-menu a {
            display: flex; align-items: center; padding: 12px 15px; color: var(--text-dark);
            text-decoration: none; border-radius: 10px; transition: 0.3s;
        }
        .sidebar-menu a i { margin-left: 10px; width: 20px; }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #f0fdfa; color: var(--main-color);
        }

        .main-content {
            margin-right: 260px; padding: 40px; width: 100%;
        }

        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }

        .report-detail {
            background: white; padding: 30px; border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        .report-header {
            margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;
        }

        .report-header h2 { margin-bottom: 10px; }
        .report-header p { color: var(--text-muted); }

        .stats-row {
            display: flex; gap: 20px; margin-bottom: 30px;
        }

        .stat-box {
            background: #f8fafc; padding: 20px; border-radius: 15px; flex: 1;
            text-align: center;
        }

        .stat-box .value {
            font-size: 2rem; font-weight: bold; color: var(--main-color);
            margin: 10px 0;
        }

        .stat-box .label {
            color: var(--text-muted);
        }

        .content-section h3 {
            margin: 25px 0 15px; color: var(--text-dark);
        }

        .original-text, .highlighted-text {
            background: #f8fafc; padding: 20px; border-radius: 12px;
            white-space: pre-wrap; line-height: 1.6;
            max-height: 300px; overflow-y: auto;
        }

        .highlighted-text span.suspicious {
            background: #fef3c7; padding: 2px 4px; border-radius: 4px;
            font-weight: bold;
        }

        .back-link {
            display: inline-block; margin-top: 20px; color: var(--main-color);
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo"><i class="fas fa-wand-magic-sparkles"></i> AI Filter</div>
    <ul class="sidebar-menu">
        <li><a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> لوحة التحكم</a></li>
        <li><a href="{{ route('student.scan') }}" class="{{ request()->routeIs('student.scan') ? 'active' : '' }}"><i class="fas fa-file-upload"></i> فحص جديد</a></li>
        <li><a href="{{ route('student.reports') }}" class="active"><i class="fas fa-history"></i> تقاريري السابقة</a></li>
        <li><a href="{{ route('student.settings') }}" class="{{ request()->routeIs('student.settings') ? 'active' : '' }}"><i class="fas fa-user-cog"></i> إعدادات الحساب</a></li>
        <li style="margin-top: auto;">
            <form method="POST" action="{{ route('student.logout') }}">
                @csrf
                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; width: 100%; text-align: left; padding: 12px 15px;">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </button>
            </form>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="header-top">
        <h1>تفاصيل التقرير 📋</h1>
        <a href="{{ route('student.reports') }}" class="back-link"><i class="fas fa-arrow-right"></i> العودة إلى التقارير</a>
    </div>

    <div class="report-detail">
        <div class="report-header">
            <h2>{{ $report->submission->title ?? 'فحص نصي' }}</h2>
            <p>تم إنشاء التقرير في: {{ $report->generated_at->format('Y-m-d H:i') }}</p>
        </div>

        @php
            $aiPercent = $report->submission->analysisResult->ai_percentage ?? 0;
            $verdict = $report->verdict === 'safe' ? 'آمن' : 'مشبوه';
            $verdictClass = $report->verdict === 'safe' ? 'bg-safe' : 'bg-suspicious';
        @endphp

        <div class="stats-row">
            <div class="stat-box">
                <div class="label">نسبة الذكاء الاصطناعي</div>
                <div class="value">{{ number_format($aiPercent, 2) }}%</div>
            </div>
            <div class="stat-box">
                <div class="label">الحالة</div>
                <div class="value" style="color: {{ $report->verdict === 'safe' ? '#166534' : '#991b1b' }};">
                    {{ $verdict }}
                </div>
            </div>
        </div>

        <div class="content-section">
            <h3>النص الأصلي</h3>
            <div class="original-text">
                {{ $report->submission->raw_text ?? 'لا يوجد نص' }}
            </div>
        </div>

        @if ($report->submission->analysisResult && $report->submission->analysisResult->highlighted_text)
            <div class="content-section">
                <h3>النص مع التمييز</h3>
                <div class="highlighted-text">
                    {!! $report->submission->analysisResult->highlighted_text !!}
                </div>
            </div>
        @endif

        <div class="content-section">
            <h3>ملاحظات النظام</h3>
            <p style="background:#f0fdfa;padding:15px;border-radius:10px;">
                {{ $report->notes ?? 'لا توجد ملاحظات إضافية.' }}
            </p>
        </div>
    </div>
</div>

</body>
</html>
