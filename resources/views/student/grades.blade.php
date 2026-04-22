@extends('layouts.dashboard')
@section('title', 'My Grades')

@section('sidebar-links')
<a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏠 Dashboard</a>
<a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Browse Courses</a>
<a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📝 Assignments</a>
<a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🎯 Quizzes</a>
<a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-white transition text-sm font-medium">📊 Grades</a>
<a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏆 Certificates</a>
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">My Grades</h1>
    <p class="text-slate-400 text-sm mt-1">Assignment and quiz results across all enrolled courses</p>
</div>

{{-- Per-course summary --}}
@if($summary->isNotEmpty())
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    @foreach($summary as $row)
    @php
        $totalEarned = $row['assignment_marks'] + $row['quiz_marks'];
        $totalPossible = $row['assignment_total'] + $row['quiz_total'];
        $pct = $totalPossible > 0 ? round(($totalEarned / $totalPossible) * 100) : null;
    @endphp
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
        <p class="font-semibold text-white mb-3">{{ $row['course']->title }}</p>
        <div class="flex justify-between text-sm text-slate-400 mb-2">
            <span>Assignments</span>
            <span class="text-white font-medium">{{ $row['assignment_marks'] }} / {{ $row['assignment_total'] }}</span>
        </div>
        <div class="flex justify-between text-sm text-slate-400 mb-3">
            <span>Quizzes (best)</span>
            <span class="text-white font-medium">{{ $row['quiz_marks'] }} / {{ $row['quiz_total'] }}</span>
        </div>
        @if($pct !== null)
        <div class="h-2 bg-slate-700 rounded-full overflow-hidden">
            <div class="h-full rounded-full {{ $pct >= 60 ? 'bg-green-500' : 'bg-red-500' }}"
                 style="width: {{ $pct }}%"></div>
        </div>
        <p class="text-xs text-slate-400 mt-1 text-right">{{ $pct }}% overall</p>
        @else
        <p class="text-xs text-slate-500">No graded work yet</p>
        @endif
    </div>
    @endforeach
</div>
@endif

{{-- Tabs --}}
<div x-data="{ tab: 'assignments' }">
    <div class="flex gap-1 border-b border-slate-700 mb-6">
        <button @click="tab = 'assignments'"
                :class="tab === 'assignments' ? 'border-b-2 border-blue-500 text-white' : 'text-slate-400 hover:text-white'"
                class="px-4 py-2.5 text-sm font-medium transition">
            📝 Assignments ({{ $gradedSubmissions->count() }})
        </button>
        <button @click="tab = 'quizzes'"
                :class="tab === 'quizzes' ? 'border-b-2 border-blue-500 text-white' : 'text-slate-400 hover:text-white'"
                class="px-4 py-2.5 text-sm font-medium transition">
            🎯 Quizzes ({{ $quizAttempts->count() }})
        </button>
    </div>

    {{-- Assignment grades --}}
    <div x-show="tab === 'assignments'">
        @if($gradedSubmissions->isEmpty())
        <p class="text-slate-400 text-sm py-8 text-center">No submitted assignments yet.</p>
        @else
        <div class="space-y-3">
            @foreach($gradedSubmissions as $sub)
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-start justify-between gap-4">
                <div class="flex-1">
                    <p class="text-xs text-blue-400 mb-0.5">{{ $sub->assignment->course->title }}</p>
                    <p class="font-medium text-white">{{ $sub->assignment->title }}</p>
                    <p class="text-xs text-slate-500 mt-1">
                        Submitted {{ $sub->submitted_at->diffForHumans() }}
                        @if($sub->is_late) · <span class="text-yellow-400">Late</span>@endif
                    </p>
                    @if($sub->grade?->feedback)
                    <p class="text-xs text-slate-400 mt-2 italic">"{{ $sub->grade->feedback }}"</p>
                    @endif
                </div>
                <div class="text-right flex-shrink-0">
                    @if($sub->grade)
                    <p class="text-2xl font-bold text-white">{{ $sub->grade->marks }}</p>
                    <p class="text-xs text-slate-400">/ {{ $sub->assignment->total_marks }}</p>
                    @php $pct = round(($sub->grade->marks / $sub->assignment->total_marks) * 100) @endphp
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-xs font-medium
                        {{ $pct >= 80 ? 'bg-green-900/40 text-green-400' : ($pct >= 60 ? 'bg-yellow-900/40 text-yellow-400' : 'bg-red-900/40 text-red-400') }}">
                        {{ $pct }}%
                    </span>
                    @else
                    <span class="px-2 py-1 rounded text-xs bg-slate-700 text-slate-400">Awaiting grade</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Quiz grades --}}
    <div x-show="tab === 'quizzes'">
        @if($quizAttempts->isEmpty())
        <p class="text-slate-400 text-sm py-8 text-center">No quiz attempts yet.</p>
        @else
        <div class="space-y-3">
            @foreach($quizAttempts as $attempt)
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-start justify-between gap-4">
                <div class="flex-1">
                    <p class="text-xs text-blue-400 mb-0.5">{{ $attempt->quiz->course->title }}</p>
                    <p class="font-medium text-white">{{ $attempt->quiz->title }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $attempt->submitted_at->diffForHumans() }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-2xl font-bold text-white">{{ $attempt->score }}</p>
                    <p class="text-xs text-slate-400">/ {{ $attempt->total_marks }}</p>
                    @if($attempt->is_passed !== null)
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-xs font-medium
                        {{ $attempt->is_passed ? 'bg-green-900/40 text-green-400' : 'bg-red-900/40 text-red-400' }}">
                        {{ $attempt->is_passed ? 'Passed' : 'Failed' }}
                    </span>
                    @endif
                    <div class="mt-1">
                        <a href="{{ route('student.quizzes.result', [$attempt->quiz, 'attempt' => $attempt->id]) }}"
                           class="text-xs text-blue-400 hover:text-blue-300 underline">Review</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
