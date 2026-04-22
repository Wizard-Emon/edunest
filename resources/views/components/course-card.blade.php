<div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden hover:border-blue-600/50 transition group">
    {{-- Thumbnail --}}
    <div class="h-44 bg-gradient-to-br from-blue-900 to-purple-900 relative overflow-hidden">
        @if($course->thumbnail)
            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-5xl opacity-30">🎓</div>
        @endif
        <span class="absolute top-3 left-3 bg-slate-900/80 text-xs px-2 py-1 rounded capitalize">{{ $course->level }}</span>
        @if($course->is_free)
            <span class="absolute top-3 right-3 bg-green-600 text-xs px-2 py-1 rounded font-semibold">FREE</span>
        @endif
    </div>

    <div class="p-4">
        <h3 class="font-semibold text-base mb-1 group-hover:text-blue-400 transition line-clamp-2">
            <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
        </h3>
        <p class="text-xs text-slate-400 mb-3">by {{ $course->teacher->name }}</p>

        <div class="flex items-center justify-between text-xs text-slate-400">
            <span>⭐ {{ number_format($course->average_rating, 1) }} ({{ $course->reviews_count ?? 0 }})</span>
            <span>👥 {{ $course->students_count ?? 0 }} students</span>
        </div>

        <a href="{{ route('courses.show', $course->slug) }}"
           class="mt-4 block w-full text-center bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 rounded-lg transition">
            View Course
        </a>
    </div>
</div>
