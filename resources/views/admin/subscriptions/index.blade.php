@extends('layouts.admin')

@section('title', 'إدارة الاشتراكات')

@section('content')

    <h1>إدارة الاشتراكات 💳</h1>
    <p style="color: #64748b;">عرض جميع الاشتراكات النشطة والمنتهية</p>

    <div class="admin-stats" style="margin-top: 20px; margin-bottom: 30px;">
        <div class="stat-card"
            style="background: var(--glass-white); backdrop-filter: blur(10px); padding: 20px; border-radius: 15px; text-align: center; border: 1px solid rgba(255,255,255,0.4);">
            <i class="fas fa-wallet" style="font-size: 1.8rem; color: var(--admin-blue); margin-bottom: 10px;"></i>
            <p>إجمالي الأرباح</p>
            <h3 style="font-size: 1.6rem;">{{ number_format($totalRevenue, 2) }} $</h3>
        </div>
    </div>

    <div class="data-section">
        <table>
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>خطة الاشتراك</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>يبدأ من</th>
                    <th>ينتهي في</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subscriptions as $sub)
                    <tr>
                        <td>{{ $sub->user?->name ?? '—' }}</td>
                        <td>{{ $sub->plan_name }}</td>
                        <td>{{ number_format($sub->amount, 2) }} {{ $sub->currency }}</td>
                        <td>
                            @if ($sub->status === 'active')
                                <span style="color: #16a34a; font-weight: bold;">نشط</span>
                            @elseif ($sub->status === 'expired')
                                <span style="color: #94a3b8;">منتهي</span>
                            @else
                                <span style="color: #ef4444;">ملغى</span>
                            @endif
                        </td>
                        <td>{{ $sub->starts_at?->format('Y-m-d') ?? '—' }}</td>
                        <td>{{ $sub->expires_at?->format('Y-m-d') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">لا توجد اشتراكات بعد</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $subscriptions->links() }}
        </div>
    </div>
@endsection
