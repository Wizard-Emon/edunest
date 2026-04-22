<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('teacher_id', auth()->id())
            ->withCount(['enrollments as students_count', 'lessons', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->get();

        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('teacher.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'description'   => 'required|string',
            'level'         => 'required|in:beginner,intermediate,advanced',
            'language'      => 'required|string|max:50',
            'price'         => 'required|numeric|min:0',
            'is_free'       => 'boolean',
            'what_you_learn'=> 'nullable|string',
            'requirements'  => 'nullable|string',
            'thumbnail'     => 'nullable|image|max:2048',
        ]);

        $data['teacher_id'] = auth()->id();
        $data['slug']       = Str::slug($data['title']) . '-' . Str::random(5);
        $data['status']     = 'draft';
        $data['is_free']    = $request->boolean('is_free');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create($data);

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Course created! Add lessons to get started.');
    }

    public function show(Course $course)
    {
        $this->authorise($course);

        $course->load([
            'lessons' => fn($q) => $q->orderBy('order_index'),
            'category',
        ]);
        $course->loadCount(['enrollments as students_count', 'reviews']);

        return view('teacher.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $this->authorise($course);
        $categories = Category::orderBy('name')->get();
        return view('teacher.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorise($course);

        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'description'   => 'required|string',
            'level'         => 'required|in:beginner,intermediate,advanced',
            'language'      => 'required|string|max:50',
            'price'         => 'required|numeric|min:0',
            'is_free'       => 'boolean',
            'what_you_learn'=> 'nullable|string',
            'requirements'  => 'nullable|string',
            'thumbnail'     => 'nullable|image|max:2048',
        ]);

        $data['is_free'] = $request->boolean('is_free');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($data);

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function publish(Course $course)
    {
        $this->authorise($course);
        $course->update(['status' => $course->status === 'published' ? 'draft' : 'published']);
        return back()->with('success', 'Course status updated.');
    }

    // Lessons
    public function storeLesson(Request $request, Course $course)
    {
        $this->authorise($course);

        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'section_title' => 'nullable|string|max:255',
            'content'       => 'nullable|string',
            'video_url'     => 'nullable|url',
            'video_type'    => 'nullable|in:youtube,vimeo,upload',
            'duration'      => 'nullable|integer|min:0',
            'is_preview'    => 'boolean',
            'is_published'  => 'boolean',
        ]);

        $data['course_id']   = $course->id;
        $data['slug']        = Str::slug($data['title']) . '-' . Str::random(4);
        $data['order_index'] = $course->lessons()->max('order_index') + 1;
        $data['is_preview']  = $request->boolean('is_preview');
        $data['is_published']= $request->boolean('is_published');

        Lesson::create($data);

        return back()->with('success', 'Lesson added.');
    }

    public function updateLesson(Request $request, Course $course, Lesson $lesson)
    {
        $this->authorise($course);

        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'section_title' => 'nullable|string|max:255',
            'content'       => 'nullable|string',
            'video_url'     => 'nullable|url',
            'duration'      => 'nullable|integer|min:0',
            'is_preview'    => 'boolean',
            'is_published'  => 'boolean',
        ]);

        $data['is_preview']   = $request->boolean('is_preview');
        $data['is_published'] = $request->boolean('is_published');

        $lesson->update($data);

        return back()->with('success', 'Lesson updated.');
    }

    public function destroyLesson(Course $course, Lesson $lesson)
    {
        $this->authorise($course);
        $lesson->delete();
        return back()->with('success', 'Lesson deleted.');
    }

    private function authorise(Course $course): void
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }
    }
}
