@extends('layouts.admin')

@section('title', 'تقارير الفحص')

@section('content')
    <h1>تقارير الفحص 📋</h1>
    <p style="color: #64748b;">مراجعة جميع تقارير الفحص المقدمة من الطلاب</p>

    <div class="data-section">
        <table>
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>اسم الملف</th>
                    <th>التاريخ</th>
                    <th>نسبة الذكاء الاصطناعي</th>
                    <th>الحالة</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td>{{ $report->submission->user->name ?? '—' }}</td>
                        <td>{{ $report->submission->title ?? 'نص غير معنون' }}</td>
                        <td>{{ $report->generated_at->format('Y/m/d H:i') }}</td>
                        <td>
                            @if ($report->submission->analysisResult)
                                {{ number_format($report->submission->analysisResult->ai_percentage, 2) }}%
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if ($report->verdict === 'safe')
                                <span style="color: #16a34a;">آمن</span>
                            @else
                                <span style="color: #ef4444;">مشبوه</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reports.show', $report) }}"
                               style="color: var(--admin-blue); text-decoration: none;">
                                عرض
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">لا توجد تقارير بعد</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $reports->links() }}
        </div>
    </div>
@endsection
