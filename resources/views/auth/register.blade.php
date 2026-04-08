@extends('layouts.auth')

@section('title', 'Register')

@push('head')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Create an account</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">You must be <strong class="text-slate-800 dark:text-slate-200">18 or older</strong>. We will send a code to your email to verify your account.</p>

    <form method="post" action="{{ route('register.store') }}" class="mt-8 space-y-5" id="register-form" novalidate>
        @csrf

        <div>
            <label for="username" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Full Name</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" required autocomplete="username"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500 dark:border-slate-700 dark:bg-slate-950/50 dark:text-white dark:placeholder-slate-500 @error('username') border-red-500 @enderror">
            @error('username')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500 dark:border-slate-700 dark:bg-slate-950/50 dark:text-white dark:placeholder-slate-500 @error('email') border-red-500 @enderror">
            @error('email')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="date_of_birth" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Date of birth</label>
            <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" required max="{{ now()->subYears(18)->format('Y-m-d') }}"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500 dark:border-slate-700 dark:bg-slate-950/50 dark:text-white @error('date_of_birth') border-red-500 @enderror">
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-500">You must be at least 18 years old.</p>
            @error('date_of_birth')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <x-password-input name="password" id="password" label="Password" autocomplete="new-password">
            <p id="password-strength" class="mt-2 text-sm font-medium text-slate-500 dark:text-slate-500" aria-live="polite">Enter a password to see strength.</p>
            <ul class="mt-2 space-y-1 text-xs text-slate-500 dark:text-slate-500">
                <li id="rule-len">At least 8 characters</li>
                <li id="rule-lower">Lowercase letter</li>
                <li id="rule-upper">Uppercase letter</li>
                <li id="rule-num">Number</li>
                <li id="rule-spec">Special character</li>
            </ul>
        </x-password-input>

        <x-password-input name="password_confirmation" id="password_confirmation" label="Confirm password" autocomplete="new-password" />

        <div>
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            @error('g-recaptcha-response')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
            <p id="captcha-error" class="mt-2 hidden text-sm text-red-600 dark:text-red-400" role="alert">Please complete the reCAPTCHA.</p>
        </div>

        <button type="submit" id="register-submit"
            class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-50 dark:focus:ring-offset-slate-900">
            Continue
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300">Sign in</a>
    </p>
@endsection

@push('scripts')
<script>
(function () {
    const pwd = document.getElementById('password');
    const label = document.getElementById('password-strength');
    const form = document.getElementById('register-form');
    const captchaErr = document.getElementById('captcha-error');
    const rules = {
        len: document.getElementById('rule-len'),
        lower: document.getElementById('rule-lower'),
        upper: document.getElementById('rule-upper'),
        num: document.getElementById('rule-num'),
        spec: document.getElementById('rule-spec'),
    };

    function checkRules(v) {
        return {
            len: v.length >= 8,
            lower: /[a-z]/.test(v),
            upper: /[A-Z]/.test(v),
            num: /\d/.test(v),
            spec: /[^A-Za-z0-9]/.test(v),
        };
    }

    function strengthLabel(r) {
        const ok = Object.values(r).filter(Boolean).length;
        if (ok === 5) return { text: 'Strong', cls: 'text-emerald-600 dark:text-emerald-400' };
        if (ok >= 3) return { text: 'Medium', cls: 'text-amber-600 dark:text-amber-400' };
        return { text: 'Weak', cls: 'text-red-600 dark:text-red-400' };
    }

    function paintRules(r) {
        for (const [k, el] of Object.entries(rules)) {
            if (!el) continue;
            el.className = r[k]
                ? 'text-xs text-emerald-600 dark:text-emerald-400'
                : 'text-xs text-slate-500 dark:text-slate-500';
        }
    }

    if (pwd) {
        pwd.addEventListener('input', function () {
            const v = pwd.value;
            const r = checkRules(v);
            paintRules(r);
            if (!v.length) {
                label.textContent = 'Enter a password to see strength.';
                label.className = 'mt-2 text-sm font-medium text-slate-500 dark:text-slate-500';
                return;
            }
            const s = strengthLabel(r);
            label.textContent = 'Strength: ' + s.text;
            label.className = 'mt-2 text-sm font-medium ' + s.cls;
        });
    }

    form.addEventListener('submit', function (e) {
        captchaErr.classList.add('hidden');
        if (typeof grecaptcha === 'undefined') {
            e.preventDefault();
            captchaErr.textContent = 'reCAPTCHA is still loading. Please wait.';
            captchaErr.classList.remove('hidden');
            return;
        }
        const token = grecaptcha.getResponse();
        if (!token) {
            e.preventDefault();
            captchaErr.classList.remove('hidden');
        }
    });
})();
</script>
@endpush
