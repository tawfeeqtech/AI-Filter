<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة المسؤول | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* التنسيق الجمالي - CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f9fafb;
            /* خلفية داكنة جداً للمسؤول */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .login-card {
            background: #1e293b;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            width: 400px;
            text-align: center;
            border: 1px solid #334155;
        }

        .admin-icon {
            font-size: 4rem;
            color: #38bdf8;
            margin-bottom: 20px;
            text-shadow: 0 0 20px rgba(56, 189, 248, 0.3);
        }

        h2 {
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        p {
            color: #94a3b8;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
            text-align: right;
        }

        .input-group i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .input-group input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 10px;
            color: #fff;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #38bdf8;
            border: none;
            border-radius: 10px;
            color: #0f172a;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #0ea5e9;
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .back-link:hover {
            color: #38bdf8;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="admin-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        <h2>بوابة الإدارة</h2>
        <p>قم بتسجيل الدخول لإدارة النظام</p>

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="البريد الإلكتروني الإداري" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>

            <div class="input-group">
                <i class="fas fa-key"></i>
                <input type="password" name="admin_key"  placeholder="رمز الأمان (Admin Key)" required>
            </div>

            <button type="submit" class="login-btn">دخول المسؤول</button>
            <div class="register-link" style="margin-top: 15px; font-size: 0.9rem;">
                <span style="color: #94a3b8;">هل أنت مسؤول جديد؟ </span>
                <a href="{{ route('admin.register') }}" style="color: #38bdf8; text-decoration: none; font-weight: bold;">تقديم
                    طلب صلاحيات</a>
            </div>
        </form>

        <a href="{{ route('portal') }}" class="back-link"><i class="fas fa-arrow-right"></i> العودة لاختيار الهوية</a>
    </div>

</body>

</html>
