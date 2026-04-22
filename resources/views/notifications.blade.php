@extends('layouts.dashboard')
@section('title', 'Notifications')

@section('sidebar-links')
@if(auth()->user()->isAdmin())
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Dashboard</a>
@elseif(auth()->user()->isTeacher())
    <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Dashboard</a>
@else
    <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏠 Dashboard</a>
    <a href="{{ route('student.assignments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📝 Assignments</a>
    <a href="{{ route('student.quizzes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🎯 Quizzes</a>
    <a href="{{ route('student.grades') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">📊 Grades</a>
    <a href="{{ route('student.certificates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition text-sm font-medium">🏆 Certificates</a>
@endif
<a href="{{ route('notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-white transition text-sm font-medium">🔔 Notifications</a>
@endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Notifications</h1>
        @if($unreadCount > 0)
        <p class="text-sm text-blue-400 mt-1">{{ $unreadCount }} unread</p>
        @endif
    </div>
    @if($unreadCount > 0)
    <form method="POST" action="{{ route('notifications.mark-all-read') }}">
        @csrf
        <button type="submit"
                class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg transition text-sm font-medium">
            ✓ Mark all as read
        </button>
    </form>
    @endif
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-green-900/40 border border-green-700 rounded-lg text-green-400 text-sm">{{ session('success') }}</div>
@endif

<div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
    @forelse($notifications as $notification)
    @php $isUnread = is_null($notification->read_at); @endphp
    <div class="flex items-start gap-4 p-4 border-b border-slate-700 last:border-0 {{ $isUnread ? 'bg-blue-900/10' : '' }}">
        <div class="flex-shrink-0 mt-1.5">
            <div class="w-2.5 h-2.5 rounded-full {{ $isUnread ? 'bg-blue-500' : 'bg-slate-600' }}"></div>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm {{ $isUnread ? 'text-white font-medium' : 'text-slate-300' }}">
                {{ $notification->data['message'] ?? $notification->data['title'] ?? 'New notification' }}
            </p>
            @if(!empty($notification->data['body']))
            <p class="text-xs text-slate-400 mt-0.5">{{ $notification->data['body'] }}</p>
            @endif
            <p class="text-xs text-slate-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
        </div>
        @if($isUnread)
        <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="flex-shrink-0">
            @csrf
            <button type="submit" class="text-xs text-slate-400 hover:text-white transition">Mark read</button>
        </form>
        @endif
    </div>
    @empty
    <div class="py-16 text-center">
        <div class="text-5xl mb-3">🔔</div>
        <p class="text-slate-400">No notifications yet.</p>
        <p class="text-slate-500 text-xs mt-1">You'll see notifications here when courses or assignments are updated.</p>
    </div>
    @endforelse
</div>

@if($notifications->hasPages())
<div class="mt-4">
    {{ $notifications->links() }}
</div>
@endif
@endsection
