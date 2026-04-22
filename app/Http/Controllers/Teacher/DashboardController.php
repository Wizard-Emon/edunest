<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Submission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $courses = $user->courses()
            ->withCount(['enrollments as students_count', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->get();

        $pendingSubmissions = Submission::whereHas('assignment.course', fn($q) => $q->where('teacher_id', $user->id))
            ->where('status', 'submitted')
            ->with(['student:id,name,avatar', 'assignment:id,title,course_id'])
            ->latest('submitted_at')
            ->take(10)
            ->get();

        $totalStudents = $courses->sum('students_count');

        $monthlyEnrollments = Enrollment::whereHas('course', fn($q) => $q->where('teacher_id', $user->id))
            ->selectRaw('MONTH(enrolled_at) as month, COUNT(*) as count')
            ->whereYear('enrolled_at', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month');

        return view('teacher.dashboard', compact('user', 'courses', 'pendingSubmissions', 'totalStudents', 'monthlyEnrollments'));
    }
}
