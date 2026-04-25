@extends('layouts.admin')

@section('title', 'تعديل بيانات الطالب')

@section('content')
    <h1>تعديل بيانات الطالب 📝</h1>
    <p style="color: #64748b;">قم بتحديث معلومات الطالب أدناه</p>

    <div class="data-section">
        <form method="POST" action="{{ route('admin.students.update', $student) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--text-dark);">
                    الاسم الكامل
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem;">
                @error('name')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--text-dark);">
                    البريد الإلكتروني
                </label>
                <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem;">
                @error('email')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="university_number" style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--text-dark);">
                    رقم الجامعة
                </label>
                <input type="text" id="university_number" name="university_number"
                    value="{{ old('university_number', $student->studentProfile?->university_number) }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem;">
                @error('university_number')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 30px;">
                <label for="daily_limit" style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--text-dark);">
                    الحد اليومي للفحوصات
                </label>
                <input type="number" id="daily_limit" name="daily_limit"
                    value="{{ old('daily_limit', $student->studentProfile?->daily_limit ?? 5) }}" min="1" required
                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem;">
                @error('daily_limit')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" style="
                    background: var(--admin-blue);
                    color: white;
                    padding: 12px 25px;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-size: 1rem;
                ">
                    حفظ التغييرات
                </button>

                <a href="{{ route('admin.students.index') }}" style="
                    background: #f1f5f9;
                    color: var(--text-dark);
                    padding: 12px 25px;
                    text-decoration: none;
                    border-radius: 8px;
                    display: inline-block;
                    text-align: center;
                ">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
@endsection
