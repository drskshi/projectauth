@extends('layouts.auth')

@section('title', 'New password')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Set a new password</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Choose a strong password for <span class="font-medium text-slate-800 dark:text-slate-200">{{ $email }}</span>.</p>

    <form method="post" action="{{ route('password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <x-password-input name="password" id="password" label="New password" autocomplete="new-password" />

        <x-password-input name="password_confirmation" id="password_confirmation" label="Confirm password" autocomplete="new-password" />

        <button type="submit"
            class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900">
            Update password
        </button>
    </form>
@endsection
