<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-favicon-links />
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <x-theme-script />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-40 top-0 h-[28rem] w-[28rem] rounded-full bg-teal-400/15 blur-3xl dark:bg-teal-600/10"></div>
        <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-emerald-300/10 blur-3xl dark:bg-emerald-900/20"></div>
    </div>

    <div class="pointer-events-none fixed right-4 top-4 z-50">
        <x-theme-toggle />
    </div>

    <header class="relative border-b border-slate-200/90 bg-white/80 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/80">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700 ring-1 ring-teal-200/80 transition hover:bg-teal-200/80 dark:bg-teal-600/20 dark:text-teal-400 dark:ring-teal-500/30 dark:hover:bg-teal-600/30" aria-label="Home">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                </a>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-teal-700 dark:text-teal-400">{{ config('app.name') }}</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Dashboard</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="hidden text-sm text-slate-600 sm:inline dark:text-slate-400">
                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ auth()->user()->username }}</span>
                </span>
                <form method="post" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="relative mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200" role="status">
                {{ session('status') }}
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="relative mt-auto border-t border-slate-200 py-6 text-center text-xs text-slate-500 dark:border-slate-800 dark:text-slate-500">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </footer>
    @stack('scripts')
</body>
</html>
