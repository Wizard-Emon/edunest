@extends('layouts.dashboard')
@section('title', 'My Certificates')

@section('sidebar-links')
<a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏠 Dashboard</a>
<a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📚 Browse Courses</a>
<a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📝 Assignments</a>
<a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🎯 Quizzes</a>
<a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Grades</a>
<a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-white transition text-sm font-medium">🏆 Certificates</a>
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">My Certificates</h1>
    <p class="text-slate-400 text-sm mt-1">Certificates earned by completing courses</p>
</div>

@if($certificates->isEmpty())
<div class="bg-slate-800 border border-slate-700 rounded-xl p-12 text-center">
    <div class="text-6xl mb-4">🏆</div>
    <p class="text-white font-semibold mb-2">No certificates yet</p>
    <p class="text-slate-400 text-sm mb-6">Complete a course to earn your certificate.</p>
    <a href="{{ route('courses.index') }}"
       class="inline-block px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
        Browse Courses →
    </a>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($certificates as $cert)
    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
        {{-- Certificate preview banner --}}
        <div class="h-36 bg-gradient-to-br from-blue-950 via-slate-800 to-yellow-950 flex flex-col items-center justify-center relative">
            <div class="absolute inset-3 border border-yellow-700/40 rounded-lg pointer-events-none"></div>
            <div class="text-3xl mb-1">🏆</div>
            <p class="text-yellow-400 font-serif italic text-sm">Certificate of Completion</p>
            <p class="text-white font-semibold text-base mt-1">{{ $cert->course->title }}</p>
        </div>

        {{-- Details --}}
        <div class="p-5">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <p class="font-semibold text-white">{{ $cert->course->title }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Issued {{ $cert->issued_at->format('F d, Y') }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 font-mono">No. {{ $cert->certificate_no }}</p>
                </div>
                <span class="px-2 py-1 bg-green-900/40 border border-green-700 text-green-400 text-xs rounded-full flex-shrink-0">
                    ✅ Verified
                </span>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('student.certificates.view', $cert) }}"
                   target="_blank"
                   class="flex-1 text-center py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm rounded-lg transition">
                    👁 View
                </a>
                <a href="{{ route('student.certificates.download', $cert) }}"
                   class="flex-1 text-center py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition">
                    ⬇ Download PDF
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
