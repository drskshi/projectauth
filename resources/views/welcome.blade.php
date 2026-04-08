<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-favicon-links />
    <title>{{ config('app.name', 'Secure System') }}</title>
    <x-theme-script />
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-32 top-0 h-96 w-96 rounded-full bg-teal-400/20 blur-3xl dark:bg-teal-600/15"></div>
        <div class="absolute -right-24 top-1/3 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl dark:bg-emerald-600/10"></div>
        <div class="absolute bottom-0 left-1/3 h-64 w-64 rounded-full bg-cyan-300/15 blur-3xl dark:bg-cyan-500/10"></div>
    </div>

    <header class="relative border-b border-slate-200/90 bg-white/75 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/70">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5 text-lg font-semibold tracking-tight text-slate-900 dark:text-white">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-100 text-teal-700 ring-1 ring-teal-200 transition group-hover:bg-teal-200/80 dark:bg-teal-600/20 dark:text-teal-400 dark:ring-teal-500/30 dark:group-hover:bg-teal-600/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                    </svg>
                </span>
                {{ config('app.name', 'Secure System') }}
            </a>
            <div class="flex items-center gap-2 sm:gap-3">
                <x-theme-toggle />
                <nav class="flex items-center gap-2 sm:gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white shadow-lg shadow-teal-900/25 transition hover:bg-teal-500 dark:shadow-teal-900/40">
                            Dashboard
                        </a>
                        <form method="post" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-600 dark:text-slate-300 dark:hover:border-slate-500 dark:hover:bg-slate-800/80 dark:hover:text-white">
                                Sign out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 transition hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                            Sign in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white shadow-lg shadow-teal-900/25 transition hover:bg-teal-500 dark:shadow-teal-900/40">
                                Create account
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main class="relative mx-auto max-w-5xl px-4 pb-20 pt-16 sm:px-6 sm:pt-24">
        <div class="mx-auto max-w-2xl text-center">
            <p class="mb-4 inline-flex rounded-full border border-teal-300 bg-teal-50 px-3 py-1 text-xs font-medium text-teal-800 dark:border-teal-500/35 dark:bg-teal-500/10 dark:text-teal-300">
                {{ config('app.name') }} · Email OTP · reCAPTCHA
            </p>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl sm:leading-tight dark:text-white">
                Authentication you can trust.
            </h1>
            <p class="mt-6 text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                Strong passwords, email verification, and a second code at login—clear steps, fewer surprises.
            </p>
            <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4">
                @guest
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-teal-600 px-8 py-3.5 text-base font-semibold text-white shadow-xl shadow-teal-900/20 transition hover:bg-teal-500 sm:w-auto dark:shadow-teal-950/40">
                            Get started
                        </a>
                    @endif
                    <a href="{{ route('login') }}"
                        class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white/80 px-8 py-3.5 text-base font-semibold text-slate-800 backdrop-blur transition hover:border-teal-400 hover:bg-teal-50/80 sm:w-auto dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 dark:hover:border-teal-700/50 dark:hover:bg-slate-800/80">
                        I already have an account
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-teal-600 px-8 py-3.5 text-base font-semibold text-white shadow-xl shadow-teal-900/20 transition hover:bg-teal-500 sm:w-auto dark:shadow-teal-950/40">
                        Go to dashboard
                    </a>
                @endguest
            </div>
        </div>

        <div class="mx-auto mt-20 grid max-w-3xl gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white/70 p-6 backdrop-blur-sm ring-1 ring-slate-200/80 dark:border-slate-800 dark:bg-slate-900/40 dark:ring-slate-800/80">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-slate-900 dark:text-white">Hashed passwords</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Bcrypt hashing and validated strength on every new password.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white/70 p-6 backdrop-blur-sm ring-1 ring-teal-200/80 dark:border-slate-800 dark:bg-slate-900/40 dark:ring-teal-900/30">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-teal-100 text-teal-700 dark:bg-teal-500/15 dark:text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-slate-900 dark:text-white">Email OTP</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Short-lived codes for signup and each login—nothing final until verified.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white/70 p-6 backdrop-blur-sm ring-1 ring-slate-200/80 dark:border-slate-800 dark:bg-slate-900/40 dark:ring-slate-800/80 sm:col-span-1">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Zm0 13.5h.008v.008H12v-.008Z"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-slate-900 dark:text-white">Rate limits</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Throttled attempts on sensitive routes to slow abuse.</p>
            </div>
        </div>
    </main>

    <footer class="relative border-t border-slate-200 py-8 text-center text-sm text-slate-500 dark:border-slate-800/80 dark:text-slate-500">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Secure System') }}</p>
    </footer>
</body>
</html>
