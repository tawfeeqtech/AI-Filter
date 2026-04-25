@extends('layouts.student')

@section('title', 'تقاريري السابقة')
@push('style')
<style>
        .reports-table {
            background: white; padding: 25px; border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; text-align: right; }
        th { padding: 15px; color: var(--text-muted); border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        .badge { padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; font-weight: bold; }
        .bg-safe { background: #dcfce7; color: #166534; }
        .bg-suspicious { background: #fee2e2; color: #991b1b; }

        .view-link {
            color: var(--main-color); text-decoration: none;
            font-weight: bold;
        }

        .pagination {
            margin-top: 20px; text-align: center;
        }

        .pagination a, .pagination span {
            display: inline-block; padding: 8px 15px; margin: 0 5px;
            border-radius: 8px; text-decoration: none;
        }

        .pagination .active {
            background: var(--main-color); color: white;
        }

        .pagination a {
            color: var(--text-dark); border: 1px solid #cbd5e1;
        }

</style>
@endpush
@section('content')
    <div class="header-top">
         <h1>تقاريري السابقة 📊</h1>
        <p>عرض جميع الفحوصات السابقة مع نتائجها</p>
    </div>

    <div class="reports-table">
        @if ($reports->isEmpty())
            <p style="text-align:center; color:var(--text-muted); padding: 30px;">لا توجد تقارير حتى الآن.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>اسم الملف / العنوان</th>
                        <th>التاريخ</th>
                        <th>نسبة الذكاء الاصطناعي</th>
                        <th>الحالة</th>
                        <th>التفاصيل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $report->submission->title ?? 'نص غير معنون' }}</td>
                            <td>{{ $report->generated_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if ($report->submission->analysisResult)
                                    {{ number_format($report->submission->analysisResult->ai_percentage, 2) }}%
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($report->verdict === 'safe')
                                    <span class="badge bg-safe">آمن</span>
                                @else
                                    <span class="badge bg-suspicious">مشبوه</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('student.reports.show', $report) }}" class="view-link">عرض</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection
