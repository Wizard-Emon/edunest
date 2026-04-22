@extends('layouts.dashboard')
@section('title', $quiz->title)

@section('sidebar-links')
<a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏠 Dashboard</a>
<a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Browse Courses</a>
<a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📝 Assignments</a>
<a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-white transition text-sm font-medium">🎯 Quizzes</a>
<a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Grades</a>
<a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏆 Certificates</a>
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
<div x-data="quizTimer({{ $quiz->duration ?? 0 }})" x-init="start()" class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">{{ $quiz->title }}</h1>
            <p class="text-sm text-slate-400 mt-1">{{ $quiz->questions->count() }} questions · {{ $quiz->total_marks }} marks</p>
        </div>
        @if($quiz->duration)
        <div class="text-right">
            <p class="text-xs text-slate-400 mb-1">Time Remaining</p>
            <p class="text-2xl font-mono font-bold" :class="remaining < 60 ? 'text-red-400' : 'text-blue-400'" x-text="formatTime(remaining)"></p>
        </div>
        @endif
    </div>

    <form method="POST" action="{{ route('student.quizzes.submit', $quiz) }}" id="quiz-form">
        @csrf
        <input type="hidden" name="time_spent" x-bind:value="timeSpent">

        <div class="space-y-6">
            @foreach($quiz->questions as $i => $question)
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
                <p class="font-medium mb-1 text-slate-200">
                    <span class="text-blue-400 font-bold">Q{{ $i + 1 }}.</span>
                    {{ $question->question }}
                    <span class="text-xs text-slate-500 ml-2">({{ $question->marks }} mark{{ $question->marks > 1 ? 's' : '' }})</span>
                </p>

                @if($question->type === 'mcq' || $question->type === 'true_false')
                <div class="mt-3 space-y-2">
                    @foreach($question->options as $option)
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-600 hover:border-blue-500 hover:bg-slate-700/50 cursor-pointer transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-900/30">
                        <input type="radio" name="q_{{ $question->id }}" value="{{ $option->id }}"
                               class="accent-blue-500 w-4 h-4 flex-shrink-0">
                        <span class="text-sm text-slate-300">{{ $option->option_text }}</span>
                    </label>
                    @endforeach
                </div>
                @else
                <textarea name="q_{{ $question->id }}" rows="3"
                          placeholder="Type your answer..."
                          class="mt-3 w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 resize-y"></textarea>
                @endif
            </div>
            @endforeach
        </div>

        <div class="mt-8 flex items-center gap-4">
            <button type="submit"
                    class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition">
                Submit Quiz
            </button>
            <a href="{{ route('student.quizzes') }}" class="text-sm text-slate-400 hover:text-white transition">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function quizTimer(durationMinutes) {
    return {
        remaining: durationMinutes > 0 ? durationMinutes * 60 : null,
        timeSpent: 0,
        interval: null,
        start() {
            this.interval = setInterval(() => {
                this.timeSpent++;
                if (this.remaining !== null) {
                    this.remaining--;
                    if (this.remaining <= 0) {
                        clearInterval(this.interval);
                        document.getElementById('quiz-form').submit();
                    }
                }
            }, 1000);
        },
        formatTime(secs) {
            if (secs === null) return '';
            const m = Math.floor(secs / 60).toString().padStart(2, '0');
            const s = (secs % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        }
    }
}
</script>
@endpush
@endsection
