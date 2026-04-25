@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@push('style')
    <style>
        /* كروت الإحصائيات الزجاجية */
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            background: var(--glass-white);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            text-align: center;
        }

        .stat-card i {
            font-size: 2rem;
            color: var(--admin-blue);
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-size: 1.8rem;
            margin: 5px 0;
        }

        .stat-card p {
            color: #64748b;
            font-size: 0.9rem;
        }
    </style>
@endpush
@section('content')
    <h1>إدارة النظام 🛡️</h1>
    <p style="color: #64748b;">مرحباً بك يا {{ auth()->user()->name }} في وحدة التحكم المركزية</p>

    <div class="admin-stats">
        <div class="stat-card">
            <i class="fas fa-user-graduate"></i>
            <p>إجمالي الطلاب</p>
            <h3>{{ $totalStudents }}</h3>
        </div>
        <div class="stat-card">
            <i class="fas fa-search"></i>
            <p>عمليات الفحص</p>
            <h3>{{ $totalSubmissions }}</h3>
        </div>
        <div class="stat-card">
            <i class="fas fa-exclamation-triangle"></i>
            <p>حالات مشبوهة</p>
            <h3 style="color: #ef4444;">{{ $suspiciousReports }}</h3>
        </div>
        <div class="stat-card">
            <i class="fas fa-wallet"></i>
            <p>إجمالي الأرباح</p>
            <h3>{{ number_format($totalRevenue, 2) }} $</h3>
        </div>
    </div>

    <div class="data-section">
        <h2>أحدث الطلاب المسجلين</h2>
        <table>
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestStudents as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->created_at->format('Y/m/d') }}</td>
                        <td>
                            @if ($student->status === 'active')
                                <span style="color: #16a34a;">نشط</span>
                            @else
                                <span style="color: #ef4444;">محظور</span>
                            @endif
                        </td>
                        <td>
                            <!-- زر التعديل -->
                            <a href="{{ route('admin.students.edit', $student) }}" class="btn-action btn-edit">
                                تعديل
                            </a>

                            <!-- زر الحظر/التفعيل -->
                            <form method="POST" action="{{ route('admin.students.toggle-status', $student) }}"
                                style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="btn-action {{ $student->status === 'active' ? 'btn-delete' : 'btn-edit' }}">
                                    {{ $student->status === 'active' ? 'حظر' : 'تفعيل' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b;">لا يوجد طلاب</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
