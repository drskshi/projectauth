@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Sign in</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Enter your email and password. After we confirm your password, we will email you a one-time code. You are not signed in until that code is verified.</p>

    <form method="post" action="{{ route('login.store') }}" class="mt-6 space-y-5" id="login-form">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500 dark:border-slate-700 dark:bg-slate-950/50 dark:text-white dark:placeholder-slate-500 @error('email') border-red-500 @enderror">
            @error('email')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between gap-2">
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300">Forgot password?</a>
            </div>
            <x-password-input name="password" id="password" :show-label="false" autocomplete="current-password" />
        </div>

        <div class="flex items-center gap-2">
            <input type="hidden" name="remember" value="0">
            <input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                class="size-4 rounded border-slate-400 bg-white text-teal-600 focus:ring-teal-500 dark:border-slate-600 dark:bg-slate-950">
            <label for="remember" class="text-sm text-slate-700 dark:text-slate-300">Remember this device</label>
        </div>

        <button type="submit" id="login-step1-btn"
            class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900">
            Continue to email code
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        No account?
        <a href="{{ route('register') }}" class="font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300">Register</a>
    </p>
@endsection
