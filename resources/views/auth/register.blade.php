@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold mb-2">Join EduNest 🎓</h1>
            <p class="text-slate-400">Create your free account</p>
        </div>
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8">
            @if($errors->any())
                <div class="bg-red-900/50 border border-red-700 text-red-300 rounded-lg p-3 mb-6 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full bg-slate-700 border border-slate-600 text-white placeholder-slate-400 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition" placeholder="John Doe" required autofocus>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full bg-slate-700 border border-slate-600 text-white placeholder-slate-400 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition" placeholder="you@example.com" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" name="password" class="w-full bg-slate-700 border border-slate-600 text-white placeholder-slate-400 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition" placeholder="Min 8 characters" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full bg-slate-700 border border-slate-600 text-white placeholder-slate-400 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition" placeholder="••••••••" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">I want to join as</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 bg-slate-700 hover:bg-slate-600 border border-slate-600 rounded-lg p-3 cursor-pointer transition">
                            <input type="radio" name="role" value="student" checked class="text-blue-500">
                            <span class="text-sm">📚 Student</span>
                        </label>
                        <label class="flex items-center gap-3 bg-slate-700 hover:bg-slate-600 border border-slate-600 rounded-lg p-3 cursor-pointer transition">
                            <input type="radio" name="role" value="teacher" class="text-blue-500">
                            <span class="text-sm">🎓 Teacher</span>
                        </label>
                    </div>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium w-full py-3 text-base">Create Account</button>
            </form>
            <p class="text-center text-sm text-slate-400 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300">Sign in →</a>
            </p>
        </div>
    </div>
</div>
@endsection
