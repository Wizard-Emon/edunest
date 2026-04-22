@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
<a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">👥 Users</a>
<a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Courses</a>
<a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Reports</a>
<a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">⚙️ Settings</a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Admin Dashboard</h1>
    <p class="text-slate-400 text-sm">Platform overview</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['👥', 'Total Users', $stats['total_users'], 'blue'],
        ['📚', 'Total Courses', $stats['total_courses'], 'purple'],
        ['📈', 'Enrollments', $stats['total_enrollments'], 'green'],
        ['⏳', 'Pending Approval', $stats['pending_courses'], 'amber'],
    ] as [$icon, $label, $val, $color])
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <div class="text-2xl mb-2">{{ $icon }}</div>
        <div class="text-2xl font-bold text-{{ $color }}-400">{{ number_format($val) }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Charts --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <h2 class="text-base font-semibold mb-4">Monthly Enrollments</h2>
        <canvas id="enrollChart" height="120"></canvas>
    </div>
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <h2 class="text-base font-semibold mb-4">User Roles</h2>
        <canvas id="rolesChart" height="120"></canvas>
    </div>
</div>

{{-- Pending Courses --}}
@if($pendingCourses->count())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6 mb-6">
    <h2 class="text-base font-semibold mb-4">Pending Course Approvals</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-slate-400 text-xs border-b border-slate-700">
                    <th class="text-left pb-3">Course</th>
                    <th class="text-left pb-3">Teacher</th>
                    <th class="text-left pb-3">Submitted</th>
                    <th class="text-left pb-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @foreach($pendingCourses as $course)
                <tr>
                    <td class="py-3 font-medium">{{ $course->title }}</td>
                    <td class="py-3 text-slate-400">{{ $course->teacher->name }}</td>
                    <td class="py-3 text-slate-400 text-xs">{{ $course->created_at->diffForHumans() }}</td>
                    <td class="py-3 flex gap-2">
                        <button onclick="approveCourse({{ $course->id }})"
                                class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1.5 rounded transition">✅ Approve</button>
                        <button onclick="rejectCourse({{ $course->id }})"
                                class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded transition">❌ Reject</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Recent Users --}}
<div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
    <h2 class="text-base font-semibold mb-4">Recent Registrations</h2>
    <div class="space-y-3">
        @foreach($recentUsers as $user)
        <div class="flex items-center gap-3 p-3 bg-slate-700 rounded-lg">
            <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">{{ $user->name }}</p>
                <p class="text-xs text-slate-400">{{ $user->email }}</p>
            </div>
            <div class="text-right flex-shrink-0">
                <span class="text-xs capitalize px-2 py-1 rounded-full
                    {{ $user->role === 'admin' ? 'bg-red-900/50 text-red-400' : ($user->role === 'teacher' ? 'bg-purple-900/50 text-purple-400' : 'bg-blue-900/50 text-blue-400') }}">
                    {{ $user->role }}
                </span>
                <p class="text-xs text-slate-500 mt-1">{{ $user->created_at->diffForHumans() }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
    // Enrollment chart
    new Chart(document.getElementById('enrollChart'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Enrollments',
                data: @json($chartData),
                backgroundColor: 'rgba(59,130,246,0.7)',
                borderRadius: 4,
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

    // Roles doughnut
    new Chart(document.getElementById('rolesChart'), {
        type: 'doughnut',
        data: {
            labels: ['Students', 'Teachers', 'Admins'],
            datasets: [{
                data: [{{ $stats['total_students'] }}, {{ $stats['total_teachers'] }}, {{ $stats['total_users'] - $stats['total_students'] - $stats['total_teachers'] }}],
                backgroundColor: ['#3B82F6', '#8B5CF6', '#EF4444'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#94A3B8', padding: 16 } } }
        }
    });

    function approveCourse(id) {
        if (!confirm('Approve this course?')) return;
        axios.post(`/api/v1/admin/courses/${id}/approve`)
            .then(() => location.reload())
            .catch(e => alert(e.response?.data?.message || 'Error'));
    }

    function rejectCourse(id) {
        const reason = prompt('Rejection reason:');
        if (!reason) return;
        axios.post(`/api/v1/admin/courses/${id}/reject`, { reason })
            .then(() => location.reload())
            .catch(e => alert(e.response?.data?.message || 'Error'));
    }
</script>
@endpush
@endsection
