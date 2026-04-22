@extends('layouts.dashboard')
@section('title', 'Quizzes')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Quizzes</h1>
    <a href="{{ route('teacher.quizzes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">+ New Quiz</a>
</div>

@if(session('success'))<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>@endif

@if($quizzes->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-3">🎯</div>
    <p class="text-slate-400">No quizzes yet. <a href="{{ route('teacher.quizzes.create') }}" class="text-blue-400">Create one →</a></p>
</div>
@else
<div class="space-y-3">
    @foreach($quizzes as $quiz)
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-center justify-between gap-4">
        <div class="flex-1">
            <p class="text-xs text-blue-400 mb-0.5">{{ $quiz->course->title }}</p>
            <p class="font-semibold text-white">{{ $quiz->title }}</p>
            <div class="flex gap-4 text-xs text-slate-500 mt-1">
                <span>❓ {{ $quiz->questions_count }} questions</span>
                <span>🏅 {{ $quiz->total_marks }} marks</span>
                <span>👥 {{ $quiz->attempts_count }} attempts</span>
                <span class="{{ $quiz->is_active ? 'text-green-400' : 'text-slate-500' }}">
                    {{ $quiz->is_active ? '● Active' : '○ Inactive' }}
                </span>
            </div>
        </div>
        <div class="flex gap-2 flex-shrink-0">
            <a href="{{ route('teacher.quizzes.attempts', $quiz) }}" class="px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-white text-xs rounded-lg transition">Attempts</a>
            <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition">Manage</a>
            <form method="POST" action="{{ route('teacher.quizzes.toggle', $quiz) }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs rounded-lg transition {{ $quiz->is_active ? 'bg-amber-700 hover:bg-amber-600' : 'bg-green-700 hover:bg-green-600' }} text-white">
                    {{ $quiz->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
