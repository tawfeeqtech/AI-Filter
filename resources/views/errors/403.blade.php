<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خطأ في الصلاحيات</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg text-center max-w-md">
        <div class="mb-4">
            <svg class="w-16 h-16 text-red-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">عفواً، لا تملك صلاحية الدخول</h1>
        <p class="text-gray-600 mb-6">
            يبدو أنك تحاول الوصول لصفحة غير مخصصة لنوع حسابك الحالي.
        </p>

        <div class="space-y-3">
            <a href="{{ route('portal') }}" class="block w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-300">
                العودة للرئيسية
            </a>

            <form action="{{ route(auth()->user()->role?->name == 'admin' ? 'admin.logout' : 'student.logout') }}" method="POST" class="block w-full">
                @csrf
                <button type="submit" class="w-full bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded hover:bg-gray-300 transition duration-300">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</body>
</html>
