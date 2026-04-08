@php
    $user = auth()->user();
@endphp

@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    {{-- Welcome --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-white via-teal-50/40 to-white p-6 shadow-sm ring-1 ring-slate-200/60 dark:border-slate-800 dark:from-slate-900 dark:via-teal-950/30 dark:to-slate-900 dark:ring-slate-800 sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-teal-600 text-2xl font-bold text-white shadow-lg shadow-teal-600/25 dark:shadow-teal-900/40">
                    {{ strtoupper(mb_substr($user->username, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                        Welcome back, {{ $user->username }}
                    </h1>
                    <p class="mt-1 text-slate-600 dark:text-slate-400">{{ $user->email }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @if ($user->email_verified_at)
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/></svg>
                                Email verified
                            </span>
                        @endif
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            OTP-protected login
                        </span>
                    </div>
                </div>
            </div>
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-teal-500 dark:hover:bg-teal-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                View site
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white/80 p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/60">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-100 text-teal-700 dark:bg-teal-500/15 dark:text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </span>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Username</p>
                    <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ $user->username }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white/80 p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/60">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                </span>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Account status</p>
                    <p class="text-lg font-semibold text-slate-900 dark:text-white">Active</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white/80 p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/60">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5"/></svg>
                </span>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Member since</p>
                    <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ $user->created_at->format('M j, Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Profile --}}
        <div class="rounded-xl border border-slate-200 bg-white/80 p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900/60">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-slate-900 dark:text-white">
                <svg class="h-5 w-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                Profile summary
            </h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-3 dark:border-slate-800">
                    <dt class="text-slate-500 dark:text-slate-400">Display name</dt>
                    <dd class="font-medium text-slate-900 dark:text-white">{{ $user->username }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-3 dark:border-slate-800">
                    <dt class="text-slate-500 dark:text-slate-400">Email</dt>
                    <dd class="break-all text-right font-medium text-slate-900 dark:text-white">{{ $user->email }}</dd>
                </div>
                @if ($user->date_of_birth)
                    <div class="flex justify-between gap-4 border-b border-slate-100 pb-3 dark:border-slate-800">
                        <dt class="text-slate-500 dark:text-slate-400">Date of birth</dt>
                        <dd class="font-medium text-slate-900 dark:text-white">{{ $user->date_of_birth->format('M j, Y') }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500 dark:text-slate-400">User ID</dt>
                    <dd class="font-mono text-xs text-slate-600 dark:text-slate-300">#{{ $user->id }}</dd>
                </div>
            </dl>
        </div>

        {{-- Security --}}
        <div class="rounded-xl border border-slate-200 bg-white/80 p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900/60">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-slate-900 dark:text-white">
                <svg class="h-5 w-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                Security on this account
            </h2>
            <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-400">
                <li class="flex gap-2">
                    <span class="mt-0.5 text-teal-600 dark:text-teal-400">✓</span>
                    <span>Password is stored with bcrypt. To reset it by email, sign out and use <strong class="text-slate-800 dark:text-slate-200">Forgot password?</strong> on the sign-in page.</span>
                </li>
                <li class="flex gap-2">
                    <span class="mt-0.5 text-teal-600 dark:text-teal-400">✓</span>
                    <span>Each sign-in requires a one-time code sent to your email after your password is accepted.</span>
                </li>
                <li class="flex gap-2">
                    <span class="mt-0.5 text-teal-600 dark:text-teal-400">✓</span>
                    <span>Sensitive actions are rate-limited to reduce brute-force attempts.</span>
                </li>
            </ul>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="mt-8 rounded-xl border border-dashed border-slate-300 bg-slate-50/80 p-6 dark:border-slate-700 dark:bg-slate-900/40">
        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Quick actions</h3>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-teal-400 hover:bg-teal-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-teal-600 dark:hover:bg-slate-800/80">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                Back to home
            </a>
        </div>
    </div>
@endsection
