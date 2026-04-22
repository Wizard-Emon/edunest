@extends('layouts.dashboard')
@section('title', 'My Assignments')

@section('sidebar-links')
<a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏠 Dashboard</a>
<a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Browse Courses</a>
<a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-white transition text-sm font-medium">📝 Assignments</a>
<a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🎯 Quizzes</a>
<a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Grades</a>
<a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏆 Certificates</a>
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">My Assignments</h1>
    <p class="text-slate-400 text-sm mt-1">All assignments from your enrolled courses</p>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-700 rounded-lg text-red-400 text-sm">{{ session('error') }}</div>
@endif

@if($assignments->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-4">📝</div>
    <p class="text-slate-400">No assignments yet. Enroll in courses to see assignments here.</p>
</div>
@else
<div class="space-y-4">
    @foreach($assignments as $assignment)
    @php
        $isPast    = $assignment->due_date && $assignment->due_date->isPast();
        $submitted = $assignment->my_submission;
        $canSubmit = !$isPast || $assignment->allow_late;
    @endphp

    <div x-data="{ open: false }" class="bg-slate-800 border border-slate-700 rounded-xl p-5">
        {{-- Header row --}}
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <span class="text-xs text-blue-400 font-medium">{{ $assignment->course->title }}</span>
                <h3 class="font-semibold text-white mt-0.5 mb-1">{{ $assignment->title }}</h3>
                @if($assignment->description)
                <p class="text-sm text-slate-400 mb-3">{{ Str::limit($assignment->description, 160) }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                    @if($assignment->due_date)
                    <span class="{{ $isPast && !$submitted ? 'text-red-400' : '' }}">
                        📅 Due: {{ $assignment->due_date->format('M d, Y g:i A') }}
                    </span>
                    @endif
                    <span>🏅 {{ $assignment->total_marks }} marks</span>
                    @if($assignment->allow_late)
                    <span class="text-yellow-400">Late OK</span>
                    @endif
                </div>
            </div>

            {{-- Status badge + action --}}
            <div class="flex flex-col items-end gap-2 flex-shrink-0">
                @if($submitted)
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-900/40 text-green-400 border border-green-700">
                        ✅ Submitted
                    </span>
                    @if($submitted->marks_obtained ?? false)
                    <span class="text-xs text-slate-400">Score: {{ $submitted->marks_obtained }}/{{ $assignment->total_marks }}</span>
                    @endif
                    @if($canSubmit)
                    <button @click="open = !open"
                            class="text-xs text-blue-400 hover:text-blue-300 underline transition">
                        Resubmit
                    </button>
                    @endif
                @elseif(!$canSubmit)
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-900/40 text-red-400 border border-red-700">
                        ⏰ Overdue
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-900/40 text-yellow-400 border border-yellow-700">
                        ⏳ Pending
                    </span>
                    <button @click="open = !open"
                            class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg font-medium transition">
                        Submit Now
                    </button>
                @endif
            </div>
        </div>

        {{-- Submission form (inline collapsible) --}}
        <div x-show="open" x-transition class="mt-5 pt-5 border-t border-slate-700">
            <form method="POST"
                  action="{{ route('student.assignments.submit', $assignment) }}"
                  enctype="multipart/form-data"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Your Answer / Notes</label>
                    <textarea name="content" rows="5"
                              placeholder="Type your answer, notes, or explanation here..."
                              class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 resize-y">{{ $submitted?->content }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Attach File
                        <span class="text-slate-500 font-normal">(PDF, DOC, DOCX, ZIP, TXT, PNG, JPG — max 10 MB)</span>
                    </label>
                    <input type="file" name="file"
                           class="block w-full text-sm text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                    @if($submitted?->file_name)
                    <p class="text-xs text-slate-500 mt-1">Previously uploaded: {{ $submitted->file_name }}</p>
                    @endif
                </div>

                @if($isPast && $assignment->allow_late)
                <p class="text-xs text-yellow-400">⚠️ You are submitting after the deadline. This will be marked as a late submission.</p>
                @endif

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg font-medium transition">
                        {{ $submitted ? 'Resubmit' : 'Submit Assignment' }}
                    </button>
                    <button type="button" @click="open = false"
                            class="px-4 py-2 text-sm text-slate-400 hover:text-white transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
