@extends('layouts.app')
@section('title', 'Learn Without Limits')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-purple-950 py-24">
    <div class="max-w-7xl mx-auto px-4 flex flex-col lg:flex-row items-center gap-12">
        <div class="flex-1">
            <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                Learn Without<br>
                <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Limits</span>
            </h1>
            <p class="text-xl text-slate-300 mb-8 max-w-lg">
                Modern LMS for Universities. Manage courses, assignments, quizzes, and real-time communication — all from one clean dashboard.
            </p>
            <div class="flex gap-4 flex-wrap">
                <a href="{{ route('courses.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-all">
                    Start Learning →
                </a>
                @guest
                <a href="{{ route('register') }}" class="border border-slate-600 hover:border-blue-500 text-slate-300 hover:text-white px-8 py-3 rounded-xl font-semibold transition-all">
                    Join Free
                </a>
                @else
                <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="border border-slate-600 hover:border-blue-500 text-slate-300 hover:text-white px-8 py-3 rounded-xl font-semibold transition-all">
                    Go to Dashboard →
                </a>
                @endguest
            </div>
        </div>
        <div class="flex-1 hidden lg:flex justify-center">
            <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 w-80 shadow-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-lg">🎓</div>
                    <div>
                        <p class="font-semibold text-sm">EduNest Dashboard</p>
                        <p class="text-xs text-green-400">● 124 users online</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach(['Laravel Masterclass', 'PHP Basics', 'UI/UX Design'] as $course)
                    <div class="bg-slate-700 rounded-lg p-3">
                        <p class="text-sm font-medium">{{ $course }}</p>
                        <div class="mt-2 h-1.5 bg-slate-600 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-purple-500 rounded-full" style="width:{{ rand(40,90) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="max-w-7xl mx-auto px-4 mt-16 grid grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach([['500+', 'Students'], ['120+', 'Courses'], ['98%', 'Success Rate'], ['50+', 'Teachers']] as [$num, $label])
        <div class="text-center bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
            <div class="text-3xl font-bold text-blue-400 mb-1">{{ $num }}</div>
            <div class="text-slate-400 text-sm">{{ $label }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- Featured Courses --}}
<section class="py-16 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-2">Featured Courses</h2>
        <p class="text-slate-400 mb-10">Handpicked courses to kickstart your journey</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredCourses as $course)
            @include('components.course-card', ['course' => $course])
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('courses.index') }}" class="inline-block bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white px-8 py-3 rounded-xl transition">
                View All Courses →
            </a>
        </div>
    </div>
</section>

{{-- Categories --}}
<section class="py-16 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-10 text-center">Browse by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $cat)
            <a href="{{ route('courses.index', ['category' => $cat->id]) }}"
               class="bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-xl p-6 text-center transition group">
                <div class="text-3xl mb-3">{{ $cat->icon }}</div>
                <div class="font-semibold group-hover:text-blue-400 transition">{{ $cat->name }}</div>
                <div class="text-xs text-slate-400 mt-1">{{ $cat->courses_count }} courses</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- How it works --}}
<section class="py-16 bg-slate-950">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-12">How EduNest Works</h2>
        <div class="flex flex-col md:flex-row items-center justify-center gap-6">
            @foreach([['1', 'Register', 'Create your free account in seconds'], ['2', 'Enroll', 'Browse and enroll in any course'], ['3', 'Learn', 'Watch lessons and complete assignments'], ['4', 'Graduate 🎓', 'Earn certificates and track progress']] as [$num, $title, $desc])
            <div class="flex-1 text-center">
                <div class="w-14 h-14 rounded-full bg-blue-600 text-white text-xl font-bold flex items-center justify-center mx-auto mb-4">{{ $num }}</div>
                <h3 class="font-semibold mb-1">{{ $title }}</h3>
                <p class="text-sm text-slate-400">{{ $desc }}</p>
            </div>
            @if(!$loop->last)
            <div class="hidden md:block text-slate-600 text-2xl">→</div>
            @endif
            @endforeach
        </div>
    </div>
</section>
@endsection
