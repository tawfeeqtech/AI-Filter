@extends('layouts.student')

@section('title', 'إعدادات الحساب')
@push('style')
    <style>
        .settings-form {
            background: white; padding: 40px; border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);

        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block; margin-bottom: 8px; font-weight: bold; color: var(--text-dark);
        }

        .form-group input {
            width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1;
            border-radius: 10px; font-size: 1rem;
        }

        .btn-submit {
            background: var(--main-color); color: white; padding: 12px 30px;
            border: none; border-radius: 10px; font-size: 1.1rem; cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        .alert {
            padding: 10px 15px; border-radius: 8px; margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7; color: #166534;
        }

        .alert-error {
            background: #fee2e2; color: #991b1b;
        }

    </style>
@endpush
@section('content')
    <div class="header-top">
        <h1>إعدادات الحساب ⚙️</h1>
        <p>قم بتحديث معلومات حسابك</p>
    </div>

    <div class="settings-form">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('student.settings') }}">
            @csrf
            @method('POST')

            <div class="form-group">
                <label for="name">الاسم الكامل</label>
                <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" value="{{ auth()->user()->email }}" disabled style="background:#f1f5f9;">
                <small style="color:var(--text-muted);">لا يمكن تغيير البريد الإلكتروني حاليًا</small>
            </div>

            <div class="form-group">
                <label for="university_number">رقم الجامعة</label>
                <input type="text" id="university_number" value="{{ auth()->user()->studentProfile->university_number }}" disabled style="background:#f1f5f9;">
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور الجديدة (اختياري)</label>
                <input type="password" id="password" name="password" placeholder="اتركه فارغًا إذا لم ترد التغيير">
            </div>

            <div class="form-group">
                <label for="password_confirmation">تأكيد كلمة المرور</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="أعد إدخال كلمة المرور">
            </div>

            <button type="submit" class="btn-submit">حفظ التغييرات</button>
        </form>
    </div>
@endsection
