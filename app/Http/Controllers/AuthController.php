<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\User;
use App\Services\RecaptchaService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected RecaptchaService $recaptcha,
    ) {}

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username', 'regex:/^[a-zA-Z0-9_]+$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'date_of_birth' => [
                'required',
                'date',
                'before:today',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }
                    try {
                        if (Carbon::parse($value)->age < 18) {
                            $fail('You must be at least 18 years old to register.');
                        }
                    } catch (\Throwable) {
                        $fail('Please enter a valid date of birth.');
                    }
                },
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
            'g-recaptcha-response' => ['required', 'string'],
        ]);

        if (! $this->recaptcha->verify($validated['g-recaptcha-response'], $request->ip())) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.']);
        }

        $user = User::query()->create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'date_of_birth' => $validated['date_of_birth'],
            'password' => $validated['password'],
            'email_verified_at' => null,
        ]);

        $plain = Otp::issue($user->email, Otp::PURPOSE_SIGNUP);

        Mail::to($user->email)->send(new OtpMail($plain, 'Verify your email — signup code'));

        $request->session()->put('register_verify_email', $user->email);

        return redirect()
            ->route('register.verify')
            ->with('status', 'We sent a 6-digit code to your email. It expires in 5 minutes.');
    }

    public function showRegisterVerify(Request $request): RedirectResponse|View
    {
        if (! $request->session()->has('register_verify_email')) {
            return redirect()->route('register');
        }

        return view('auth.register-verify', [
            'email' => $request->session()->get('register_verify_email'),
        ]);
    }

    public function registerVerify(Request $request): RedirectResponse
    {
        if (! $request->session()->has('register_verify_email')) {
            return redirect()->route('register');
        }

        $email = $request->session()->get('register_verify_email');

        $validated = $request->validate([
            'otp' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
        ]);

        if (! Otp::verify($email, $validated['otp'], Otp::PURPOSE_SIGNUP)) {
            return back()->withErrors(['otp' => 'Invalid or expired code. Request a new registration if needed.']);
        }

        $user = User::query()->where('email', $email)->firstOrFail();
        $user->forceFill(['email_verified_at' => now()])->save();

        $request->session()->forget('register_verify_email');
        $request->session()->regenerate();

        return redirect()
            ->route('login')
            ->with('status', 'Your account has been verified. Now you can sign in.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->session()->forget(['login_otp_user_id', 'login_remember']);

        $validated = $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        if (! Auth::validate([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ])) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $user = User::query()->where('email', $validated['email'])->firstOrFail();

        if ($user->email_verified_at === null) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Please complete email verification before signing in.']);
        }

        $plain = Otp::issue($user->email, Otp::PURPOSE_LOGIN);

        Mail::to($user->email)->send(new OtpMail($plain, 'Your login verification code'));

        $request->session()->put('login_otp_user_id', $user->id);
        $request->session()->put('login_remember', $request->boolean('remember'));

        return redirect()
            ->route('login.verify')
            ->with('status', 'We emailed a 6-digit code. Enter it below to finish signing in. Expires in 5 minutes.');
    }

    public function showLoginVerify(Request $request): RedirectResponse|View
    {
        if (! $request->session()->has('login_otp_user_id')) {
            return redirect()->route('login');
        }

        $user = User::query()->findOrFail($request->session()->get('login_otp_user_id'));

        return view('auth.login-verify', [
            'email' => $user->email,
        ]);
    }

    public function loginVerify(Request $request): RedirectResponse
    {
        if (! $request->session()->has('login_otp_user_id')) {
            return redirect()->route('login');
        }

        $userId = (int) $request->session()->get('login_otp_user_id');
        $user = User::query()->findOrFail($userId);

        $validated = $request->validate([
            'otp' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
        ]);

        if (! Otp::verify($user->email, $validated['otp'], Otp::PURPOSE_LOGIN)) {
            return back()->withErrors(['otp' => 'Invalid or expired code. Go back and sign in again to receive a new code.']);
        }

        $request->session()->forget('login_otp_user_id');
        $request->session()->regenerate();

        Auth::login($user, (bool) $request->session()->pull('login_remember', false));

        return redirect()->intended(route('dashboard'))->with('status', 'Signed in successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }
}
