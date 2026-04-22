@extends('layouts.dashboard')
@section('title', 'My Students')
@section('sidebar-links')@include('teacher.partials.sidebar')@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">My Students</h1>
    <p class="text-slate-400 text-sm mt-1">{{ $students->count() }} student{{ $students->count() !== 1 ? 's' : '' }} enrolled in your courses</p>
</div>

@if($students->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-5xl mb-3">👥</div>
    <p class="text-slate-400">No students enrolled yet.</p>
</div>
@else
<div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-slate-400 text-xs border-b border-slate-700 bg-slate-900/50">
                <th class="text-left px-4 py-3">Student</th>
                <th class="text-left px-4 py-3">Enrolled Courses</th>
                <th class="text-left px-4 py-3">Avg Progress</th>
                <th class="text-left px-4 py-3">Completed</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700">
            @foreach($students as $student)
            <tr class="hover:bg-slate-700/30 transition">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ substr($student->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-white">{{ $student->name }}</p>
                            <p class="text-xs text-slate-400">{{ $student->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-1">
                        @foreach($student->enrolled_courses as $course)
                        <span class="px-2 py-0.5 bg-slate-700 text-slate-300 text-xs rounded">{{ Str::limit($course->title, 25) }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-20 h-1.5 bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full" style="width: {{ $student->total_progress }}%"></div>
                        </div>
                        <span class="text-xs text-slate-400">{{ $student->total_progress }}%</span>
                    </div>
                </td>
                <td class="px-4 py-3">
                    @if($student->completed_count > 0)
                    <span class="px-2 py-0.5 bg-green-900/40 text-green-400 border border-green-700 text-xs rounded-full">{{ $student->completed_count }} course{{ $student->completed_count > 1 ? 's' : '' }}</span>
                    @else
                    <span class="text-slate-500 text-xs">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
