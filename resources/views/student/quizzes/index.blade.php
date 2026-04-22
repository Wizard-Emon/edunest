@extends('layouts.dashboard')
@section('title', 'My Quizzes')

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
<div class="mb-6">
    <h1 class="text-2xl font-bold">My Quizzes</h1>
    <p class="text-slate-400 text-sm mt-1">Quizzes from your enrolled courses</p>
</div>

@if($quizzes->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-4">🎯</div>
    <p class="text-slate-400">No quizzes available yet.</p>
</div>
@else
<div class="space-y-4">
    @foreach($quizzes as $quiz)
    @php
        $best       = $quiz->best_attempt;
        $attempts   = $quiz->my_attempts->count();
        $maxAttempts = $quiz->attempts_allowed ?? '∞';
        $exhausted  = $quiz->attempts_allowed && $attempts >= $quiz->attempts_allowed;
    @endphp
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-5 flex items-start justify-between gap-4">
        <div class="flex-1">
            <span class="text-xs text-blue-400 font-medium">{{ $quiz->course->title }}</span>
            <h3 class="font-semibold text-white mt-0.5 mb-1">{{ $quiz->title }}</h3>
            @if($quiz->description)
            <p class="text-sm text-slate-400 mb-3">{{ Str::limit($quiz->description, 120) }}</p>
            @endif
            <div class="flex flex-wrap gap-4 text-xs text-slate-500">
                <span>❓ {{ $quiz->questions_count }} questions</span>
                <span>🏅 {{ $quiz->total_marks }} marks</span>
                @if($quiz->pass_marks)<span>✅ Pass: {{ $quiz->pass_marks }}</span>@endif
                @if($quiz->duration)<span>⏱️ {{ $quiz->duration }} min</span>@endif
                <span>🔄 Attempts: {{ $attempts }}/{{ $maxAttempts }}</span>
            </div>
            @if($best)
            <p class="text-xs mt-2 {{ $best->is_passed ? 'text-green-400' : 'text-red-400' }}">
                Best score: {{ $best->score }}/{{ $best->total_marks }}
                {{ $best->is_passed ? '— Passed ✅' : '— Not passed' }}
            </p>
            @endif
        </div>
        <div class="flex flex-col gap-2 flex-shrink-0 items-end">
            @if(!$exhausted)
            <a href="{{ route('student.quizzes.show', $quiz) }}"
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg font-medium transition">
                {{ $attempts > 0 ? 'Retake Quiz' : 'Start Quiz' }}
            </a>
            @else
            <span class="px-3 py-1 rounded-full text-xs bg-slate-700 text-slate-400">No attempts left</span>
            @endif
            @if($attempts > 0)
            <a href="{{ route('student.quizzes.result', $quiz) }}"
               class="text-xs text-blue-400 hover:text-blue-300 underline transition">
                View Results
            </a>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
