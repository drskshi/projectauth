@extends('layouts.auth')

@section('title', 'Email verification')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Enter login code</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Check <span class="font-medium text-slate-800 dark:text-slate-200">{{ $email }}</span> for your 6-digit code. It expires in 5 minutes. Your session is not active until you submit the correct code.</p>

    <form method="post" action="{{ route('login.verify.store') }}" class="mt-8 space-y-5" id="login-verify-form">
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
        <button type="submit" id="login-final-btn" disabled
            class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-40 dark:focus:ring-offset-slate-900">
            Complete sign in
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        <a href="{{ route('login') }}" class="font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300">Back to sign in</a>
    </p>
@endsection

@push('scripts')
<script>
(function () {
    const otp = document.getElementById('otp');
    const btn = document.getElementById('login-final-btn');
    function sync() {
        const ok = /^\d{6}$/.test((otp.value || '').trim());
        btn.disabled = !ok;
    }
    otp.addEventListener('input', sync);
    sync();
})();
</script>
@endpush
