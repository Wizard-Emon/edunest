@extends('layouts.dashboard')
@section('title', 'Assignments')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Assignments</h1>
    <a href="{{ route('teacher.assignments.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">+ New Assignment</a>
</div>

@if(session('success'))<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>@endif

@if($assignments->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-3">📝</div>
    <p class="text-slate-400">No assignments yet. <a href="{{ route('teacher.assignments.create') }}" class="text-blue-400">Create one →</a></p>
</div>
@else
<div class="space-y-3">
    @foreach($assignments as $a)
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-center justify-between gap-4">
        <div class="flex-1">
            <p class="text-xs text-blue-400 mb-0.5">{{ $a->course->title }}</p>
            <p class="font-semibold text-white">{{ $a->title }}</p>
            <div class="flex gap-4 text-xs text-slate-500 mt-1">
                <span>🏅 {{ $a->total_marks }} marks</span>
                @if($a->due_date)<span>📅 Due {{ $a->due_date->format('M d, Y') }}</span>@endif
                <span>📥 {{ $a->submissions_count }} submission{{ $a->submissions_count != 1 ? 's' : '' }}</span>
            </div>
        </div>
        <div class="flex gap-2 flex-shrink-0">
            <a href="{{ route('teacher.assignments.submissions', $a) }}" class="px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-white text-xs rounded-lg transition">View Submissions</a>
            <a href="{{ route('teacher.assignments.edit', $a) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition">Edit</a>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
