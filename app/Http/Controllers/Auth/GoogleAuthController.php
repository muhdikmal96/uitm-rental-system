<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user to Google OAuth consent screen.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google OAuth callback.
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Google OAuth callback failed: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Google authentication failed or was cancelled. Please try again.');
        }

        $email = strtolower(trim($googleUser->getEmail()));
        $name = $googleUser->getName() ?? $googleUser->getNickname() ?? 'User';

        $claims = $googleUser->getRaw();
        if (!$email || !filter_var($claims['email_verified'] ?? $claims['verified_email'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return redirect()->route('login')->with('error', 'A verified Google email is required.');
        }
        $existingUser = User::where('email', $email)->first();
        if ($existingUser && ($existingUser->isSuspended()
            || ($existingUser->google_id && (string) $existingUser->google_id !== (string) $googleUser->getId()))) {
            return redirect()->route('login')->with('error', 'Google sign-in is unavailable for this account.');
        }
        $adminEmail = strtolower(config('services.admin_email', 'urhpjasin@gmail.com'));

        $gender = null;

        // Rule 1 (Admin check):
        // If email matches official admin email or existing user is already an admin
        if ($email === $adminEmail || ($existingUser && $existingUser->role === 'admin')) {
            $role = 'admin';
        }
        // Rule 2 (Returning user check):
        // Preserve existing user role if already established (do not overwrite on login)
        elseif ($existingUser && !empty($existingUser->role)) {
            $role = $existingUser->role;
            if (empty($existingUser->gender) && str_ends_with($email, '@student.uitm.edu.my')) {
                $gender = AuthController::detectGenderFromName($name);
            }
        }
        // Rule 3 (New Student check):
        // If email domain ends with '@student.uitm.edu.my'
        elseif (str_ends_with($email, '@student.uitm.edu.my')) {
            $role = 'student';
            $gender = AuthController::detectGenderFromName($name);
        }
        // Rule 4 (New Landlord check):
        // All other personal Google accounts
        else {
            $role = 'landlord';
        }

        // Extract student ID digits from email for student accounts (e.g. 2025121149@student.uitm.edu.my)
        $studentId = $existingUser?->student_id;
        if (empty($studentId) && ($role === 'student' || str_ends_with($email, '@student.uitm.edu.my'))) {
            preg_match('/\d+/', strstr($email, '@', true) ?: $email, $matches);
            $studentId = $matches[0] ?? null;
        }

        // Save or update user (Preserve existing IC name if already set)
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $existingUser?->name ?? $name,
                'google_id' => $googleUser->getId(),
                'avatar' => $existingUser?->avatar ?: $googleUser->getAvatar(),
                'role' => $role,
                'student_id' => $studentId,
                'gender' => $gender ?? ($existingUser?->gender),
                'email_verified_at' => now(),
            ]
        );

        if ($user->isSuspended()) {
            return redirect()->route('login')->with('error', 'Your account has been suspended by URHP administration. Please contact support for assistance.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'student') {
            if (empty($user->gender)) {
                return redirect()->route('student.gender.select')
                    ->with('info', 'Please confirm your gender to view eligible accommodation listings.');
            }
            return redirect()->route('student.directory');
        }

        // For Landlords: Prompt for mandatory IC Full Name & Phone Number if missing
        if (empty($user->phone_number)) {
            return redirect()->route('landlord.onboarding')
                ->with('info', 'Please complete your Full Name as per IC and phone number to finalize your house provider profile.');
        }

        return redirect()->route('landlord.dashboard');
    }

    /**
     * Show the landlord onboarding form to capture IC Name & Phone Number.
     */
    public function showOnboardingForm(): View|RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'landlord') {
            return redirect()->route('dashboard');
        }

        return view('auth.landlord-onboarding', compact('user'));
    }

    /**
     * Save mandatory IC Full Name & Phone Number for Google-authenticated Landlord.
     */
    public function saveOnboarding(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'landlord') {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[A-Za-z\s@'.\-\/]+$/"],
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^\+?(?:[\-\s]*\d){8,15}[\-\s]*$/'],
        ], [
            'name.required' => 'Please enter your full legal name as per your IC/MyKad.',
            'name.regex' => 'Full name may only contain letters, spaces, and standard IC characters (@, ., -, /, \').',
            'phone_number.required' => 'Please provide an active phone number for tenant enquiries.',
            'phone_number.regex' => 'Please enter a valid phone number (8 to 15 digits, e.g. 012-3456789).',
        ]);

        $normalizedName = mb_strtoupper(trim($validated['name']));

        return \Illuminate\Support\Facades\DB::transaction(function () use ($user, $normalizedName, $validated) {
            $user = User::lockForUpdate()->findOrFail($user->id);
            $changes = ['phone_number' => $validated['phone_number']];
            if ($user->isIdentityVerified() || $user->verification_status === 'pending_manual_review') {
                if ($normalizedName !== mb_strtoupper(trim($user->name))) {
                    return back()->withErrors(['name' => 'Your identity name is locked during and after verification.']);
                }
            } else {
                $changes['name'] = $normalizedName;
                $changes['gender'] = AuthController::detectGenderFromName($normalizedName) ?? $user->gender;
            }
            $user->update($changes);

            return redirect()->route('landlord.dashboard')
                ->with('success', 'Profile completed successfully! Welcome to your Landlord Portal.');
        });
    }
}
