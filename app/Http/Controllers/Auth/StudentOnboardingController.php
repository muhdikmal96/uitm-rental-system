<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentOnboardingController extends Controller
{
    /**
     * Display the student gender selection onboarding view.
     */
    public function show(): View|RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'student') {
            return redirect()->route('dashboard');
        }

        // If gender is already assigned, proceed directly to directory
        if (!empty($user->gender)) {
            return redirect()->route('properties.directory');
        }

        return view('auth.student-gender-onboarding', compact('user'));
    }

    /**
     * Store the student's selected gender and lock it permanently.
     */
    public function save(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'student') {
            return redirect()->route('login');
        }

        // Gender is permanently locked once assigned to preserve single-gender institutional isolation
        if (!empty($user->gender)) {
            abort(403, 'Gender selection is permanently locked once confirmed.');
        }

        $validated = $request->validate([
            'gender' => ['required', 'string', 'in:Male,Female'],
        ], [
            'gender.required' => 'Please select your gender to proceed.',
            'gender.in' => 'Selected gender must be either Male or Female.',
        ]);

        $user->update([
            'gender' => $validated['gender'],
        ]);

        // If a lifestyle profile already exists for this user, sync gender
        if ($user->lifestyleProfile) {
            $user->lifestyleProfile->update([
                'gender' => $validated['gender'],
            ]);
        }

        return redirect()->route('properties.directory')
            ->with('success', 'Gender identification confirmed. Accommodation listings and room matches have been personalized.');
    }
}
