<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use App\Http\Requests\StoreLessonRequest;

class LessonController extends Controller
{
    public function index(int $courseId): JsonResponse
    {
        $completedIds = auth()->check()
            ? LessonCompletion::where('student_id', auth()->id())->pluck('lesson_id')->toArray()
            : [];

        $lessons = Lesson::with('attachments:id,lesson_id,file_name,file_size,file_type')
            ->where('course_id', $courseId)
            ->where('is_published', true)
            ->orderBy('order_index')
            ->get()
            ->map(fn($l) => array_merge($l->toArray(), [
                'is_completed' => in_array($l->id, $completedIds),
            ]));

        return response()->json(['success' => true, 'data' => $lessons]);
    }

    public function show(int $id): JsonResponse
    {
        $lesson = Lesson::with('attachments', 'course:id,title,teacher_id')->findOrFail($id);

        $isCompleted = auth()->check()
            ? LessonCompletion::where('student_id', auth()->id())->where('lesson_id', $id)->exists()
            : false;

        return response()->json(['success' => true, 'data' => array_merge($lesson->toArray(), ['is_completed' => $isCompleted])]);
    }

    public function store(StoreLessonRequest $request, int $courseId): JsonResponse
    {
        $data = $request->validated();
        $data['course_id'] = $courseId;
        $data['slug'] = Str::slug($data['title']);

        $lesson = Lesson::create($data);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $safeFilename = Str::random(16) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('attachments', $safeFilename, 'public');
                $lesson->attachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Lesson created.', 'data' => $lesson->load('attachments')], 201);
    }

    public function complete(int $id, EnrollmentService $service): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $student = auth()->user();

        LessonCompletion::firstOrCreate([
            'student_id' => $student->id,
            'lesson_id' => $id,
        ]);

        $enrollment = $service->updateProgress($student->id, $lesson->course_id);

        return response()->json([
            'success' => true,
            'message' => 'Lesson marked as completed.',
            'data' => [
                'progress' => $enrollment->progress,
                'is_course_completed' => $enrollment->is_completed,
            ],
        ]);
    }
}
