@extends('layouts.student')

@section('title', 'فحص جديد')
@push('style')
    <style>
        .scan-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .scan-container h2 {
            margin-bottom: 20px;
            color: var(--text-dark);
        }

        .scan-container p {
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        textarea {
            width: 100%;
            height: 150px;
            padding: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 1rem;
            resize: vertical;
        }

        .file-upload {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .file-upload input[type="file"] {
            display: none;
        }

        .file-upload label {
            background: #f1f5f9;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            color: var(--text-muted);
        }

        .file-upload span {
            color: var(--text-muted);
        }

        .btn-submit {
            background: var(--main-color);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            cursor: pointer;
            align-self: flex-start;
            transition: 0.3s;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .limit-info {
            background: #f0fdfa;
            padding: 12px;
            border-radius: 10px;
            color: var(--main-color);
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
@endpush
@section('content')
    <div class="header-top">
        <h1>فحص جديد 📄</h1>
        <p>ارفع نصًا أو ملفًا للكشف عن استخدام الذكاء الاصطناعي</p>
    </div>

    <div class="scan-container">
        @if (session('success'))
            <div class="alert alert-success" style="background:#dcfce7;color:#166534;">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
               {{ $errors->first() }}
            </div>
        @endif

        {{-- عرض الحد اليومي --}}
        @php
            $used = auth()->user()->submissions()->whereDate('created_at', today())->count();
            $limit = auth()->user()->studentProfile->daily_limit;
            $remaining = max($limit - $used, 0);
        @endphp

        <div class="limit-info">
            ⏳ الفحوصات المتبقية اليوم: <strong>{{ $remaining }}</strong> من {{ $limit }}
        </div>

        <form method="POST" action="{{ route('student.scan') }}" enctype="multipart/form-data">
            @csrf

            <textarea name="text" placeholder="الصق النص الذي تريد فحصه هنا...">{{ old('text') }}</textarea>

            <p style="text-align:center; color:var(--text-muted);">أو</p>

            <div class="file-upload">
                <input type="file" name="file" id="file-input" accept=".pdf,.docx,.txt">
                <label for="file-input"><i class="fas fa-folder-open"></i> اختر ملفًا</label>
                <span id="file-name">لا يوجد ملف محدد</span>
            </div>

            <button type="submit" class="btn-submit">بدء الفحص</button>
        </form>
    </div>
@endsection
