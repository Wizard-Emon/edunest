@extends('layouts.dashboard')
@section('title', 'Create Quiz')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('teacher.quizzes') }}" class="text-slate-400 hover:text-white transition">← Quizzes</a>
        <span class="text-slate-600">/</span>
        <h1 class="text-xl font-bold">Create Quiz</h1>
    </div>

    @if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-700 rounded-lg text-red-400 text-sm">
        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('teacher.quizzes.store') }}" class="space-y-4">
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
                <label class="block text-sm font-medium text-slate-300 mb-1">Quiz Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 resize-y">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Duration (minutes)</label>
                    <input type="number" name="duration" value="{{ old('duration') }}" min="1" placeholder="No limit" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Total Marks *</label>
                    <input type="number" name="total_marks" value="{{ old('total_marks', 10) }}" min="1" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Pass Marks</label>
                    <input type="number" name="pass_marks" value="{{ old('pass_marks') }}" min="0" placeholder="Optional" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Attempts Allowed</label>
                    <input type="number" name="attempts_allowed" value="{{ old('attempts_allowed') }}" min="1" placeholder="Unlimited" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" name="is_active" value="1" checked class="accent-blue-500"> Active (visible to students)
            </label>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Create Quiz</button>
            <a href="{{ route('teacher.quizzes') }}" class="px-6 py-2.5 text-slate-400 hover:text-white transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
