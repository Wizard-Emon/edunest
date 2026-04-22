@extends('layouts.dashboard')
@section('title', $course->title)

@section('sidebar-links')
@include('teacher.partials.sidebar')
@endsection

@section('content')
{{-- Header --}}
<div class="flex items-start justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('teacher.courses') }}" class="text-slate-400 hover:text-white text-sm transition">← My Courses</a>
        <h1 class="text-2xl font-bold mt-1">{{ $course->title }}</h1>
        <div class="flex items-center gap-3 mt-1 text-sm text-slate-400">
            <span>👥 {{ $course->students_count }} students</span>
            <span>📖 {{ $course->lessons->count() }} lessons</span>
            <span class="px-2 py-0.5 rounded text-xs font-medium
                {{ $course->status === 'published' ? 'bg-green-900/50 text-green-400' : 'bg-amber-900/50 text-amber-400' }}">
                {{ ucfirst($course->status) }}
            </span>
        </div>
    </div>
    <div class="flex gap-2 flex-shrink-0">
        <a href="{{ route('teacher.courses.edit', $course) }}"
           class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm rounded-lg transition">Edit</a>
        <form method="POST" action="{{ route('teacher.courses.publish', $course) }}">
            @csrf
            <button type="submit"
                    class="px-4 py-2 text-sm rounded-lg transition font-medium
                    {{ $course->status === 'published' ? 'bg-amber-700 hover:bg-amber-600 text-white' : 'bg-green-700 hover:bg-green-600 text-white' }}">
                {{ $course->status === 'published' ? 'Unpublish' : 'Publish' }}
            </button>
        </form>
    </div>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>
@endif

{{-- Lessons --}}
<div class="bg-slate-800 border border-slate-700 rounded-xl p-5 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-lg">Lessons ({{ $course->lessons->count() }})</h2>
    </div>

    {{-- Existing lessons --}}
    @forelse($course->lessons as $lesson)
    <div x-data="{ editing: false }" class="border-b border-slate-700 last:border-0 py-3">
        <div class="flex items-center gap-3">
            <span class="text-slate-500 text-xs w-6 text-center">{{ $lesson->order_index }}</span>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-sm">{{ $lesson->title }}</p>
                <div class="flex gap-2 text-xs text-slate-500 mt-0.5">
                    @if($lesson->section_title)<span>{{ $lesson->section_title }}</span>@endif
                    @if($lesson->duration)<span>⏱ {{ $lesson->duration }}min</span>@endif
                    @if($lesson->is_preview)<span class="text-blue-400">Preview</span>@endif
                    <span class="{{ $lesson->is_published ? 'text-green-400' : 'text-slate-500' }}">
                        {{ $lesson->is_published ? 'Published' : 'Draft' }}
                    </span>
                </div>
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <button @click="editing = !editing"
                        class="text-xs text-blue-400 hover:text-blue-300 transition">Edit</button>
                <form method="POST" action="{{ route('teacher.courses.lessons.destroy', [$course, $lesson]) }}"
                      onsubmit="return confirm('Delete this lesson?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition">Delete</button>
                </form>
            </div>
        </div>

        {{-- Inline edit form --}}
        <div x-show="editing" x-transition class="mt-3 pl-9">
            <form method="POST" action="{{ route('teacher.courses.lessons.update', [$course, $lesson]) }}"
                  class="grid grid-cols-2 gap-3">
                @csrf @method('PUT')
                <div class="col-span-2">
                    <input type="text" name="title" value="{{ $lesson->title }}" required placeholder="Lesson title"
                           class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <input type="text" name="section_title" value="{{ $lesson->section_title }}" placeholder="Section (optional)"
                       class="bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                <input type="url" name="video_url" value="{{ $lesson->video_url }}" placeholder="Video URL (optional)"
                       class="bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                <input type="number" name="duration" value="{{ $lesson->duration }}" placeholder="Duration (min)"
                       class="bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                <div class="flex gap-4 items-center">
                    <label class="flex items-center gap-1.5 text-xs text-slate-300">
                        <input type="checkbox" name="is_preview" value="1" {{ $lesson->is_preview ? 'checked' : '' }} class="accent-blue-500"> Free preview
                    </label>
                    <label class="flex items-center gap-1.5 text-xs text-slate-300">
                        <input type="checkbox" name="is_published" value="1" {{ $lesson->is_published ? 'checked' : '' }} class="accent-blue-500"> Published
                    </label>
                </div>
                <div class="col-span-2">
                    <textarea name="content" rows="2" placeholder="Lesson content / notes (optional)"
                              class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500 resize-y">{{ $lesson->content }}</textarea>
                </div>
                <div class="col-span-2 flex gap-2">
                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition">Save</button>
                    <button type="button" @click="editing = false" class="px-4 py-1.5 text-slate-400 hover:text-white text-xs transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    @empty
    <p class="text-slate-400 text-sm py-4 text-center">No lessons yet. Add one below.</p>
    @endforelse
</div>

{{-- Add lesson form --}}
<div x-data="{ open: false }" class="bg-slate-800 border border-slate-700 rounded-xl p-5">
    <button @click="open = !open"
            class="flex items-center gap-2 font-semibold text-blue-400 hover:text-blue-300 transition">
        <span x-text="open ? '▾' : '▸'"></span> Add New Lesson
    </button>

    <div x-show="open" x-transition class="mt-4">
        <form method="POST" action="{{ route('teacher.courses.lessons.store', $course) }}"
              class="grid grid-cols-2 gap-3">
            @csrf
            <div class="col-span-2">
                <input type="text" name="title" required placeholder="Lesson title *"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>
            <input type="text" name="section_title" placeholder="Section title (optional)"
                   class="bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
            <input type="url" name="video_url" placeholder="Video URL (YouTube / Vimeo)"
                   class="bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
            <input type="number" name="duration" placeholder="Duration (minutes)"
                   class="bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
            <div class="flex gap-4 items-center">
                <label class="flex items-center gap-1.5 text-xs text-slate-300">
                    <input type="checkbox" name="is_preview" value="1" class="accent-blue-500"> Free preview
                </label>
                <label class="flex items-center gap-1.5 text-xs text-slate-300">
                    <input type="checkbox" name="is_published" value="1" checked class="accent-blue-500"> Publish now
                </label>
            </div>
            <div class="col-span-2">
                <textarea name="content" rows="3" placeholder="Lesson content / notes (optional)"
                          class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 resize-y"></textarea>
            </div>
            <div class="col-span-2 flex gap-2">
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg font-medium transition">
                    Add Lesson
                </button>
                <button type="button" @click="open = false" class="px-4 py-2 text-slate-400 hover:text-white text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
