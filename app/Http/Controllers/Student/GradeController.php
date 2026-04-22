<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\Submission;

class GradeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $courseIds = $user->enrollments()->pluck('course_id');

        // Assignment grades
        $gradedSubmissions = Submission::where('student_id', $user->id)
            ->whereHas('assignment', fn($q) => $q->whereIn('course_id', $courseIds))
            ->with([
                'assignment:id,title,total_marks,course_id',
                'assignment.course:id,title',
                'grade:id,submission_id,marks,feedback,graded_at,teacher_id',
                'grade.teacher:id,name',
            ])
            ->latest('submitted_at')
            ->get();

        // Quiz grades
        $quizAttempts = QuizAttempt::where('student_id', $user->id)
            ->whereHas('quiz', fn($q) => $q->whereIn('course_id', $courseIds))
            ->with('quiz:id,title,total_marks,pass_marks,course_id', 'quiz.course:id,title')
            ->latest('submitted_at')
            ->get();

        // Per-course summary
        $enrollments = $user->enrollments()->with('course:id,title')->get();
        $summary = $enrollments->map(function ($enrollment) use ($gradedSubmissions, $quizAttempts) {
            $courseId = $enrollment->course_id;

            $assignmentMarks = $gradedSubmissions
                ->filter(fn($s) => $s->assignment->course_id == $courseId && $s->grade)
                ->sum(fn($s) => $s->grade->marks);
            $assignmentTotal = $gradedSubmissions
                ->filter(fn($s) => $s->assignment->course_id == $courseId && $s->grade)
                ->sum(fn($s) => $s->assignment->total_marks);

            $bestQuizScores = $quizAttempts
                ->filter(fn($a) => $a->quiz->course_id == $courseId)
                ->groupBy('quiz_id')
                ->map(fn($group) => $group->max('score'))
                ->sum();
            $quizTotal = $quizAttempts
                ->filter(fn($a) => $a->quiz->course_id == $courseId)
                ->groupBy('quiz_id')
                ->map(fn($group) => $group->first()->total_marks)
                ->sum();

            return [
                'course'           => $enrollment->course,
                'assignment_marks' => $assignmentMarks,
                'assignment_total' => $assignmentTotal,
                'quiz_marks'       => $bestQuizScores,
                'quiz_total'       => $quizTotal,
            ];
        });

        return view('student.grades', compact('gradedSubmissions', 'quizAttempts', 'summary'));
    }
}
