@extends('layouts.dashboard')
@section('title', 'Student Dashboard')

@section('sidebar-links')
<a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
<a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Browse Courses</a>
<a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium {{ request()->routeIs('student.assignments') ? 'bg-slate-800 text-white' : '' }}">📝 Assignments</a>
<a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium {{ request()->routeIs('student.quizzes*') ? 'bg-slate-800 text-white' : '' }}">🎯 Quizzes</a>
<a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Grades</a>
<a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏆 Certificates</a>
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
{{-- Welcome Banner --}}
<div class="mb-6">
    <h1 class="text-2xl font-bold mb-1">Welcome back, {{ $user->name }}! 👋</h1>
    <p class="text-slate-400 text-sm">{{ now()->format('l, F j, Y') }}</p>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['📚', 'Enrolled', $enrollments->count(), 'courses'],
        ['✅', 'Completed', $enrollments->where('is_completed', true)->count(), 'courses'],
        ['⏳', 'Pending', $upcomingAssignments->count(), 'tasks'],
        ['🔔', 'Notifications', $recentNotifications->whereNull('read_at')->count(), 'new'],
    ] as [$icon, $label, $val, $unit])
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <div class="text-2xl mb-2">{{ $icon }}</div>
        <div class="text-2xl font-bold text-blue-400">{{ $val }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $label }} {{ $unit }}</div>
    </div>
    @endforeach
</div>

{{-- Continue Learning --}}
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4">Continue Learning</h2>
    @forelse($enrollments as $enrollment)
    <div class="flex items-center gap-4 py-3 border-b border-slate-700 last:border-0">
        <div class="flex-1 min-w-0">
            <p class="font-medium text-sm truncate">{{ $enrollment->course->title }}</p>
            <div class="h-2 bg-slate-700 rounded-full overflow-hidden mt-2">
                <div class="h-full bg-gradient-to-r from-blue-500 to-purple-500 rounded-full transition-all duration-500" style="width: {{ $enrollment->progress }}%"></div>
            </div>
            <p class="text-xs text-slate-400 mt-1">{{ $enrollment->progress }}% complete</p>
        </div>
        <a href="{{ route('courses.show', $enrollment->course->slug) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium text-xs px-3 py-1.5 flex-shrink-0">
            {{ $enrollment->is_completed ? 'Review' : 'Continue' }} →
        </a>
    </div>
    @empty
    <p class="text-slate-400 text-sm">No courses yet. <a href="{{ route('courses.index') }}" class="text-blue-400">Browse courses →</a></p>
    @endforelse
</div>

{{-- Upcoming Deadlines --}}
@if($upcomingAssignments->count())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
    <h2 class="text-lg font-semibold mb-4">Upcoming Deadlines</h2>
    <div class="space-y-3">
        @foreach($upcomingAssignments as $assignment)
        <div class="flex items-center justify-between p-3 bg-slate-700 rounded-lg">
            <div>
                <p class="text-sm font-medium">📝 {{ $assignment->title }}</p>
                <p class="text-xs text-slate-400">{{ $assignment->course->title }}</p>
            </div>
            <span class="text-xs {{ $assignment->due_date->diffInDays() < 3 ? 'text-red-400' : 'text-amber-400' }}">
                Due {{ $assignment->due_date->diffForHumans() }}
            </span>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
