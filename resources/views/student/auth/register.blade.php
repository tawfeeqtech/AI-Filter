<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل طالب جديد | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* سنستخدم نفس ستايل "المنطقة الوسطى" المريح الذي اتفقنا عليه */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #fdfdfd;
            /* نفس الخلفية الداكنة للاتساق */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .register-card {
            background: #1e293b;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 25px #00000080;
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 1px solid #334155;
        }

        .icon {
            font-size: 3rem;
            color: #2dd4bf;
            margin-bottom: 15px;
        }

        h2 {
            color: #fafafb;
            margin-bottom: 10px;
        }

        p {
            color: #64748b;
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
            color: #94a3b8;
        }

        .input-group input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            background: #f8fafc;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #2dd4bf;
            box-shadow: 0 0 8px rgba(45, 212, 191, 0.2);
        }

        .register-btn {
            width: 100%;
            padding: 12px;
            background: #2dd4bf;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .register-btn:hover {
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
    </style>
</head>

<body>

    <div class="register-card">
        <div class="icon"><i class="fas fa-user-plus"></i></div>
        <h2>حساب طالب جديد</h2>
        <p>انضم إلينا لتبدأ فحص ملفاتك بدقة الذكاء الاصطناعي</p>

        <form method="POST" action="{{ route('student.register') }}">
            @csrf
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="الاسم الكامل" required>
            </div>

            <div class="input-group">
                <i class="fas fa-id-card"></i>
                <input type="text" name="university_number" placeholder="الرقم الجامعي" required>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="البريد الإلكتروني الجامعي" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>

            <button type="submit" class="register-btn">إنشاء الحساب</button>
        </form>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <a href="{{ route('student.login') }}" class="back-link">لديك حساب بالفعل؟ سجل دخولك</a>
    </div>

</body>

</html>
