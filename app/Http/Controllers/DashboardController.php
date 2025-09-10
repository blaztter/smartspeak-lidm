<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Classroom;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('dashboard.index', compact('user'));
    }

    public function challenges()
    {
        $user = Auth::user();
        return view('dashboard.challenges', compact('user'));
    }

    public function classes()
    {
        $user = Auth::user();
        $teacherClasses = [];
        $joinedClasses = [];

        if ($user->user_type === 'teacher') {
            $teacherClasses = Classroom::where('teacher_id', $user->id)->latest()->get();
        } else {
            $joinedClasses = \App\Models\Classroom::whereHas('students', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->latest()->get();
        }

        return view('dashboard.classes', compact('user', 'teacherClasses', 'joinedClasses'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.profile', compact('user'));
    }
}
