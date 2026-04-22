@extends('layouts.dashboard')
@section('title', 'Teacher Dashboard')

@section('sidebar-links')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Teacher Dashboard</h1>
        <p class="text-slate-400 text-sm">Welcome back, {{ $user->name }}</p>
    </div>
    <a href="{{ route('teacher.courses.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium">+ New Course</a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['📚', 'My Courses', $courses->count()],
        ['👥', 'Total Students', $totalStudents],
        ['⏳', 'Pending Grades', $pendingSubmissions->count()],
        ['⭐', 'Avg Rating', number_format($courses->avg('reviews_avg_rating') ?? 0, 1)],
    ] as [$icon, $label, $val])
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <div class="text-2xl mb-2">{{ $icon }}</div>
        <div class="text-2xl font-bold text-blue-400">{{ $val }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Enrollment Chart --}}
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4">Enrollments This Year</h2>
    <canvas id="enrollmentChart" height="80"></canvas>
</div>

{{-- My Courses --}}
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4">My Courses</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-slate-400 text-xs border-b border-slate-700">
                    <th class="text-left pb-3">Course</th>
                    <th class="text-left pb-3">Students</th>
                    <th class="text-left pb-3">Rating</th>
                    <th class="text-left pb-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse($courses as $course)
                <tr>
                    <td class="py-3">
                        <a href="{{ route('courses.show', $course->slug) }}" class="hover:text-blue-400 transition font-medium">
                            {{ $course->title }}
                        </a>
                    </td>
                    <td class="py-3 text-slate-400">{{ $course->students_count }}</td>
                    <td class="py-3 text-slate-400">⭐ {{ number_format($course->reviews_avg_rating ?? 0, 1) }}</td>
                    <td class="py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $course->status === 'published' ? 'bg-green-900/50 text-green-400' : 'bg-amber-900/50 text-amber-400' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-6 text-center text-slate-400">No courses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pending Submissions --}}
@if($pendingSubmissions->count())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
    <h2 class="text-lg font-semibold mb-4">Pending Submissions to Grade</h2>
    <div class="space-y-3">
        @foreach($pendingSubmissions as $sub)
        <div class="flex items-center justify-between p-3 bg-slate-700 rounded-lg">
            <div>
                <p class="text-sm font-medium">{{ $sub->student->name }}</p>
                <p class="text-xs text-slate-400">{{ $sub->assignment->title }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-400">{{ $sub->submitted_at->diffForHumans() }}</span>
                <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium text-xs py-1 px-3">Grade</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script>
    const ctx = document.getElementById('enrollmentChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Enrollments',
                data: @json(collect(range(1,12))->map(fn($m) => $monthlyEnrollments[$m] ?? 0)->values()),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                fill: true,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94A3B8' } },
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94A3B8' } },
            }
        }
    });
</script>
@endpush
@endsection
