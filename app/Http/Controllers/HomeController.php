<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredCourses = Course::with('teacher:id,name')
            ->published()
            ->withCount(['enrollments as students_count', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('courses')->get();

        return view('home', compact('featuredCourses', 'categories'));
    }
}
