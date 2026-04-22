<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function stats(): JsonResponse
    {
        $totalUsers = User::count();
        $byRole = User::selectRaw('role, count(*) as count')->groupBy('role')->pluck('count', 'role');

        $monthlyEnrollments = Enrollment::selectRaw('MONTH(enrolled_at) as month, COUNT(*) as count')
            ->whereYear('enrolled_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $topCourses = Course::with('teacher:id,name')
            ->published()
            ->withCount('enrollments as students_count')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('students_count')
            ->take(5)
            ->get(['id', 'title', 'thumbnail', 'teacher_id']);

        $recentUsers = User::latest()->take(5)->get(['id', 'name', 'email', 'role', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => $totalUsers,
                'total_students' => $byRole['student'] ?? 0,
                'total_teachers' => $byRole['teacher'] ?? 0,
                'total_courses' => Course::count(),
                'published_courses' => Course::where('status', 'published')->count(),
                'pending_courses' => Course::where('status', 'pending')->count(),
                'total_enrollments' => Enrollment::count(),
                'monthly_enrollments' => collect(range(1, 12))->map(fn($m) => $monthlyEnrollments[$m] ?? 0)->values(),
                'top_courses' => $topCourses,
                'recent_users' => $recentUsers,
            ],
        ]);
    }

    public function users(Request $request): JsonResponse
    {
        $query = User::query();

        if ($request->role) $query->where('role', $request->role);
        if ($request->search) $query->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%");

        $users = $query->withCount(['enrollments', 'courses'])->latest()->paginate(20);
        return response()->json(['success' => true, 'data' => $users]);
    }

    public function toggleUserStatus(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        if ($user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Cannot deactivate admin accounts.'], 403);
        }
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        return response()->json(['success' => true, 'message' => "User {$status}.", 'is_active' => $user->is_active]);
    }

    public function pendingCourses(): JsonResponse
    {
        $courses = Course::with('teacher:id,name', 'category:id,name')
            ->where('status', 'pending')
            ->withCount('lessons')
            ->latest()
            ->get();
        return response()->json(['success' => true, 'data' => $courses]);
    }

    public function approveCourse(int $id): JsonResponse
    {
        $course = Course::where('status', 'pending')->findOrFail($id);
        $course->update(['status' => 'published']);
        return response()->json(['success' => true, 'message' => 'Course published successfully.']);
    }

    public function rejectCourse(Request $request, int $id): JsonResponse
    {
        $request->validate(['reason' => 'required|string|max:1000']);
        $course = Course::where('status', 'pending')->findOrFail($id);
        $course->update(['status' => 'rejected', 'rejection_reason' => $request->reason]);
        return response()->json(['success' => true, 'message' => 'Course rejected.']);
    }
}
