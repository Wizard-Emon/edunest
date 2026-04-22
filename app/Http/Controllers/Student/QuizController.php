<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Option;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $courseIds = $user->enrollments()->pluck('course_id');

        $quizzes = Quiz::whereIn('course_id', $courseIds)
            ->where('is_active', true)
            ->with('course:id,title')
            ->withCount('questions')
            ->get()
            ->map(function ($quiz) use ($user) {
                $quiz->my_attempts = QuizAttempt::where('quiz_id', $quiz->id)
                    ->where('student_id', $user->id)
                    ->orderByDesc('id')
                    ->get();
                $quiz->best_attempt = $quiz->my_attempts
                    ->sortByDesc('score')->first();
                return $quiz;
            });

        return view('student.quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz)
    {
        $user = auth()->user();

        $enrolled = $user->enrollments()->where('course_id', $quiz->course_id)->exists();
        if (!$enrolled) abort(403, 'You are not enrolled in this course.');

        $attemptsCount = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $user->id)
            ->count();

        if ($quiz->attempts_allowed && $attemptsCount >= $quiz->attempts_allowed) {
            return redirect()->route('student.quizzes.result', $quiz)
                ->with('info', 'You have used all allowed attempts.');
        }

        $quiz->load('questions.options');

        return view('student.quizzes.show', compact('quiz', 'attemptsCount'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $user = auth()->user();

        $enrolled = $user->enrollments()->where('course_id', $quiz->course_id)->exists();
        if (!$enrolled) abort(403);

        $quiz->load('questions.options');

        $attempt = QuizAttempt::create([
            'quiz_id'      => $quiz->id,
            'student_id'   => $user->id,
            'total_marks'  => $quiz->total_marks,
            'started_at'   => now()->subSeconds((int) $request->input('time_spent', 0)),
            'submitted_at' => now(),
            'time_spent'   => (int) $request->input('time_spent', 0),
        ]);

        $score = 0;
        foreach ($quiz->questions as $question) {
            $answerKey = 'q_' . $question->id;

            if ($question->type === 'mcq' || $question->type === 'true_false') {
                $optionId = $request->input($answerKey);
                $option   = $optionId ? Option::find($optionId) : null;
                $correct  = $option?->is_correct ?? false;
                $marks    = $correct ? $question->marks : 0;
                $score   += $marks;

                QuizAnswer::create([
                    'attempt_id'    => $attempt->id,
                    'question_id'   => $question->id,
                    'option_id'     => $optionId,
                    'is_correct'    => $correct,
                    'marks_awarded' => $marks,
                ]);
            } else {
                // Short answer — teacher grades manually
                QuizAnswer::create([
                    'attempt_id'  => $attempt->id,
                    'question_id' => $question->id,
                    'text_answer' => $request->input($answerKey),
                    'is_correct'  => false,
                    'marks_awarded' => 0,
                ]);
            }
        }

        $passed = $quiz->pass_marks ? $score >= $quiz->pass_marks : null;
        $attempt->update(['score' => $score, 'is_passed' => $passed]);

        return redirect()->route('student.quizzes.result', [$quiz, 'attempt' => $attempt->id])
            ->with('success', 'Quiz submitted!');
    }

    public function result(Quiz $quiz, Request $request)
    {
        $user = auth()->user();

        $attemptId = $request->query('attempt');
        $attempt   = $attemptId
            ? QuizAttempt::with('answers.question', 'answers.option')
                ->where('student_id', $user->id)->findOrFail($attemptId)
            : QuizAttempt::with('answers.question', 'answers.option')
                ->where('quiz_id', $quiz->id)
                ->where('student_id', $user->id)
                ->latest()->firstOrFail();

        $quiz->load('questions.options');

        return view('student.quizzes.result', compact('quiz', 'attempt'));
    }
}
