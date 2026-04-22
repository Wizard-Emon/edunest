<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function courseIds(): \Illuminate\Support\Collection
    {
        return Course::where('teacher_id', auth()->id())->pluck('id');
    }

    public function index()
    {
        $quizzes = Quiz::whereIn('course_id', $this->courseIds())
            ->with('course:id,title')
            ->withCount(['questions', 'attempts'])
            ->orderByDesc('created_at')
            ->get();
        return view('teacher.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $courses = Course::where('teacher_id', auth()->id())->orderBy('title')->get();
        return view('teacher.quizzes.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'        => 'required|in:' . $this->courseIds()->implode(','),
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'duration'         => 'nullable|integer|min:1',
            'total_marks'      => 'required|integer|min:1',
            'pass_marks'       => 'nullable|integer|min:0',
            'attempts_allowed' => 'nullable|integer|min:1',
            'is_active'        => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $quiz = Quiz::create($data);
        return redirect()->route('teacher.quizzes.show', $quiz)->with('success', 'Quiz created. Now add questions.');
    }

    public function show(Quiz $quiz)
    {
        abort_unless($this->courseIds()->contains($quiz->course_id), 403);
        $quiz->load('questions.options', 'course:id,title');
        $attemptCount = QuizAttempt::where('quiz_id', $quiz->id)->count();
        return view('teacher.quizzes.show', compact('quiz', 'attemptCount'));
    }

    public function toggleActive(Quiz $quiz)
    {
        abort_unless($this->courseIds()->contains($quiz->course_id), 403);
        $quiz->update(['is_active' => !$quiz->is_active]);
        return back()->with('success', 'Quiz status updated.');
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        abort_unless($this->courseIds()->contains($quiz->course_id), 403);
        $data = $request->validate([
            'question'  => 'required|string',
            'type'      => 'required|in:mcq,true_false,short_answer',
            'marks'     => 'required|integer|min:1',
            'options'   => 'required_if:type,mcq,true_false|array',
            'options.*' => 'nullable|string',
            'correct'   => 'required_if:type,mcq,true_false|integer',
        ]);

        $question = Question::create([
            'quiz_id'     => $quiz->id,
            'question'    => $data['question'],
            'type'        => $data['type'],
            'marks'       => $data['marks'],
            'order_index' => $quiz->questions()->max('order_index') + 1,
        ]);

        if (in_array($data['type'], ['mcq', 'true_false']) && !empty($data['options'])) {
            foreach ($data['options'] as $i => $optText) {
                if (!empty($optText)) {
                    Option::create([
                        'question_id'  => $question->id,
                        'option_text'  => $optText,
                        'is_correct'   => ($i == $request->input('correct')),
                        'order_index'  => $i,
                    ]);
                }
            }
        }

        return back()->with('success', 'Question added.');
    }

    public function destroyQuestion(Quiz $quiz, Question $question)
    {
        abort_unless($this->courseIds()->contains($quiz->course_id), 403);
        $question->options()->delete();
        $question->delete();
        return back()->with('success', 'Question deleted.');
    }

    public function attempts(Quiz $quiz)
    {
        abort_unless($this->courseIds()->contains($quiz->course_id), 403);
        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->with('student:id,name,email')
            ->orderByDesc('submitted_at')
            ->get();
        return view('teacher.quizzes.attempts', compact('quiz', 'attempts'));
    }
}
