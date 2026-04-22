<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class StudentController extends Controller
{
    public function index()
    {
        $courseIds = Course::where('teacher_id', auth()->id())->pluck('id');

        $enrollments = Enrollment::whereIn('course_id', $courseIds)
            ->with('student:id,name,email,avatar,created_at', 'course:id,title')
            ->latest()
            ->get();

        // Group by student, collect their courses
        $students = $enrollments->groupBy('student_id')->map(function ($rows) {
            $student = $rows->first()->student;
            $student->enrolled_courses = $rows->map->course;
            $student->total_progress   = round($rows->avg('progress'), 0);
            $student->completed_count  = $rows->where('is_completed', true)->count();
            return $student;
        })->values();

        return view('teacher.students', compact('students'));
    }
}
