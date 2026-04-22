@extends('layouts.dashboard')
@section('title', 'Quiz Result')

@section('sidebar-links')
<a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏠 Dashboard</a>
<a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Browse Courses</a>
<a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📝 Assignments</a>
<a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-white transition text-sm font-medium">🎯 Quizzes</a>
<a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Grades</a>
<a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏆 Certificates</a>
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Score card --}}
    <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8 text-center mb-8">
        @if($attempt->is_passed === true)
        <div class="text-6xl mb-3">🎉</div>
        <h2 class="text-2xl font-bold text-green-400 mb-1">You Passed!</h2>
        @elseif($attempt->is_passed === false)
        <div class="text-6xl mb-3">😔</div>
        <h2 class="text-2xl font-bold text-red-400 mb-1">Not Passed</h2>
        @else
        <div class="text-6xl mb-3">📋</div>
        <h2 class="text-2xl font-bold text-white mb-1">Submitted</h2>
        @endif

        <p class="text-slate-400 mb-6">{{ $quiz->title }}</p>

        <div class="inline-flex items-end gap-1 mb-4">
            <span class="text-5xl font-extrabold text-white">{{ $attempt->score }}</span>
            <span class="text-2xl text-slate-400 mb-1">/{{ $attempt->total_marks }}</span>
        </div>

        <div class="flex justify-center gap-8 text-sm text-slate-400 mt-2">
            @if($quiz->pass_marks)<div>Pass mark: <span class="text-white font-medium">{{ $quiz->pass_marks }}</span></div>@endif
            @if($attempt->time_spent)<div>Time: <span class="text-white font-medium">{{ gmdate('i:s', $attempt->time_spent) }}</span></div>@endif
            <div>Submitted: <span class="text-white font-medium">{{ $attempt->submitted_at->format('M d, Y g:i A') }}</span></div>
        </div>

        <div class="flex justify-center gap-3 mt-6">
            <a href="{{ route('student.quizzes') }}"
               class="px-5 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-sm transition">
                ← Back to Quizzes
            </a>
            @php
                $attemptsUsed = \App\Models\QuizAttempt::where('quiz_id',$quiz->id)->where('student_id',auth()->id())->count();
                $canRetake = !$quiz->attempts_allowed || $attemptsUsed < $quiz->attempts_allowed;
            @endphp
            @if($canRetake)
            <a href="{{ route('student.quizzes.show', $quiz) }}"
               class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm transition">
                Retake Quiz
            </a>
            @endif
        </div>
    </div>

    {{-- Answer review --}}
    <h3 class="font-semibold text-lg mb-4">Answer Review</h3>
    <div class="space-y-4">
        @foreach($quiz->questions as $i => $question)
        @php
            $ans = $attempt->answers->firstWhere('question_id', $question->id);
        @endphp
        <div class="bg-slate-800 border rounded-xl p-5
            {{ $ans?->is_correct ? 'border-green-700' : 'border-slate-700' }}">
            <p class="font-medium text-slate-200 mb-3">
                <span class="text-blue-400">Q{{ $i + 1 }}.</span>
                {{ $question->question }}
                <span class="text-xs text-slate-500 ml-1">({{ $question->marks }} mark{{ $question->marks > 1 ? 's' : '' }})</span>
            </p>

            @if($question->type === 'mcq' || $question->type === 'true_false')
            <div class="space-y-2">
                @foreach($question->options as $option)
                @php
                    $isChosen  = $ans?->option_id == $option->id;
                    $isCorrect = $option->is_correct;
                @endphp
                <div class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                    {{ $isCorrect ? 'bg-green-900/30 border border-green-700 text-green-300' : ($isChosen && !$isCorrect ? 'bg-red-900/30 border border-red-700 text-red-300' : 'border border-slate-700 text-slate-400') }}">
                    <span>{{ $isCorrect ? '✅' : ($isChosen ? '❌' : '○') }}</span>
                    {{ $option->option_text }}
                    @if($isChosen && !$isCorrect)<span class="ml-auto text-xs">Your answer</span>@endif
                    @if($isCorrect)<span class="ml-auto text-xs">Correct</span>@endif
                </div>
                @endforeach
            @else
            <div class="p-3 bg-slate-900 rounded-lg text-sm text-slate-300">
                <p class="text-xs text-slate-500 mb-1">Your answer:</p>
                {{ $ans?->text_answer ?? '(no answer)' }}
                <p class="text-xs text-yellow-400 mt-2">Short answers are graded manually by the teacher.</p>
            </div>
            @endif

            <p class="text-xs mt-2 {{ $ans?->is_correct ? 'text-green-400' : 'text-slate-500' }}">
                Marks awarded: {{ $ans?->marks_awarded ?? 0 }}/{{ $question->marks }}
            </p>
        </div>
        @endforeach
    </div>
</div>
@endsection
