<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <title>الصفحة غير موجودة</title>
    <style>
        body { text-align: center; padding: 100px; font-family: sans-serif; }
        h1 { font-size: 50px; }
        .btn {
            padding: 10px 20px;
            background: #3490dc;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>عذراً، الصفحة غير موجودة!</h1>
    <p>يبدو أنك سلكت طريقاً خاطئاً أو كتبت الرابط بشكل غير صحيح.</p>
    <br>
    {{-- الزر الذي يعيد المستخدم حسب دوره --}}
    <a href="{{ url('/portal') }}" class="btn">العودة للوحة التحكم</a>
</body>
</html>
