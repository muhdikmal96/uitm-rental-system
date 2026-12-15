<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\LandlordVerificationOtpNotification;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming landlord registration request.
     * Note: User record is NOT inserted into database until 6-digit OTP email verification succeeds.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[A-Za-z\s@'.\-\/]+$/"],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^\+?(?:[\-\s]*\d){8,15}[\-\s]*$/'],
        ], [
            'name.regex' => 'Full name may only contain letters, spaces, and standard IC characters (@, ., -, /, \').',
            'email.unique' => 'This email address is already registered in our system.',
            'password.confirmed' => 'The password confirmation does not match.',
            'phone_number.regex' => 'Please enter a valid phone number (8 to 15 digits, e.g. 012-3456789).',
        ]);

        $otpCode = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        $normalizedName = mb_strtoupper(trim($request->name));

        // Store registration in session — zero database insertion until email is verified!
        $pendingData = [
            'name' => $normalizedName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'landlord',
            'gender' => AuthController::detectGenderFromName($normalizedName),
            'phone_number' => $request->phone_number,
            'verification_code' => $otpCode,
            'verification_code_expires_at' => now()->addMinutes(15)->toIso8601String(),
        ];

        try {
            Notification::route('mail', $request->email)
                ->notify(new LandlordVerificationOtpNotification($otpCode, $request->name));
        } catch (\Throwable $e) {
            Log::warning('Verification code delivery failed.');
            return back()->withErrors(['email' => 'The verification code could not be sent. Please retry.'])
                ->with('error', 'The verification code could not be sent. Please retry.');
        }

        session([
            'pending_landlord_registration' => $pendingData,
            'pending_verification_email' => $request->email,
        ]);

        return redirect()->route('otp.verify.form')->with('status', "A 6-digit verification code has been dispatched to {$request->email}.");
    }

    /**
     * Display the 6-box OTP entry screen.
     */
    public function showOtpForm(): View|RedirectResponse
    {
        $pending = session('pending_landlord_registration');
        $email = $pending['email'] ?? session('pending_verification_email');

        if (!$email) {
            return redirect()->route('register');
        }

        return view('auth.verify-otp', compact('email'));
    }

    /**
     * Verify the 6-digit OTP code and commit the landlord user to database.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => 'Please enter the complete 6-digit verification code.',
            'code.size' => 'The verification code must be exactly 6 numeric digits.',
        ]);

        $pending = session('pending_landlord_registration');

        if ($pending) {
            // Enforce maximum OTP verification attempts per session (anti-brute-force)
            $attempts = (int) session('pending_otp_attempts', 0);
            if ($attempts >= 5) {
                session()->forget(['pending_landlord_registration', 'pending_verification_email', 'pending_otp_attempts']);
                return redirect()->route('register')->with('error', 'Too many invalid verification attempts. Please register again to request a new code.');
            }

            // Check expiry
            if (Carbon::parse($pending['verification_code_expires_at'])->isPast()) {
                return back()->with('error', 'This verification code has expired. Please click "Resend Code" below.');
            }

            // Timing-safe code comparison
            if (!hash_equals((string) $pending['verification_code'], (string) $request->code)) {
                session(['pending_otp_attempts' => $attempts + 1]);
                return back()->with('error', 'Invalid verification code. Please check your email or click resend.');
            }

            // Check if email was registered concurrently
            if (User::where('email', $pending['email'])->exists()) {
                session()->forget(['pending_landlord_registration', 'pending_verification_email', 'pending_otp_attempts']);
                return redirect()->route('login')->with('error', 'This email address is already registered. Please log in.');
            }

            // Only insert into database once verified!
            $user = User::create([
                'name' => $pending['name'],
                'email' => $pending['email'],
                'password' => $pending['password'],
                'role' => $pending['role'],
                'gender' => $pending['gender'],
                'phone_number' => $pending['phone_number'],
                'email_verified_at' => now(),
                'verification_code' => null,
                'verification_code_expires_at' => null,
            ]);

            session()->forget(['pending_landlord_registration', 'pending_verification_email', 'pending_otp_attempts']);
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('landlord.dashboard')->with('success', 'Email verified successfully! Welcome to your Landlord Portal.');
        }

        // Strict session-bound fallback for unverified legacy landlord records only (never trust request email)
        $email = session('pending_verification_email');
        if (!$email) {
            return redirect()->route('register')->with('error', 'Registration session expired. Please register again.');
        }

        $user = User::where('email', $email)
            ->where('role', 'landlord')
            ->whereNull('email_verified_at')
            ->whereNotNull('verification_code')
            ->first();

        if (!$user) {
            session()->forget(['pending_landlord_registration', 'pending_verification_email', 'pending_otp_attempts']);
            return redirect()->route('register')->with('error', 'Registration session expired. Please register again.');
        }

        $attempts = (int) session('pending_otp_attempts', 0);
        if ($attempts >= 5) {
            $user->update(['verification_code' => null, 'verification_code_expires_at' => null]);
            session()->forget(['pending_landlord_registration', 'pending_verification_email', 'pending_otp_attempts']);
            return redirect()->route('register')->with('error', 'Too many invalid verification attempts. Please register again.');
        }

        if (!hash_equals((string) $user->verification_code, (string) $request->code)) {
            session(['pending_otp_attempts' => $attempts + 1]);
            return back()->with('error', 'Invalid verification code. Please check your email or click resend.');
        }

        if ($user->verification_code_expires_at && $user->verification_code_expires_at->isPast()) {
            return back()->with('error', 'This verification code has expired. Please click "Resend Code" below.');
        }

        $user->update([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_expires_at' => null,
        ]);

        session()->forget(['pending_landlord_registration', 'pending_verification_email', 'pending_otp_attempts']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('landlord.dashboard')->with('success', 'Email verified successfully! Welcome to your Landlord Portal.');
    }

    /**
     * Resend a fresh 6-digit OTP code.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $pending = session('pending_landlord_registration');

        if ($pending) {
            $newOtp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $pending['verification_code'] = $newOtp;
            $pending['verification_code_expires_at'] = now()->addMinutes(15)->toIso8601String();
            try {
                Notification::route('mail', $pending['email'])
                    ->notify(new LandlordVerificationOtpNotification($newOtp, $pending['name']));
            } catch (\Throwable $e) {
                Log::warning('Verification code delivery failed.');
                return back()->withErrors(['email' => 'The verification code could not be sent. Please retry.'])
                    ->with('error', 'The verification code could not be sent. Please retry.');
            }

            session([
                'pending_landlord_registration' => $pending,
                'pending_otp_attempts' => 0,
            ]);

            return back()->with('status', 'A new 6-digit verification code has been sent to your email.');
        }

        // Strict session-bound fallback for unverified legacy landlord records only
        $email = session('pending_verification_email');
        if (!$email) {
            return redirect()->route('register')->with('error', 'Registration session expired. Please register again.');
        }

        $user = User::where('email', $email)
            ->where('role', 'landlord')
            ->whereNull('email_verified_at')
            ->first();

        if (!$user) {
            session()->forget(['pending_verification_email', 'pending_otp_attempts']);
            return redirect()->route('register')->with('error', 'Registration session expired. Please register again.');
        }

        $newOtp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        try {
            $user->notify(new LandlordVerificationOtpNotification($newOtp, $user->name));
        } catch (\Throwable $e) {
            Log::warning('Verification code delivery failed.');
            return back()->withErrors(['email' => 'The verification code could not be sent. Please retry.'])
                ->with('error', 'The verification code could not be sent. Please retry.');
        }

        $user->update([
            'verification_code' => $newOtp,
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);
        session(['pending_otp_attempts' => 0]);

        return back()->with('status', 'A new 6-digit verification code has been sent to your email.');
    }

    /**
     * Display the change verification email form.
     */
    public function showChangeEmailForm(Request $request): View|RedirectResponse
    {
        $pending = session('pending_landlord_registration');

        if ($pending) {
            return view('auth.change-verification-email', [
                'user' => (object) $pending,
                'currentEmail' => $pending['email'],
            ]);
        }

        // Strict session-bound fallback for unverified legacy landlord records only (never trust query email)
        $email = session('pending_verification_email');
        if (!$email) {
            return redirect()->route('register');
        }

        $user = User::where('email', $email)
            ->where('role', 'landlord')
            ->whereNull('email_verified_at')
            ->first();
        if (!$user) {
            session()->forget(['pending_verification_email', 'pending_otp_attempts']);
            return redirect()->route('register')->with('error', 'Registration session expired. Please register again.');
        }

        return view('auth.change-verification-email', [
            'user' => $user,
            'currentEmail' => $user->email,
        ]);
    }

    /**
     * Update the pending landlord's email and dispatch a new 6-digit verification OTP.
     */
    public function updateVerificationEmail(Request $request): RedirectResponse
    {
        $pending = session('pending_landlord_registration');

        if ($pending) {
            $request->validate([
                'email' => [
                    'required',
                    'string',
                    'lowercase',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
            ], [
                'email.required' => 'Please enter your new email address.',
                'email.email' => 'Please provide a valid email format.',
                'email.unique' => 'This email address is already registered in our system.',
            ]);

            $newOtp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $pending['email'] = $request->email;
            $pending['verification_code'] = $newOtp;
            $pending['verification_code_expires_at'] = now()->addMinutes(15)->toIso8601String();

            try {
                Notification::route('mail', $request->email)
                    ->notify(new LandlordVerificationOtpNotification($newOtp, $pending['name']));
            } catch (\Throwable $e) {
                Log::warning('Verification code delivery failed.');
                return back()->withErrors(['email' => 'The verification code could not be sent. Please retry.'])
                    ->with('error', 'The verification code could not be sent. Please retry.');
            }

            session([
                'pending_landlord_registration' => $pending,
                'pending_verification_email' => $request->email,
            ]);

            return redirect()->route('otp.verify.form')->with('status', "Email updated successfully! A new 6-digit code has been dispatched to {$request->email}.");
        }

        // Strict session-bound fallback for unverified legacy landlord records only (never trust request current_email)
        $currentEmail = session('pending_verification_email');
        if (!$currentEmail) {
            return redirect()->route('register')->with('error', 'Registration session expired. Please register again.');
        }

        $user = User::where('email', $currentEmail)
            ->where('role', 'landlord')
            ->whereNull('email_verified_at')
            ->first();

        if (!$user) {
            session()->forget(['pending_verification_email', 'pending_otp_attempts']);
            return redirect()->route('register')->with('error', 'Registration record not found. Please register again.');
        }

        $request->validate([
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
        ], [
            'email.required' => 'Please enter your new email address.',
            'email.email' => 'Please provide a valid email format.',
            'email.unique' => 'This email address is already registered in our system.',
        ]);

        $newOtp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        try {
            Notification::route('mail', $request->email)->notify(new LandlordVerificationOtpNotification($newOtp, $user->name));
        } catch (\Throwable $e) {
            Log::warning('Verification code delivery failed.');
            return back()->withErrors(['email' => 'The verification code could not be sent. Please retry.'])
                ->with('error', 'The verification code could not be sent. Please retry.');
        }

        $user->update([
            'email' => $request->email,
            'verification_code' => $newOtp,
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);

        session(['pending_verification_email' => $request->email]);

        return redirect()->route('otp.verify.form')->with('status', "Email updated successfully! A new 6-digit code has been dispatched to {$request->email}.");
    }
}
