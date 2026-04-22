<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\AssignmentCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\StoreCourseRequest;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\CourseReview;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Course::with(['teacher:id,name,avatar', 'category:id,name'])
            ->published()
            ->withCount(['enrollments as students_count', 'lessons', 'reviews'])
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

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'popular' => $query->orderByDesc('students_count'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        $courses = $query->paginate($request->get('per_page', 12));

        return response()->json(['success' => true, 'data' => $courses]);
    }

    public function show(string $slug): JsonResponse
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

        $isEnrolled = auth()->check()
            ? $course->enrollments()->where('student_id', auth()->id())->exists()
            : false;

        $sections = $course->lessons->groupBy('section_title')->map(fn($lessons, $title) => [
            'title' => $title,
            'lessons' => $lessons->map(fn($l) => [
                'id' => $l->id,
                'title' => $l->title,
                'duration' => $l->duration,
                'is_preview' => $l->is_preview,
                'order_index' => $l->order_index,
                'is_completed' => false,
            ])->values(),
        ])->values();

        return response()->json(['success' => true, 'data' => array_merge(
            $course->toArray(),
            ['sections' => $sections, 'is_enrolled' => $isEnrolled, 'total_duration' => $course->total_duration]
        )]);
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['teacher_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);
        $data['status'] = 'pending';

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Course created. Pending admin approval.',
            'data' => ['id' => $course->id, 'slug' => $course->slug, 'status' => $course->status],
        ], 201);
    }

    public function update(StoreCourseRequest $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($data);
        return response()->json(['success' => true, 'message' => 'Course updated.', 'data' => $course]);
    }

    public function destroy(Course $course): JsonResponse
    {
        $this->authorize('delete', $course);
        $course->delete();
        return response()->json(['success' => true, 'message' => 'Course deleted.']);
    }

    public function enroll(int $id, EnrollmentService $service): JsonResponse
    {
        $course = Course::published()->findOrFail($id);
        try {
            $enrollment = $service->enroll(auth()->user(), $course);
            return response()->json([
                'success' => true,
                'message' => 'Successfully enrolled!',
                'data' => ['enrollment_id' => $enrollment->id, 'progress' => 0],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }

    public function myCourses(Request $request): JsonResponse
    {
        $enrollments = auth()->user()->enrollments()
            ->with(['course:id,title,thumbnail,slug'])
            ->get()
            ->map(fn($e) => [
                'id' => $e->course->id,
                'title' => $e->course->title,
                'thumbnail' => $e->course->thumbnail ? asset('storage/' . $e->course->thumbnail) : null,
                'progress' => $e->progress,
                'is_completed' => $e->is_completed,
                'enrolled_at' => $e->enrolled_at?->toISOString(),
            ]);

        return response()->json(['success' => true, 'data' => $enrollments]);
    }

    public function storeReview(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:2000',
        ]);

        $course = Course::findOrFail($id);
        $isEnrolled = $course->enrollments()->where('student_id', auth()->id())->exists();
        if (!$isEnrolled) {
            return response()->json(['success' => false, 'message' => 'You must be enrolled to review this course.'], 403);
        }

        CourseReview::updateOrCreate(
            ['course_id' => $id, 'student_id' => auth()->id()],
            ['rating' => $request->rating, 'review' => $request->review]
        );

        return response()->json(['success' => true, 'message' => 'Review submitted.']);
    }

    public function reviews(int $id): JsonResponse
    {
        $reviews = CourseReview::with('student:id,name,avatar')
            ->where('course_id', $id)
            ->latest()
            ->paginate(10);

        return response()->json(['success' => true, 'data' => $reviews]);
    }

    public function storeAssignment(StoreAssignmentRequest $request, int $courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);
        $data = $request->validated();
        $data['course_id'] = $courseId;

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('assignment-attachments', 'public');
        }

        $assignment = Assignment::create($data);
        event(new AssignmentCreated($assignment));

        return response()->json([
            'success' => true,
            'message' => 'Assignment created.',
            'data' => $assignment,
        ], 201);
    }

    public function assignments(int $courseId): JsonResponse
    {
        $assignments = Assignment::where('course_id', $courseId)
            ->withCount('submissions')
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $assignments]);
    }
}
