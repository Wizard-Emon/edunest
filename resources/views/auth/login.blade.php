@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold mb-2">Welcome Back 👋</h1>
            <p class="text-slate-400">Sign in to your EduNest account</p>
        </div>
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8">
            @if($errors->any())
                <div class="bg-red-900/50 border border-red-700 text-red-300 rounded-lg p-3 mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full bg-slate-700 border border-slate-600 text-white placeholder-slate-400 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition" placeholder="you@example.com" required autofocus>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" name="password" class="w-full bg-slate-700 border border-slate-600 text-white placeholder-slate-400 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition" placeholder="••••••••" required>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-600">
                        Remember me
                    </label>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium w-full py-3 text-base">Sign In</button>
            </form>
            <p class="text-center text-sm text-slate-400 mt-6">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300">Create one free →</a>
            </p>
        </div>
        <p class="text-center text-xs text-slate-600 mt-6">
            Demo: admin@edunest.test / teacher@edunest.test / student@edunest.test — all use <strong>password</strong>
        </p>
    </div>
</div>
@endsection
