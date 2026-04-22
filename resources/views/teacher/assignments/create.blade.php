@extends('layouts.dashboard')
@section('title', 'Create Assignment')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('teacher.assignments') }}" class="text-slate-400 hover:text-white transition">← Assignments</a>
        <span class="text-slate-600">/</span>
        <h1 class="text-xl font-bold">Create Assignment</h1>
    </div>

    @if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-700 rounded-lg text-red-400 text-sm">
        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('teacher.assignments.store') }}" class="space-y-4">
        @csrf
        <div class="bg-slate-800 border border-slate-700 rounded-xl p-5 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Course *</label>
                <select name="course_id" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                    <option value="">Select course</option>
                    @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 resize-y">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Due Date</label>
                    <input type="datetime-local" name="due_date" value="{{ old('due_date') }}" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Total Marks *</label>
                    <input type="number" name="total_marks" value="{{ old('total_marks', 100) }}" min="1" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" name="allow_late" value="1" {{ old('allow_late') ? 'checked' : '' }} class="accent-blue-500"> Allow late submissions
            </label>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Create Assignment</button>
            <a href="{{ route('teacher.assignments') }}" class="px-6 py-2.5 text-slate-400 hover:text-white transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
