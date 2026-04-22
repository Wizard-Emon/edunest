<?php

namespace App\Services;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Notifications\QuizResultNotification;

class QuizService
{
    public function startAttempt(User $student, Quiz $quiz): QuizAttempt
    {
        $attemptCount = QuizAttempt::where('student_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->count();

        if ($attemptCount >= $quiz->attempts_allowed) {
            throw new \Exception('Maximum attempts reached for this quiz.', 422);
        }

        return QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'total_marks' => $quiz->total_marks,
            'started_at' => now(),
        ]);
    }

    public function submitAttempt(QuizAttempt $attempt, array $answers): QuizAttempt
    {
        // Eager-load all questions with options to avoid N+1
        $questions = Question::with('options')
            ->whereIn('id', array_keys($answers))
            ->get()
            ->keyBy('id');

        $score = 0;

        foreach ($answers as $questionId => $optionId) {
            $question = $questions->get($questionId);
            if (!$question) continue;

            $option = $question->options->firstWhere('id', $optionId);
            $correct = $option?->is_correct ?? false;
            $marks = $correct ? $question->marks : 0;
            $score += $marks;

            QuizAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'option_id' => $optionId,
                'is_correct' => $correct,
                'marks_awarded' => $marks,
            ]);
        }

        $attempt->update([
            'score' => $score,
            'is_passed' => $score >= $attempt->quiz->pass_marks,
            'submitted_at' => now(),
            'time_spent' => now()->diffInSeconds($attempt->started_at),
        ]);

        $attempt->student->notify(new QuizResultNotification($attempt));

        return $attempt->fresh();
    }
}
