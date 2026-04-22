<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseWebController extends Controller
{
    public function index(Request $request): View
    {
        $query = Course::with(['teacher:id,name', 'category:id,name'])
            ->published()
            ->withCount(['enrollments as students_count', 'reviews'])
            ->withAvg('reviews', 'rating');

        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        if ($request->category) {
            $query->where('category_id', $request->category);
        }
        if ($request->level) {
            $query->where('level', $request->level);
        }
        if ($request->filled('is_free')) {
            $query->where('is_free', $request->boolean('is_free'));
        }

        match ($request->get('sort', 'newest')) {
            'popular' => $query->orderByDesc('students_count'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        $courses = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('courses')->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function show(string $slug): View
    {
        $course = Course::with([
            'teacher:id,name,bio,avatar',
            'category:id,name',
            'lessons' => fn($q) => $q->where('is_published', true)->orderBy('order_index'),
            'lessons.attachments:id,lesson_id,file_name,file_size',
        ])
            ->withCount(['enrollments as students_count', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->where('slug', $slug)
            ->firstOrFail();

        // Published courses are publicly viewable; no auth check needed here
        $isEnrolled = auth()->check()
            ? $course->enrollments()->where('student_id', auth()->id())->exists()
            : false;

        $sections = $course->lessons->groupBy('section_title');
        $reviews = $course->reviews()->with('student:id,name,avatar')->latest()->take(5)->get();

        return view('courses.show', compact('course', 'isEnrolled', 'sections', 'reviews'));
    }
}
