@extends('layouts.app')
@section('title', $course->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-slate-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-white">Home</a>
        <span class="mx-2">›</span>
        <a href="{{ route('courses.index') }}" class="hover:text-white">Courses</a>
        <span class="mx-2">›</span>
        <span class="text-white">{{ $course->title }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Left Content --}}
        <div class="flex-1">
            {{-- Video / Thumbnail --}}
            <div class="h-64 bg-gradient-to-br from-blue-900 to-purple-900 rounded-xl overflow-hidden mb-6 relative">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-7xl opacity-20">🎓</div>
                @endif
                <div class="absolute inset-0 flex items-center justify-center">
                    @if($course->intro_video)
                        <a href="{{ $course->intro_video }}" target="_blank"
                           class="w-16 h-16 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur flex items-center justify-center text-white text-2xl transition">
                            ▶
                        </a>
                    @endif
                </div>
            </div>

            <h1 class="text-3xl font-bold mb-2">{{ $course->title }}</h1>
            <p class="text-slate-400 mb-4">
                by <span class="text-blue-400">{{ $course->teacher->name }}</span>
                · {{ $course->category->name }}
                · {{ ucfirst($course->level) }}
            </p>

            <div class="flex items-center gap-4 text-sm text-slate-400 mb-6">
                <span>⭐ {{ number_format($course->average_rating, 1) }} ({{ $course->reviews_count }} reviews)</span>
                <span>👥 {{ $course->students_count }} students</span>
                <span>📚 {{ $course->lessons->count() }} lessons</span>
                <span>⏱️ {{ $course->total_duration }} min</span>
            </div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'overview' }" class="mb-8">
                <div class="flex gap-1 border-b border-slate-700 mb-6">
                    @foreach(['overview' => 'Overview', 'curriculum' => 'Curriculum', 'reviews' => 'Reviews'] as $key => $label)
                    <button @click="tab = '{{ $key }}'"
                            :class="tab === '{{ $key }}' ? 'border-b-2 border-blue-500 text-white' : 'text-slate-400 hover:text-white'"
                            class="px-4 py-2.5 text-sm font-medium transition">{{ $label }}</button>
                    @endforeach
                </div>

                {{-- Overview --}}
                <div x-show="tab === 'overview'">
                    <p class="text-slate-300 mb-6">{{ $course->description }}</p>
                    @if($course->what_you_learn)
                    <h3 class="font-semibold mb-3">What You'll Learn</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-6">
                        @foreach(explode(',', $course->what_you_learn) as $item)
                        <div class="flex items-start gap-2 text-sm text-slate-300">
                            <span class="text-green-400 mt-0.5">✅</span> {{ trim($item) }}
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @if($course->requirements)
                    <h3 class="font-semibold mb-3">Requirements</h3>
                    <p class="text-slate-400 text-sm">{{ $course->requirements }}</p>
                    @endif
                </div>

                {{-- Curriculum --}}
                <div x-show="tab === 'curriculum'">
                    @foreach($sections as $sectionTitle => $sectionLessons)
                    <div x-data="{ open: true }" class="mb-3">
                        <button @click="open = !open"
                                class="w-full flex items-center justify-between p-4 bg-slate-800 rounded-lg hover:bg-slate-700 transition">
                            <span class="font-medium">{{ $sectionTitle ?? 'General' }}</span>
                            <span class="text-slate-400 text-sm flex items-center gap-2">
                                {{ $sectionLessons->count() }} lessons
                                <span x-text="open ? '▲' : '▼'" class="text-xs"></span>
                            </span>
                        </button>
                        <div x-show="open" class="border border-slate-700 rounded-b-lg overflow-hidden">
                            @foreach($sectionLessons as $lesson)
                            <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-700 last:border-0
                                        {{ $isEnrolled || $lesson->is_preview ? '' : 'opacity-60' }}">
                                <span class="text-slate-400">{{ $lesson->is_preview ? '▶' : ($isEnrolled ? '▶' : '🔒') }}</span>
                                <span class="flex-1 text-sm">{{ $lesson->title }}</span>
                                <span class="text-xs text-slate-500">{{ $lesson->duration }}min</span>
                                @if($lesson->is_preview)
                                    <span class="text-xs text-blue-400">Preview</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Reviews --}}
                <div x-show="tab === 'reviews'">
                    <div class="flex items-center gap-4 mb-6 p-4 bg-slate-800 rounded-xl">
                        <div class="text-center">
                            <div class="text-5xl font-bold text-yellow-400">{{ number_format($course->average_rating, 1) }}</div>
                            <div class="text-slate-400 text-xs mt-1">out of 5</div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($reviews as $review)
                        <div class="p-4 bg-slate-800 rounded-xl">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold">
                                    {{ substr($review->student->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium">{{ $review->student->name }}</p>
                                    <p class="text-xs text-yellow-400">{{ str_repeat('⭐', $review->rating) }}</p>
                                </div>
                            </div>
                            @if($review->review)
                                <p class="text-sm text-slate-300">{{ $review->review }}</p>
                            @endif
                        </div>
                        @empty
                        <p class="text-slate-400 text-sm">No reviews yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Sticky Card --}}
        <div class="lg:w-80 flex-shrink-0">
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 sticky top-20">
                <h2 class="font-bold text-lg mb-1">{{ $course->title }}</h2>
                <div class="text-sm text-slate-400 mb-4">
                    ⭐ {{ number_format($course->average_rating, 1) }} · 👥 {{ $course->students_count }} enrolled
                </div>
                <div class="space-y-2 text-sm text-slate-300 mb-6">
                    <div>✅ {{ $course->lessons->count() }} lessons</div>
                    <div>⏱️ {{ $course->total_duration }} minutes total</div>
                    <div>📶 {{ ucfirst($course->level) }}</div>
                    <div>🌐 {{ $course->language }}</div>
                    <div>🏆 Certificate on completion</div>
                </div>

                @if($isEnrolled)
                    <div class="text-center py-3 bg-green-900/30 border border-green-700 rounded-lg text-green-400 text-sm mb-3">
                        ✅ You're enrolled in this course
                    </div>
                    <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium block w-full text-center py-3">Continue Learning →</a>
                @else
                    @auth
                    <form method="POST" action="{{ route('courses.enroll', $course) }}">
                        @csrf
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white w-full py-3 rounded-lg text-base font-semibold mb-3 transition">
                            {{ $course->is_free ? 'Enroll for FREE' : 'Enroll — $' . $course->price }}
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white block w-full py-3 rounded-lg text-base font-semibold mb-3 text-center transition">
                        Login to Enroll
                    </a>
                    @endauth
                @endif
            </div>

            {{-- Teacher Card --}}
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 mt-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-lg font-bold">
                        {{ substr($course->teacher->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold">{{ $course->teacher->name }}</p>
                        <p class="text-xs text-slate-400">Course Instructor</p>
                    </div>
                </div>
                @if($course->teacher->bio)
                    <p class="text-sm text-slate-400">{{ $course->teacher->bio }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
