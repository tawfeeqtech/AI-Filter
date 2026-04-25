<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //         'admin_key' => 'required',
    //     ]);

    //     $profile = AdminProfile::where(
    //         'admin_key',
    //         $request->admin_key
    //     )->first();

    //     if (!$profile || $profile->user->email !== $request->email) {
    //         return back()->withErrors(['login' => 'بيانات غير صحيحة']);
    //     }

    //     if (
    //         Auth::attempt([
    //             'email' => $request->email,
    //             'password' => $request->password,
    //             'status' => 'active'
    //         ])
    //     ) {
    //         return redirect()->route('admin.dashboard');
    //     }

    //     return back()->withErrors(['login' => 'فشل تسجيل الدخول']);
    // }

    public function login(Request $request)
    {
        $request->validate([
            'email'     => 'required|email',
            'password'  => 'required',
            'admin_key' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->adminProfile) {
            return back()->withErrors(['login' => 'بيانات غير صحيحة']);
        }

        if (!Hash::check($request->admin_key, $user->adminProfile->admin_key)) {
            return back()->withErrors(['login' => 'رمز الأمان غير صحيح']);
        }

        if (
            Auth::attempt([
                'email'    => $request->email,
                'password' => $request->password,
                'status'   => 'active',
            ])
        ) {
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'فشل تسجيل الدخول']);
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('admin.login');
    }

    public function showRegister()
    {
        return view('admin.auth.register');
    }
    public function showLogin()
    {
        return view('admin.auth.login');
    }


    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'employee_code' => 'required|string|unique:admin_profiles,employee_code',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'admin_key'     => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $adminRole = Role::where('name', 'admin')->firstOrFail();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role_id'  => $adminRole->id,
                'status'   => 'active',
            ]);

            AdminProfile::create([
                'user_id'       => $user->id,
                'employee_code' => $request->employee_code,
                'admin_key'     => Hash::make($request->admin_key),
            ]);

            DB::commit();

            auth()->login($user);

            return redirect()->route('admin.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['register' => 'فشل تسجيل المسؤول']);
        }
    }
}
