@extends('layouts.dashboard')
@section('title', 'Edit Course')

@section('sidebar-links')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('teacher.courses.show', $course) }}" class="text-slate-400 hover:text-white transition">← Back</a>
        <span class="text-slate-600">/</span>
        <h1 class="text-xl font-bold">Edit Course</h1>
    </div>

    @if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-700 rounded-lg text-red-400 text-sm">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('teacher.courses.update', $course) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        @include('teacher.courses.partials.form', compact('course'))

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                Save Changes
            </button>
            <a href="{{ route('teacher.courses.show', $course) }}" class="px-6 py-2.5 text-slate-400 hover:text-white transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
