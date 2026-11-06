<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    /**
     * Inspect full name for patronymic indicators and common names to detect gender.
     *
     * Female: BINTI, BT, BTE, A/P, D/O, NUR, NURUL, SITI, NOR, etc. -> 'Female'
     * Male: BIN, B, A/L, S/O, MUHAMMAD, MOHD, AHMAD, etc. -> 'Male'
     * Otherwise: null
     */
    public static function detectGenderFromName(?string $name): ?string
    {
        if (empty($name)) {
            return null;
        }

        // Female patronymic indicators & common female prefixes
        if (preg_match('/\b(BINTI|BT|BTE|A\/P|D\/O)\b/i', $name)) {
            return 'Female';
        }
        if (preg_match('/\b(NUR|NURUL|SITI|NOR|PUTERI|SHARIFAH|DAYANG)\b/i', $name)) {
            return 'Female';
        }

        // Male patronymic indicators & common male prefixes
        if (preg_match('/\b(BIN|B|A\/L|S\/O)\b/i', $name)) {
            return 'Male';
        }
        if (preg_match('/\b(MUHAMMAD|MUHD|MOHD|MOHAMAD|MOHAMMAD|AHMAD|SYED|MEOR|ABDUL)\b/i', $name)) {
            return 'Male';
        }

        return null;
    }

    /**
     * Redirect to Google (delegated to GoogleAuthController).
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return app(GoogleAuthController::class)->redirect();
    }

    /**
     * Handle Google Callback (delegated to GoogleAuthController).
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        return app(GoogleAuthController::class)->callback();
    }
}
