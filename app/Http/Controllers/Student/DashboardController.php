<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $enrollments = $user->enrollments()->with('course:id,title,thumbnail,slug')->latest()->get();
        $upcomingAssignments = $user->enrolledCourses()
            ->with(['assignments' => fn($q) => $q->where('due_date', '>', now())->orderBy('due_date')])
            ->get()
            ->pluck('assignments')
            ->flatten()
            ->take(5);

        $recentNotifications = $user->notifications()->latest()->take(5)->get();

        return view('student.dashboard', compact('user', 'enrollments', 'upcomingAssignments', 'recentNotifications'));
    }
}
