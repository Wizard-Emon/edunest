<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_courses' => Course::count(),
            'published_courses' => Course::where('status', 'published')->count(),
            'pending_courses' => Course::where('status', 'pending')->count(),
            'total_enrollments' => Enrollment::count(),
        ];

        $pendingCourses = Course::with('teacher:id,name', 'category:id,name')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()->take(5)->get();

        $monthlyEnrollments = Enrollment::selectRaw('MONTH(enrolled_at) as month, COUNT(*) as count')
            ->whereYear('enrolled_at', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month');

        $chartData = collect(range(1, 12))->map(fn($m) => $monthlyEnrollments[$m] ?? 0)->values();

        return view('admin.dashboard', compact('stats', 'pendingCourses', 'recentUsers', 'chartData'));
    }
}
