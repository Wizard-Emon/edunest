@extends('layouts.dashboard')
@section('title', 'Submissions')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('teacher.assignments') }}" class="text-slate-400 hover:text-white transition">← Assignments</a>
    <span class="text-slate-600">/</span>
    <h1 class="text-xl font-bold">{{ $assignment->title }}</h1>
    <span class="text-sm text-slate-400">({{ $submissions->count() }} submissions)</span>
</div>

@if(session('success'))<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>@endif

@if($submissions->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-3">📥</div>
    <p class="text-slate-400">No submissions yet.</p>
</div>
@else
<div class="space-y-4">
    @foreach($submissions as $sub)
    <div x-data="{ grading: false }" class="bg-slate-800 border border-slate-700 rounded-xl p-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                        {{ substr($sub->student->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-white text-sm">{{ $sub->student->name }}</p>
                        <p class="text-xs text-slate-400">{{ $sub->student->email }}</p>
                    </div>
                </div>
                <div class="flex gap-3 text-xs text-slate-500 mt-2 ml-11">
                    <span>📅 {{ $sub->submitted_at->format('M d, Y g:i A') }}</span>
                    @if($sub->is_late)<span class="text-yellow-400">⚠ Late</span>@endif
                    @if($sub->file_name)
                    <a href="{{ asset('storage/'.$sub->file_path) }}" target="_blank" class="text-blue-400 hover:text-blue-300">📎 {{ $sub->file_name }}</a>
                    @endif
                </div>
                @if($sub->content)
                <div class="mt-3 ml-11 p-3 bg-slate-900 rounded-lg text-sm text-slate-300">{{ $sub->content }}</div>
                @endif
            </div>
            <div class="flex flex-col items-end gap-2 flex-shrink-0">
                @if($sub->grade)
                <span class="text-lg font-bold text-white">{{ $sub->grade->marks }}<span class="text-sm text-slate-400">/{{ $assignment->total_marks }}</span></span>
                <span class="text-xs text-green-400">✅ Graded</span>
                <button @click="grading = !grading" class="text-xs text-blue-400 hover:text-blue-300 underline">Re-grade</button>
                @else
                <span class="px-2 py-1 bg-yellow-900/40 border border-yellow-700 text-yellow-400 text-xs rounded-full">Pending</span>
                <button @click="grading = !grading" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition">Grade</button>
                @endif
            </div>
        </div>

        {{-- Grade form --}}
        <div x-show="grading" x-transition class="mt-4 pt-4 border-t border-slate-700 ml-11">
            <form method="POST" action="{{ route('teacher.assignments.grade', [$assignment, $sub]) }}" class="flex items-end gap-3">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Marks (max {{ $assignment->total_marks }})</label>
                    <input type="number" name="marks" value="{{ $sub->grade?->marks }}" min="0" max="{{ $assignment->total_marks }}" required
                           class="w-24 bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs text-slate-400 mb-1">Feedback (optional)</label>
                    <input type="text" name="feedback" value="{{ $sub->grade?->feedback }}" placeholder="Great work! ..."
                           class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <button type="submit" class="px-4 py-1.5 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition flex-shrink-0">Save Grade</button>
                <button type="button" @click="grading = false" class="text-slate-400 hover:text-white text-sm transition">Cancel</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
