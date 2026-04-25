<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الطالب | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* نفس التنسيق الجمالي لصفحة الأدمن مع تغييرات لونية طفيفة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #fcfcfd;
            /* نفس الخلفية الداكنة للاتساق */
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
            box-shadow: 0 20px 50px #00000080;
            width: 400px;
            text-align: center;
            border: 1px solid #334155;
        }

        .student-icon {
            font-size: 4rem;
            color: #2dd4bf;
            /* لون توركواز مريح للطلاب */
            margin-bottom: 20px;
            text-shadow: 0 0 20px rgba(45, 212, 191, 0.3);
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
            border-color: #2dd4bf;
            box-shadow: 0 0 10px rgba(45, 212, 191, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #2dd4bf;
            border: none;
            border-radius: 10px;
            color: #0f172a;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #14b8a6;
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
            color: #2dd4bf;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="student-icon">
            <i class="fas fa-user-graduate"></i>
        </div>
        <h2>بوابة الطالب</h2>
        <p>سجل دخولك لرفع ملفاتك وفحصها</p>

        <form method="POST" action="{{ route('student.login') }}">
            @csrf

            <div class="input-group">
                <i class="fas fa-id-card"></i>
                <input type="text" name="university_number" placeholder="الرقم الجامعي" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>

             @if ($errors->any())
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <br>

            <button type="submit" class="login-btn">دخول الطالب</button>
            <div class="register-link" style="margin-top: 15px; font-size: 0.9rem;">
                <span>ليس لديك حساب؟ </span>
                <a href="{{ route('student.register') }}"
                    style="color: #2dd4bf; text-decoration: none; font-weight: bold;">إنشاء
                    حساب جديد</a>
            </div>



        </form>

        <a href="{{ route('portal') }}" class="back-link"><i class="fas fa-arrow-right"></i> العودة لاختيار الهوية</a>
    </div>

</body>

</html>
