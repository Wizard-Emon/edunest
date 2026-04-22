@extends('layouts.app')
@section('title', 'Courses')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    {{-- Search bar --}}
    <form method="GET" class="mb-8">
        <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl pl-12 pr-4 py-3.5 focus:outline-none focus:border-blue-500 transition"
                   placeholder="Search courses, topics, teachers...">
        </div>
    </form>

    <div class="flex gap-8">
        {{-- Filters --}}
        <aside class="hidden lg:block w-56 flex-shrink-0">
            <form method="GET" id="filterForm">
                @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
                <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 space-y-6">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-300 mb-3">Category</h3>
                        <div class="space-y-2">
                            @foreach($categories as $cat)
                            <label class="flex items-center gap-2 text-sm text-slate-400 cursor-pointer hover:text-white transition">
                                <input type="radio" name="category" value="{{ $cat->id }}"
                                       {{ request('category') == $cat->id ? 'checked' : '' }}
                                       onchange="document.getElementById('filterForm').submit()"
                                       class="text-blue-500">
                                {{ $cat->name }} <span class="text-xs">({{ $cat->courses_count }})</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-300 mb-3">Level</h3>
                        <div class="space-y-2">
                            @foreach(['beginner', 'intermediate', 'advanced'] as $lvl)
                            <label class="flex items-center gap-2 text-sm text-slate-400 cursor-pointer hover:text-white transition">
                                <input type="radio" name="level" value="{{ $lvl }}"
                                       {{ request('level') === $lvl ? 'checked' : '' }}
                                       onchange="document.getElementById('filterForm').submit()"
                                       class="text-blue-500">
                                {{ ucfirst($lvl) }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-300 mb-3">Price</h3>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 text-sm text-slate-400 cursor-pointer hover:text-white transition">
                                <input type="radio" name="is_free" value="1"
                                       {{ request('is_free') === '1' ? 'checked' : '' }}
                                       onchange="document.getElementById('filterForm').submit()"
                                       class="text-blue-500"> Free
                            </label>
                        </div>
                    </div>
                    <a href="{{ route('courses.index') }}" class="block text-xs text-blue-400 hover:underline">Reset Filters</a>
                </div>
            </form>
        </aside>

        {{-- Results --}}
        <div class="flex-1">
            <div class="flex items-center justify-between mb-5">
                <p class="text-slate-400 text-sm">{{ $courses->total() }} courses found</p>
                <form method="GET">
                    @foreach(request()->except('sort') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <select name="sort" onchange="this.form.submit()"
                            class="bg-slate-800 border border-slate-700 text-sm text-white rounded-lg px-3 py-1.5 focus:outline-none focus:border-blue-500">
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                        <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                    </select>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @forelse($courses as $course)
                    @include('components.course-card', ['course' => $course])
                @empty
                    <div class="col-span-3 text-center py-16 text-slate-400">
                        <div class="text-4xl mb-3">🔍</div>
                        <p>No courses found. Try adjusting your filters.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
