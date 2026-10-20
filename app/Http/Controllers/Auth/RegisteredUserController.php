<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
                // Restrict student registrations strictly to UiTM student email domain
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->role === 'student' && !str_ends_with(strtolower($value), '@student.uitm.edu.my')) {
                        $fail('Student registration requires an official UiTM student email ending with @student.uitm.edu.my');
                    }
                },
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:student,landlord'],
            'phone_number' => ['required', 'string', 'max:20'],
            'student_id' => [
                'nullable',
                'required_if:role,student',
                'regex:/^[0-9]{10}$/',
            ],
        ], [
            'student_id.regex' => 'The UiTM Student ID must consist of exactly 10 numeric digits.',
            'student_id.required_if' => 'Please provide your 10-digit UiTM Student ID.',
            'email.unique' => 'This email address is already registered in the system.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone_number' => $request->phone_number,
            'student_id' => $request->role === 'student' ? $request->student_id : null,
        ]);

        event(new Registered($user));

        // Redirect back with success flag without auto-login
        return redirect()->route('register')->with('registration_success', true);
    }
}
