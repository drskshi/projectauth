@extends('layouts.auth')

@section('title', 'Verify email')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Verify your email</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">We sent a 6-digit code to <span class="font-medium text-slate-800 dark:text-slate-200">{{ $email }}</span>. It expires in 5 minutes.</p>

    <form method="post" action="{{ route('register.verify.store') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="otp" class="block text-sm font-medium text-slate-700 dark:text-slate-300">One-time code</label>
            <input type="text" name="otp" id="otp" inputmode="numeric" pattern="\d{6}" maxlength="6" required autocomplete="one-time-code"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-center text-2xl tracking-[0.4em] text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500 dark:border-slate-700 dark:bg-slate-950/50 dark:text-white dark:placeholder-slate-600 @error('otp') border-red-500 @enderror"
                placeholder="000000">
            @error('otp')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit"
            class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900">
            Activate account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        Wrong email?
        <a href="{{ route('register') }}" class="font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300">Start over</a>
    </p>
@endsection
