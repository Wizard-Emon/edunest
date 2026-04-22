@extends('layouts.dashboard')
@section('title', 'Create Course')

@section('sidebar-links')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('teacher.courses') }}" class="text-slate-400 hover:text-white transition">← My Courses</a>
        <span class="text-slate-600">/</span>
        <h1 class="text-xl font-bold">Create New Course</h1>
    </div>

    @if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-700 rounded-lg text-red-400 text-sm">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('teacher.courses.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        @include('teacher.courses.partials.form', ['course' => null])

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                Create Course
            </button>
            <a href="{{ route('teacher.courses') }}" class="px-6 py-2.5 text-slate-400 hover:text-white transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
