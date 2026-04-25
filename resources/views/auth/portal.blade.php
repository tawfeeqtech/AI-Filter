<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختيار الهوية | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #fff;
            /* نفس خلفية الصفحات السابقة */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #0f172a;
        }

        .container {
            text-align: center;
            width: 100%;
            max-width: 800px;
            padding: 20px;
        }

        h1 {
            margin-bottom: 40px;
            font-size: 2.2rem;
            letter-spacing: 1px;
        }

        .roles-wrapper {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .role-card {
            background: #1e293b;

            width: 280px;
            padding: 50px 30px;
            border-radius: 20px;
            text-decoration: none;
            color: #fff;
            border: 1px solid #334155;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* تمييز كرت الطالب باللون التوركواز */
        .student-card:hover {
            border-color: #2dd4bf;
            box-shadow: 0 10px 30px rgba(45, 212, 191, 0.2);
            transform: translateY(-10px);
        }

        .student-card i {
            color: #2dd4bf;
            font-size: 4.5rem;
            margin-bottom: 20px;
        }

        /* تمييز كرت الأدمن باللون الأزرق السماوي */
        .admin-card:hover {
            border-color: #38bdf8;
            box-shadow: 0 10px 30px rgba(56, 189, 248, 0.2);
            transform: translateY(-10px);
        }

        .admin-card i {
            color: #38bdf8;
            font-size: 4.5rem;
            margin-bottom: 20px;
        }

        .role-card h3 {
            font-size: 1.6rem;
            margin-bottom: 10px;
        }

        .role-card p {
            color: #94a3b8;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .back-home {
            margin-top: 50px;
            display: inline-block;
            color: #64748b;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-home:hover {
            color: #4e87c8;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>مرحباً بك في AI Filter</h1>
        <div class="roles-wrapper">

            <a href="{{ route('student.login') }}" class="role-card student-card">
                <i class="fas fa-user-graduate"></i>
                <h3>بوابة الطالب</h3>
                <p>رفع الملفات، فحص السرقة الأدبية، وتلقي التقارير الذكية.</p>
            </a>

            <a href="{{ route('admin.login') }}" class="role-card admin-card">
                <i class="fas fa-user-shield"></i>
                <h3>بوابة المسؤول</h3>
                <p>إدارة النظام، مراجعة الإحصائيات، والتحكم في صلاحيات المستخدمين.</p>
            </a>

        </div>


        <a href="{{ route('home') }}" class="back-home">
            <i class="fas fa-arrow-right"></i> العودة للرئيسية
        </a>
    </div>

</body>

</html>
