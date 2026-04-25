<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة تحكم الطالب | AI Filter')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
                :root {
            --bg-color: #f4f7f6;
            --sidebar-color: #ffffff;
            --main-color: #2dd4bf;
            /* التوركواز الخاص بالطالب */
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            display: flex;
            min-height: 100vh;
        }

        /* القائمة الجانبية - Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-color);
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 20px;
            position: fixed;
            height: 100%;
        }

        .sidebar .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--main-color);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 15px;
        }

        .sidebar-menu a,
        .sidebar-menu form button[type="submit"] {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
            background: none;
            border: none;
            cursor: pointer;
            font: inherit;
            width: 100%;
            text-align: right;
        }

        .sidebar-menu a i,
        .sidebar-menu form button[type="submit"] i {
            margin-left: 10px;
            width: 20px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active,
        .sidebar-menu form button[type="submit"]:hover {
            background: #f0fdfa;
            color: var(--main-color);
        }

        /* المحتوى الرئيسي */
        .main-content {
            margin-right: 260px; padding: 40px; width: 100%;
        }

        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }


        /* الكروت السريعة */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card i {
            font-size: 2rem;
            color: var(--main-color);
        }

        .card-info h3 {
            font-size: 1.5rem;
            color: var(--text-dark);
        }

        .card-info p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* منطقة رفع الملفات */
        .upload-container {
            background: white;
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
            transition: 0.3s;
        }

        .upload-container:hover {
            border-color: var(--main-color);
            background: #f0fdfa;
        }

        .upload-container i {
            font-size: 4rem;
            color: #94a3b8;
            margin-bottom: 20px;
        }

        .upload-form textarea {
            width: 100%;
            height: 120px;
            padding: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 1rem;
            resize: vertical;
            margin: 15px 0;
            direction: rtl;
        }

        .file-upload {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 15px 0;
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
            padding: 10px 25px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        /* جدول النتائج */
        .recent-table {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .recent-table h2 {
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        th {
            padding: 15px;
            color: var(--text-muted);
            border-bottom: 1px solid #f1f5f9;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .bg-low {
            background: #dcfce7;
            color: #166534;
        }

        .bg-high {
            background: #fee2e2;
            color: #991b1b;
        }

        /* رسائل الخطأ */
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

    </style>
    @stack('style')
</head>
<body>

    @include('layouts.partials.student-sidebar')

    <div class="main-content">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
