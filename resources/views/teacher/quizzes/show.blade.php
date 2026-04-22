@extends('layouts.dashboard')
@section('title', $quiz->title)
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="flex items-start justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('teacher.quizzes') }}" class="text-slate-400 hover:text-white text-sm transition">← Quizzes</a>
        <h1 class="text-2xl font-bold mt-1">{{ $quiz->title }}</h1>
        <p class="text-sm text-slate-400 mt-0.5">{{ $quiz->course->title }} · {{ $quiz->questions->count() }} questions · {{ $attemptCount }} attempts</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('teacher.quizzes.attempts', $quiz) }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm rounded-lg transition">View Attempts</a>
        <form method="POST" action="{{ route('teacher.quizzes.toggle', $quiz) }}">
            @csrf
            <button type="submit" class="px-4 py-2 text-sm rounded-lg transition font-medium {{ $quiz->is_active ? 'bg-amber-700 hover:bg-amber-600' : 'bg-green-700 hover:bg-green-600' }} text-white">
                {{ $quiz->is_active ? 'Deactivate' : 'Activate' }}
            </button>
        </form>
    </div>
</div>

@if(session('success'))<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>@endif

{{-- Questions list --}}
<div class="bg-slate-800 border border-slate-700 rounded-xl p-5 mb-6">
    <h2 class="font-semibold mb-4">Questions ({{ $quiz->questions->count() }})</h2>
    @forelse($quiz->questions as $i => $q)
    <div class="border-b border-slate-700 last:border-0 py-3 flex items-start justify-between gap-3">
        <div class="flex-1">
            <p class="text-sm font-medium"><span class="text-blue-400">Q{{ $i+1 }}.</span> {{ $q->question }}
                <span class="text-xs text-slate-500 ml-1">({{ $q->marks }} mark{{ $q->marks>1?'s':'' }} · {{ $q->type }})</span>
            </p>
            @if($q->options->isNotEmpty())
            <div class="mt-1 ml-4 space-y-0.5">
                @foreach($q->options as $opt)
                <p class="text-xs {{ $opt->is_correct ? 'text-green-400' : 'text-slate-400' }}">
                    {{ $opt->is_correct ? '✅' : '○' }} {{ $opt->option_text }}
                </p>
                @endforeach
            </div>
            @endif
        </div>
        <form method="POST" action="{{ route('teacher.quizzes.questions.destroy', [$quiz, $q]) }}" onsubmit="return confirm('Delete?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition flex-shrink-0">Delete</button>
        </form>
    </div>
    @empty
    <p class="text-slate-400 text-sm py-4 text-center">No questions yet. Add one below.</p>
    @endforelse
</div>

{{-- Add question --}}
<div x-data="{ open: false, type: 'mcq', options: ['','','',''] }" class="bg-slate-800 border border-slate-700 rounded-xl p-5">
    <button @click="open = !open" class="flex items-center gap-2 font-semibold text-blue-400 hover:text-blue-300 transition">
        <span x-text="open ? '▾' : '▸'"></span> Add Question
    </button>

    <div x-show="open" x-transition class="mt-4">
        <form method="POST" action="{{ route('teacher.quizzes.questions.store', $quiz) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Question *</label>
                <textarea name="question" rows="2" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 resize-y"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Type *</label>
                    <select name="type" x-model="type" class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                        <option value="mcq">Multiple Choice</option>
                        <option value="true_false">True / False</option>
                        <option value="short_answer">Short Answer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Marks *</label>
                    <input type="number" name="marks" value="1" min="1" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- MCQ options --}}
            <div x-show="type === 'mcq'" class="space-y-2">
                <label class="block text-sm font-medium text-slate-300">Options (mark correct one)</label>
                <template x-for="(opt, i) in options" :key="i">
                    <div class="flex items-center gap-2">
                        <input type="radio" :name="'correct'" :value="i" class="accent-blue-500 flex-shrink-0">
                        <input type="text" :name="'options[' + i + ']'" x-model="options[i]" :placeholder="'Option ' + (i+1)"
                               class="flex-1 bg-slate-900 border border-slate-600 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>
                </template>
                <button type="button" @click="options.push('')" class="text-xs text-blue-400 hover:text-blue-300">+ Add option</button>
            </div>

            {{-- True/False --}}
            <div x-show="type === 'true_false'" class="space-y-2">
                <label class="block text-sm font-medium text-slate-300">Correct Answer</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm text-slate-300">
                        <input type="radio" name="correct" value="0" class="accent-blue-500">
                        <input type="hidden" name="options[0]" value="True">
                        True
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-300">
                        <input type="radio" name="correct" value="1" class="accent-blue-500">
                        <input type="hidden" name="options[1]" value="False">
                        False
                    </label>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg font-medium transition">Add Question</button>
                <button type="button" @click="open = false" class="px-4 py-2 text-slate-400 hover:text-white text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
