@extends('layouts.student')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="header-top">
        <h1>مرحباً، يا {{ auth()->user()->name }}! 👋</h1>
        <p id="current-date">الاثنين، 22 ديسمبر 2025</p>
    </div>

    <div class="stats-cards">
        <div class="card">
            <i class="fas fa-file-alt"></i>
            <div class="card-info">
                <h3>{{ $filesCount }}</h3>
                <p>ملفات مفحوصة</p>
            </div>
        </div>
        <div class="card">
            <i class="fas fa-percentage"></i>
            <div class="card-info">
                <h3>{{ $averageAi }}%</h3>
                <p>متوسط الاقتباس</p>
            </div>
        </div>
        <div class="card">
            <i class="fas fa-clock"></i>
            <div class="card-info">
                <h3>{{ $remainingToday }}</h3>
                <p>فحوصات متبقية اليوم</p>
            </div>
        </div>
    </div>

    <!-- نموذج الفحص داخل upload-container -->
    <div class="upload-container">
        <i class="fas fa-cloud-upload-alt"></i>
        <h2>ارفع ملفك للفحص الآن</h2>
        <p>الصق نصًا أو ارفع ملفًا (PDF, DOCX, TXT)</p>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('student.scan') }}" enctype="multipart/form-data" class="upload-form">
            @csrf

            <textarea name="text" placeholder="الصق النص هنا...">{{ old('text') }}</textarea>

            <p>أو</p>

            <div class="file-upload">
                <input type="file" name="file" id="file-input" accept=".pdf,.docx,.txt">
                <label for="file-input"><i class="fas fa-folder-open"></i> اختر ملفًا</label>
                <span id="file-name">لا يوجد ملف</span>
            </div>

            <button type="submit" class="btn-submit">فحص الآن</button>
        </form>
    </div>

    <div class="recent-table">
        <h2>أحدث التقارير</h2>
        @if ($latestReports->isEmpty())
            <p style="text-align: center; color: var(--text-muted); padding: 20px;">لا توجد تقارير بعد</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>اسم الملف</th>
                        <th>التاريخ</th>
                        <th>نسبة الـ AI</th>
                        <th>الحالة</th>
                        <th>التقرير</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestReports as $report)
                        <tr>
                            <td>{{ $report->submission->title ?? 'بدون عنوان' }}</td>
                            <td>{{ $report->generated_at->format('Y-m-d') }}</td>
                            <td>
                                @if ($report->submission->analysisResult)
                                    <span
                                        class="badge {{ $report->submission->analysisResult->ai_percentage > 30 ? 'bg-high' : 'bg-low' }}">
                                        {{ number_format($report->submission->analysisResult->ai_percentage, 2) }}%
                                    </span>
                                @else
                                    <span class="badge bg-low">-</span>
                                @endif
                            </td>
                            <td>{{ $report->verdict == 'safe' ? 'آمن' : 'مشبوه' }}</td>
                            <td>
                                <a href="{{ route('student.reports.show', $report) }}"
                                    style="color: var(--main-color); text-decoration: none;">
                                    عرض
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @push('scripts')
        <script>
            document.getElementById('file-input').addEventListener('change', function(e) {
                const fileName = e.target.files[0] ? e.target.files[0].name : 'لا يوجد ملف';
                document.getElementById('file-name').textContent = fileName;
            });
        </script>
    @endpush
@endsection
