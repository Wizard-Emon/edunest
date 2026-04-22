@extends('layouts.dashboard')
@section('title', 'My Courses')

@section('sidebar-links')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">My Courses</h1>
        <p class="text-slate-400 text-sm mt-1">{{ $courses->count() }} course{{ $courses->count() !== 1 ? 's' : '' }}</p>
    </div>
    <a href="{{ route('teacher.courses.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium text-sm">
        + New Course
    </a>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>
@endif

@if($courses->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-4">📚</div>
    <p class="text-white font-semibold mb-2">No courses yet</p>
    <p class="text-slate-400 text-sm mb-6">Create your first course to start teaching.</p>
    <a href="{{ route('teacher.courses.create') }}"
       class="inline-block px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
        Create Course →
    </a>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($courses as $course)
    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden flex flex-col">
        <div class="h-36 bg-gradient-to-br from-blue-900 to-purple-900 relative flex-shrink-0">
            @if($course->thumbnail)
            <img src="{{ asset('storage/'.$course->thumbnail) }}" class="w-full h-full object-cover">
            @else
            <div class="w-full h-full flex items-center justify-center text-5xl opacity-20">🎓</div>
            @endif
            <div class="absolute top-2 right-2">
                <span class="px-2 py-0.5 rounded text-xs font-medium
                    {{ $course->status === 'published' ? 'bg-green-900/80 text-green-400' : 'bg-amber-900/80 text-amber-400' }}">
                    {{ ucfirst($course->status) }}
                </span>
            </div>
        </div>
        <div class="p-4 flex-1 flex flex-col">
            <h3 class="font-semibold text-white mb-1 line-clamp-2">{{ $course->title }}</h3>
            <div class="flex gap-3 text-xs text-slate-400 mb-3">
                <span>👥 {{ $course->students_count }} students</span>
                <span>📖 {{ $course->lessons_count }} lessons</span>
                <span>⭐ {{ number_format($course->reviews_avg_rating ?? 0, 1) }}</span>
            </div>
            <div class="flex gap-2 mt-auto">
                <a href="{{ route('teacher.courses.show', $course) }}"
                   class="flex-1 text-center py-1.5 bg-slate-700 hover:bg-slate-600 text-white text-xs rounded-lg transition">
                    Manage
                </a>
                <a href="{{ route('teacher.courses.edit', $course) }}"
                   class="flex-1 text-center py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition">
                    Edit
                </a>
                <form method="POST" action="{{ route('teacher.courses.publish', $course) }}">
                    @csrf
                    <button type="submit"
                            class="py-1.5 px-3 text-xs rounded-lg transition
                            {{ $course->status === 'published' ? 'bg-amber-700 hover:bg-amber-600 text-white' : 'bg-green-700 hover:bg-green-600 text-white' }}">
                        {{ $course->status === 'published' ? 'Unpublish' : 'Publish' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
