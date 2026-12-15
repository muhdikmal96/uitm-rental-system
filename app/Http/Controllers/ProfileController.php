<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            return $this->updateLocked($request);
        });
    }

    private function updateLocked(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = \App\Models\User::lockForUpdate()->findOrFail($request->user()->id);
        $validated = $request->validated();
        $validated['name'] = mb_strtoupper(trim($validated['name']));

        if ($user->role === 'landlord' && ($user->isIdentityVerified() || $user->verification_status === 'pending_manual_review')) {
            if ($validated['name'] !== mb_strtoupper(trim($user->name))) {
                return back()->withErrors(['name' => 'Your identity name is locked during and after verification.']);
            }
            unset($validated['name']);
        }

        if ($user->google_id) {
            $validated['email'] = $user->email;
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = media_url($path);
        } else {
            unset($validated['avatar']);
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->with('success', 'Profile information updated successfully.');
    }

    /**
     * Update the user's profile avatar.
     */
    public function updateAvatar(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $file = $request->file('avatar');
        $path = $file->store('avatars', 'public');
        $avatarUrl = media_url($path);

        $user = $request->user();
        $user->avatar = $avatarUrl;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile picture updated successfully.',
            'avatar_url' => $avatarUrl,
        ]);
    }
}
