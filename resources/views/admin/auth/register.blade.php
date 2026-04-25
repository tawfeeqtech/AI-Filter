
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل مسؤول جديد | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f8f8f8;
            /* ستايل المسؤول الداكن والفخم */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .register-card {
            background: #1e293b;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 1px solid #334155;
            color: white;
        }

        .icon {
            font-size: 3rem;
            color: #38bdf8;
            margin-bottom: 15px;
        }

        h2 {
            margin-bottom: 10px;
        }

        p {
            color: #94a3b8;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }

        .input-group {
            margin-bottom: 15px;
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
            border: 1px solid #334155;
            border-radius: 10px;
            outline: none;
            background: #0f172a;
            color: white;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 8px rgba(56, 189, 248, 0.2);
        }

        .register-btn {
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
            margin-top: 10px;
        }

        .register-btn:hover {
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

    <div class="register-card">
        <div class="icon"><i class="fas fa-user-shield"></i></div>
        <h2>تسجيل صلاحيات إدارية</h2>
        <p>يرجى إدخال بياناتك لتقديم طلب وصول للوحة التحكم</p>

        <form method="POST" action="{{ route('admin.register') }}">
            @csrf
            <div class="input-group">
                <i class="fas fa-user-tie"></i>
                <input type="text" name="name" placeholder="الاسم الرباعي" required>
            </div>

            <div class="input-group">
                <i class="fas fa-id-badge"></i>
                <input type="text" name="employee_code" placeholder="الكود الوظيفي / الرقم الإداري" required>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="البريد الإلكتروني الرسمي" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="كلمة مرور قوية" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="admin_key" placeholder="رمز الأمان" required>
            </div>

            <button type="submit" class="register-btn">إرسال طلب الانضمام</button>
        </form>

        <a href="{{ route('admin.login') }}" class="back-link">العودة لصفحة الدخول</a>
    </div>

</body>

</html>
