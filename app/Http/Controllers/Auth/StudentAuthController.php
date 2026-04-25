<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'university_number' => 'required',
            'password' => 'required',
        ]);

        $profile = StudentProfile::where(
            'university_number',
            $request->university_number
        )->first();

        if (!$profile) {
            return back()->withErrors(['login' => 'بيانات غير صحيحة']);
        }

        if (
            Auth::attempt([
                'id' => $profile->user_id,
                'password' => $request->password,
                'status' => 'active'
            ])
        ) {
            return redirect()->route('student.dashboard');
        }

        return back()->withErrors(['login' => 'فشل تسجيل الدخول']);
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('student.login');
    }


    public function showRegister()
    {
        return view('student.auth.register');
    }

    public function showLogin()
    {
        return view('student.auth.login');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'university_number' => 'required|string|unique:student_profiles,university_number',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|min:6',
        ]);

        DB::beginTransaction();

        try {
            $studentRole = Role::where('name', 'student')->firstOrFail();

            // إنشاء المستخدم
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role_id'  => $studentRole->id,
                'status'   => 'active',
            ]);

            // إنشاء ملف الطالب
            StudentProfile::create([
                'user_id'           => $user->id,
                'university_number' => $request->university_number,
                'daily_limit'       => 5,
            ]);

            DB::commit();

            auth()->login($user);

            return redirect()->route('student.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['register' => 'حدث خطأ أثناء التسجيل']);
        }
    }
}
