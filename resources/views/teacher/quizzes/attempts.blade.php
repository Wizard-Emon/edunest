@extends('layouts.dashboard')
@section('title', 'Quiz Attempts')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('teacher.quizzes') }}" class="text-slate-400 hover:text-white transition">← Quizzes</a>
    <span class="text-slate-600">/</span>
    <h1 class="text-xl font-bold">{{ $quiz->title }} — Attempts</h1>
    <span class="text-sm text-slate-400">({{ $attempts->count() }})</span>
</div>

@if($attempts->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-3">🎯</div>
    <p class="text-slate-400">No attempts yet.</p>
</div>
@else
<div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-slate-400 text-xs border-b border-slate-700 bg-slate-900/50">
                <th class="text-left px-4 py-3">Student</th>
                <th class="text-left px-4 py-3">Score</th>
                <th class="text-left px-4 py-3">Result</th>
                <th class="text-left px-4 py-3">Time Spent</th>
                <th class="text-left px-4 py-3">Submitted</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700">
            @foreach($attempts as $attempt)
            <tr class="hover:bg-slate-700/30 transition">
                <td class="px-4 py-3">
                    <p class="font-medium text-white">{{ $attempt->student->name }}</p>
                    <p class="text-xs text-slate-400">{{ $attempt->student->email }}</p>
                </td>
                <td class="px-4 py-3 font-semibold text-white">
                    {{ $attempt->score }} / {{ $attempt->total_marks }}
                    <span class="text-xs text-slate-400 ml-1">({{ $attempt->total_marks > 0 ? round(($attempt->score / $attempt->total_marks) * 100) : 0 }}%)</span>
                </td>
                <td class="px-4 py-3">
                    @if($attempt->is_passed === true)
                    <span class="px-2 py-0.5 rounded-full text-xs bg-green-900/40 text-green-400 border border-green-700">Passed</span>
                    @elseif($attempt->is_passed === false)
                    <span class="px-2 py-0.5 rounded-full text-xs bg-red-900/40 text-red-400 border border-red-700">Failed</span>
                    @else
                    <span class="text-slate-400 text-xs">—</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-slate-400 text-xs">
                    {{ $attempt->time_spent ? gmdate('i:s', $attempt->time_spent) : '—' }}
                </td>
                <td class="px-4 py-3 text-slate-400 text-xs">{{ $attempt->submitted_at->diffForHumans() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
