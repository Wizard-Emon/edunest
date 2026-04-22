<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuizRequest;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(int $courseId): JsonResponse
    {
        $quizzes = Quiz::where('course_id', $courseId)
            ->withCount('questions')
            ->get();

        return response()->json(['success' => true, 'data' => $quizzes]);
    }

    public function store(StoreQuizRequest $request, int $courseId): JsonResponse
    {
        $data = $request->validated();
        $quiz = Quiz::create(array_merge(
            collect($data)->except('questions')->toArray(),
            ['course_id' => $courseId]
        ));

        foreach ($data['questions'] as $i => $qData) {
            $question = $quiz->questions()->create([
                'question' => $qData['question'],
                'type' => $qData['type'],
                'marks' => $qData['marks'],
                'order_index' => $i,
            ]);

            if (!empty($qData['options'])) {
                foreach ($qData['options'] as $j => $opt) {
                    $question->options()->create([
                        'option_text' => $opt['option_text'],
                        'is_correct' => $opt['is_correct'] ?? false,
                        'order_index' => $j,
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Quiz created.',
            'data' => $quiz->load('questions.options'),
        ], 201);
    }

    public function start(int $id, QuizService $service): JsonResponse
    {
        $quiz = Quiz::with(['questions.options' => fn($q) => $q->select('id', 'question_id', 'option_text', 'order_index')])->findOrFail($id);

        try {
            $attempt = $service->startAttempt(auth()->user(), $quiz);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getCode() ?: 422);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'attempt_id' => $attempt->id,
                'quiz_title' => $quiz->title,
                'duration' => $quiz->duration,
                'questions' => $quiz->questions->map(fn($q) => [
                    'id' => $q->id,
                    'question' => $q->question,
                    'type' => $q->type,
                    'marks' => $q->marks,
                    'options' => $q->options->map(fn($o) => ['id' => $o->id, 'text' => $o->option_text]),
                ]),
            ],
        ]);
    }

    public function submit(Request $request, int $attemptId, QuizService $service): JsonResponse
    {
        $attempt = QuizAttempt::with('quiz', 'student')->findOrFail($attemptId);

        if ($attempt->student_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if ($attempt->submitted_at) {
            return response()->json(['success' => false, 'message' => 'Already submitted.'], 422);
        }

        $request->validate(['answers' => 'required|array']);
        $attempt = $service->submitAttempt($attempt, $request->answers);

        $totalQuestions = $attempt->quiz->questions()->count();
        $correctCount = $attempt->answers()->where('is_correct', true)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'score' => $attempt->score,
                'total_marks' => $attempt->total_marks,
                'is_passed' => $attempt->is_passed,
                'time_spent' => $attempt->time_spent,
                'correct_answers' => $correctCount,
                'wrong_answers' => $totalQuestions - $correctCount,
            ],
        ]);
    }
}
