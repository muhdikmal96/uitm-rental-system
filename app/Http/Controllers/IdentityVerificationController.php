<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\BiometricVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IdentityVerificationController extends Controller
{
    protected BiometricVerificationService $verifier;

    public function __construct(BiometricVerificationService $verifier)
    {
        $this->verifier = $verifier;
    }

    /**
     * Display the e-KYC Identity Verification page.
     */
    public function show(): View
    {
        $user = Auth::user();
        return view('landlord.ekyc', compact('user'));
    }

    /**
     * Process biometric face verification between MyKad and live webcam snapshot.
     */
    public function verify(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'mykad_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'webcam_selfie' => ['required', 'string'], // base64 data URI
        ], [
            'mykad_document.required' => 'Please upload a clear front-facing image of your MyKad (IC).',
            'webcam_selfie.required' => 'Live webcam snapshot is required for anti-spoofing verification.',
        ]);

        // 1. Store temporary MyKad image via Laravel Storage
        $mykadFile = $request->file('mykad_document');
        $mykadExt = $mykadFile->getClientOriginalExtension() ?: 'jpg';
        $mykadTempName = 'temp_ic_' . $user->id . '_' . Str::random(10) . '.' . $mykadExt;
        $mykadRelativePath = 'temp/' . $mykadTempName;
        $selfieRelativePath = null;

        try {
            Storage::disk('local')->put($mykadRelativePath, file_get_contents($mykadFile->getRealPath()));
            $mykadPath = Storage::disk('local')->path($mykadRelativePath);

            // 2. Decode and store temporary webcam snapshot via Laravel Storage
            $selfieDataUri = $request->input('webcam_selfie');
            if (!preg_match('/^data:image\/(\w+);base64,/', $selfieDataUri, $matches)) {
                Storage::disk('local')->delete($mykadRelativePath);
                return response()->json([
                    'success' => false,
                    'matched' => false,
                    'message' => 'Invalid webcam snapshot format. Please retake your selfie.',
                ], 422);
            }

            $selfieExt = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
            $selfieDecoded = base64_decode(substr($selfieDataUri, strpos($selfieDataUri, ',') + 1));
            $selfieTempName = 'temp_selfie_' . $user->id . '_' . Str::random(10) . '.' . $selfieExt;
            $selfieRelativePath = 'temp/' . $selfieTempName;

            Storage::disk('local')->put($selfieRelativePath, $selfieDecoded);
            $selfiePath = Storage::disk('local')->path($selfieRelativePath);

            // 3. Execute Biometric Verification Engine
            $result = $this->verifier->verify($mykadPath, $selfiePath);
        } catch (\Throwable $e) {
            if ($mykadRelativePath) Storage::disk('local')->delete($mykadRelativePath);
            if ($selfieRelativePath) Storage::disk('local')->delete($selfieRelativePath);

            \Illuminate\Support\Facades\Log::error('Verification Controller Exception: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'matched' => false,
                'message' => 'Failed to process biometric image: ' . $e->getMessage(),
            ], 500);
        } finally {
            if ($mykadRelativePath) Storage::disk('local')->delete($mykadRelativePath);
            if ($selfieRelativePath) Storage::disk('local')->delete($selfieRelativePath);
        }

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'matched' => false,
                'message' => $result['error'] ?? $result['message'] ?? 'Face matching could not be completed.',
                'details' => $result,
            ], 400);
        }

        if ($result['matched']) {
            $user->update([
                'is_identity_verified' => true,
                'identity_verified_at' => now(),
                'identity_score' => $result['confidence'] ?? 90.0,
                'verification_status' => 'verified',
                'verification_method' => 'biometric_ekyc',
                'mykad_name' => $result['mykad_name'] ?? $user->mykad_name,
                'mykad_number' => $result['mykad_number'] ?? $user->mykad_number,
            ]);

            return response()->json([
                'success' => true,
                'matched' => true,
                'confidence' => $result['confidence'] ?? 90.0,
                'cosine_score' => $result['cosine_score'] ?? null,
                'l2_distance' => $result['l2_distance'] ?? null,
                'message' => 'Biometric identity verified successfully! Your landlord account is now approved.',
            ]);
        }

        return response()->json([
            'success' => true,
            'matched' => false,
            'confidence' => $result['confidence'] ?? 0.0,
            'cosine_score' => $result['cosine_score'] ?? null,
            'l2_distance' => $result['l2_distance'] ?? null,
            'message' => $result['message'] ?? 'Face verification did not meet the similarity threshold.',
        ]);
    }

    /**
     * Submit manual verification request to UPNR officers.
     */
    public function requestManualReview(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'verification_status' => 'pending_manual_review',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your request for manual UPNR verification has been submitted successfully.',
        ]);
    }

    /**
     * Reset and clear e-KYC verification records in the database for testing and QA verification.
     */
    public function resetForTesting(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'is_identity_verified' => false,
            'identity_verified_at' => null,
            'identity_score' => null,
            'verification_status' => 'unverified',
            'verification_method' => null,
            'mykad_name' => null,
            'mykad_number' => null,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'e-KYC verification status has been successfully reset in the database for testing.',
            ]);
        }

        return redirect()->route('landlord.ekyc')->with('status', 'e-KYC verification status has been reset in the database. You can now test with another document or photo.');
    }
}
