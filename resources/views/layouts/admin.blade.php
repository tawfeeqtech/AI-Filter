<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة تحكم الإدارة | AI Filter')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #f4f7f6;
            --sidebar-white: #ffffff;
            --admin-blue: #0284c7;
            --text-dark: #1e293b;
            --glass-white: rgba(255, 255, 255, 0.6);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg-color); display: flex; min-height: 100vh; color: var(--text-dark); }

        .sidebar {
            width: 260px;
            background: var(--sidebar-white);
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 25px;
            position: fixed;
            height: 100%;
        }

        .logo {
            font-size: 1.4rem; font-weight: bold; color: var(--admin-blue);
            margin-bottom: 40px; display: flex; align-items: center; gap: 10px;
        }

        .menu { list-style: none; }
        .menu li { margin-bottom: 10px; }
        .menu a,
        .menu form button[type="submit"] {
            display: flex; align-items: center; padding: 12px 15px;
            color: #64748b; text-decoration: none; border-radius: 10px;
            transition: 0.3s; background: none; border: none; cursor: pointer;
            font: inherit; width: 100%; text-align: right;
        }

        .menu a:hover, .menu a.active,
        .menu form button[type="submit"]:hover {
            background: #f0f9ff;
            color: var(--admin-blue);
        }

        .main-content { margin-right: 260px; padding: 40px; width: 100%; }

        .data-section {
            background: white;
            margin-top: 40px;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: right; padding: 15px; color: #94a3b8; border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        .btn-action {
            padding: 5px 12px; border-radius: 6px; border: none; cursor: pointer; font-size: 0.8rem; text-decoration: none;
        }
        .btn-edit { background: #e0f2fe; color: #0369a1; }
        .btn-delete { background: #fee2e2; color: #991b1b; margin-right: 5px; }

        .alert {
            padding: 10px 15px; border-radius: 8px; margin-bottom: 20px;
        }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }

        .pagination {
            margin-top: 20px; text-align: center;
        }
        .pagination a, .pagination span {
            display: inline-block; padding: 8px 15px; margin: 0 5px;
            border-radius: 8px; text-decoration: none;
        }
        .pagination .active { background: var(--admin-blue); color: white; }
        .pagination a { color: var(--text-dark); border: 1px solid #cbd5e1; }
    </style>
    @stack('style')
</head>
<body>

    @include('layouts.partials.admin-sidebar')

    <main class="main-content">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
