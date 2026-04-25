@extends('layouts.admin')

@section('title', 'إدارة الطلاب')

@section('content')
    <h1>إدارة الطلاب 🎓</h1>
    <p style="color: #64748b;">عرض وتحديث حالة الطلاب المسجلين</p>

    <div class="data-section">
        <table>
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>رقم الجامعة</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->studentProfile?->university_number ?? '—' }}</td>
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


                            <form method="POST" action="{{ route('admin.students.toggle-status', $student) }}" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-action {{ $student->status === 'active' ? 'btn-delete' : 'btn-edit' }}">
                                    {{ $student->status === 'active' ? 'حظر' : 'تفعيل' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">لا يوجد طلاب مسجلين</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $students->links() }}
        </div>
    </div>
@endsection
