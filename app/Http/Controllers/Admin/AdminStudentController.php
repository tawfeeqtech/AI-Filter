<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminStudentController extends Controller
{
    public function index()
    {
        $students = User::whereHas('role', fn($q) => $q->where('name', 'student'))
            ->with('studentProfile')->latest()
            ->paginate(15);

        return view('admin.students.index', compact('students'));
    }

    public function toggleStatus(User $student)
    {
        if ($student->role->name !== 'student') {
            abort(403);
        }

        $student->status = $student->status === 'active' ? 'blocked' : 'active';
        $student->save();

        return back()->with('success', 'تم تحديث حالة الطالب بنجاح.');
    }

    public function edit(User $student)
    {
        if ($student->role->name !== 'student') {
            abort(404);
        }
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->id,
            'university_number' => 'required|unique:student_profiles,university_number,' . $student->studentProfile->id,
            'daily_limit' => 'required|integer|min:1',
        ]);

        $student->update($request->only('name', 'email'));
        $student->studentProfile->update($request->only('university_number', 'daily_limit'));

        return redirect()->route('admin.students.index')->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }
}
