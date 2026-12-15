<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\IdentityVerificationStatusNotification;
use App\Services\BiometricVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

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
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->findOrFail(Auth::id());
            abort_unless($user->role === 'landlord', 403);
            if ($user->isIdentityVerified() || $user->verification_status === 'pending_manual_review') {
                return response()->json(['success' => false, 'message' => 'Identity already verified or under review.'], 409);
            }
            return $this->verifyLocked($request, $user);
        });
    }

    private function verifyLocked(Request $request, User $user): JsonResponse
    {

        $request->validate([
            'mykad_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'webcam_selfie' => ['required', 'string'], // base64 data URI
        ], [
            'mykad_document.required' => 'Please upload a clear front-facing image of your MyKad (IC).',
            'webcam_selfie.required' => 'Live webcam snapshot is required for anti-spoofing verification.',
        ]);

        // 1. Store temporary MyKad image via Laravel private Storage
        $mykadFile = $request->file('mykad_document');
        $mykadExt = $mykadFile->extension() ?: 'jpg';
        $mykadTempName = 'temp_ic_' . $user->id . '_' . Str::random(10) . '.' . $mykadExt;
        $mykadRelativePath = 'temp/' . $mykadTempName;
        $selfieRelativePath = null;

        try {
            Storage::disk('local')->put($mykadRelativePath, file_get_contents($mykadFile->getRealPath()));
            $mykadPath = Storage::disk('local')->path($mykadRelativePath);

            // 2. Decode and store temporary webcam snapshot via Laravel private Storage
            $selfieDataUri = $request->input('webcam_selfie');
            if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $selfieDataUri, $matches)) {
                Storage::disk('local')->delete($mykadRelativePath);
                return response()->json([
                    'success' => false,
                    'matched' => false,
                    'message' => 'Invalid webcam snapshot format. Please retake your selfie.',
                ], 422);
            }

            $selfieExt = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
            $selfieDecoded = base64_decode(substr($selfieDataUri, strpos($selfieDataUri, ',') + 1), true);
            if ($selfieDecoded === false || !@getimagesizefromstring($selfieDecoded) || strlen($selfieDecoded) < 1024 || strlen($selfieDecoded) > 5 * 1024 * 1024) {
                Storage::disk('local')->delete($mykadRelativePath);
                return response()->json([
                    'success' => false,
                    'matched' => false,
                    'message' => 'Webcam snapshot is invalid or exceeds the 5MB size limit. Please retake your selfie.',
                ], 422);
            }
            $selfieTempName = 'temp_selfie_' . $user->id . '_' . Str::random(10) . '.' . $selfieExt;
            $selfieRelativePath = 'temp/' . $selfieTempName;

            Storage::disk('local')->put($selfieRelativePath, $selfieDecoded);
            $selfiePath = Storage::disk('local')->path($selfieRelativePath);

            // 3. Execute Biometric Verification Engine
            $result = $this->verifier->verify($mykadPath, $selfiePath);
        } catch (\Throwable $e) {
            if ($mykadRelativePath) {
                Storage::disk('local')->delete($mykadRelativePath);
            }
            if ($selfieRelativePath) {
                Storage::disk('local')->delete($selfieRelativePath);
            }

            Log::error('Identity verification failed.', ['exception' => $e::class]);
            return response()->json([
                'success' => false,
                'matched' => false,
                'message' => 'An internal error occurred while processing your biometric verification. Please try again.',
            ], 500);
        } finally {
            if ($mykadRelativePath) {
                Storage::disk('local')->delete($mykadRelativePath);
            }
            if ($selfieRelativePath) {
                Storage::disk('local')->delete($selfieRelativePath);
            }
        }

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'matched' => false,
                'message' => $result['error'] ?? $result['message'] ?? 'Face matching could not be completed.',
            ], 400);
        }

        if ($result['matched']) {
            $rawIc = trim((string) ($result['mykad_number'] ?? ''));
            $digitsIc = preg_replace('/\D/', '', $rawIc);
            $mykadName = trim((string) ($result['mykad_name'] ?? ''));

            if (strlen($digitsIc) !== 12 || $mykadName === '') {
                return response()->json([
                    'success' => false,
                    'matched' => false,
                    'message' => 'Your face matched, but we could not clearly read your MyKad number and full name. Please retake the MyKad photo in bright, glare-free lighting or submit a Manual Review request.',
                ], 422);
            }

            $formattedIc = substr($digitsIc, 0, 6) . '-' . substr($digitsIc, 6, 2) . '-' . substr($digitsIc, 8, 4);

            // Serialize duplicate checks without retaining a plaintext identifier in the lock query.
            if (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
                \Illuminate\Support\Facades\DB::select('select pg_advisory_xact_lock(?)', [hexdec(substr(hash('sha256', $digitsIc), 0, 14))]);
            }
            $duplicateExists = User::where('id', '!=', $user->id)
                ->where('is_identity_verified', true)
                ->where(function ($query) use ($formattedIc, $digitsIc) {
                    $query->where('mykad_number', $formattedIc)
                          ->orWhere('mykad_number', $digitsIc);
                })
                ->exists();

            if ($duplicateExists) {
                return response()->json([
                    'success' => false,
                    'matched' => false,
                    'message' => 'This MyKad number is already registered and verified under another landlord account. One MyKad can only be linked to one account.',
                ], 422);
            }

            if (!$this->namesMatch((string) $user->name, $mykadName)) {
                return response()->json([
                    'success' => false,
                    'matched' => false,
                    'message' => 'Name mismatch: The name detected on your MyKad does not match your registered account name. Please ensure you are using your own MyKad or submit a Manual Review request.',
                ], 422);
            }

            $this->purgeManualReviewFiles($user);

            $user->update([
                'is_identity_verified' => true,
                'identity_verified_at' => now(),
                'identity_score' => $result['confidence'] ?? 90.0,
                'verification_status' => 'verified',
                'verification_method' => 'biometric_ekyc',
                'mykad_name' => $mykadName,
                'mykad_number' => $formattedIc,
                'identity_selfie_path' => null,
                'identity_mykad_path' => null,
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

        // Retain the score only. Unmatched OCR details cannot establish identity.
        $user->update([
            'identity_score' => $result['confidence'] ?? $user->identity_score,
            'mykad_name' => null,
            'mykad_number' => null,
        ]);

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
     * Submit manual verification request with a live selfie holding the physical MyKad
     * stored strictly in private storage until URHP Admin reviews and auto-deletes it.
     */
    public function requestManualReview(Request $request): JsonResponse
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->findOrFail(Auth::id());
            abort_unless($user->role === 'landlord', 403);
            if ($user->isIdentityVerified() || $user->verification_status === 'pending_manual_review') {
                return response()->json(['success' => false, 'message' => 'Identity already verified or under review.'], 409);
            }
            return $this->requestManualReviewLocked($request, $user);
        });
    }

    private function requestManualReviewLocked(Request $request, User $user): JsonResponse
    {

        $request->validate([
            'holding_mykad_selfie' => ['required', 'string'],
            'mykad_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'holding_mykad_selfie.required' => 'Please capture a live photo holding your physical MyKad beside your face for manual Admin review.',
        ]);

        $holdingDataUri = $request->input('holding_mykad_selfie');
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $holdingDataUri, $matches)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid photo format. Please retake the selfie holding your MyKad.',
            ], 422);
        }

        $holdingDecoded = base64_decode(substr($holdingDataUri, strpos($holdingDataUri, ',') + 1), true);
        if ($holdingDecoded === false || !@getimagesizefromstring($holdingDecoded) || strlen($holdingDecoded) < 1024 || strlen($holdingDecoded) > 5 * 1024 * 1024) {
            return response()->json([
                'success' => false,
                'message' => 'Captured photo is empty, corrupted, or exceeds the 5MB limit. Please retake your photo.',
            ], 422);
        }

        // Clean up any previous private manual-review files first
        $this->purgeManualReviewFiles($user);

        $holdingExt = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $holdingRelativePath = 'kyc_manual/holding_' . $user->id . '_' . Str::random(16) . '.' . $holdingExt;
        abort_unless(Storage::disk('local')->put($holdingRelativePath, $holdingDecoded), 503);

        $mykadRelativePath = null;
        if ($request->hasFile('mykad_document')) {
            $mykadFile = $request->file('mykad_document');
            $mykadExt = strtolower($mykadFile->extension() ?: 'jpg');
            $mykadRelativePath = 'kyc_manual/mykad_' . $user->id . '_' . Str::random(16) . '.' . $mykadExt;
            if (!Storage::disk('local')->put($mykadRelativePath, file_get_contents($mykadFile->getRealPath()))) {
                Storage::disk('local')->delete($holdingRelativePath);
                abort(503);
            }
        }

        $user->update([
            'verification_status' => 'pending_manual_review',
            'verification_method' => 'manual_urhp_review',
            'identity_selfie_path' => $holdingRelativePath,
            'identity_mykad_path' => $mykadRelativePath,
        ]);

        // Notify all Admin accounts so the pending manual e-KYC appears in their bell dropdown
        User::where('role', 'admin')->get()->each(function (User $admin) use ($user) {
            $admin->notify(new IdentityVerificationStatusNotification('submitted', null, $user->name));
        });

        return response()->json([
            'success' => true,
            'message' => 'Your manual verification request has been submitted securely to Admin. Your photo will be automatically deleted once reviewed.',
        ]);
    }

    /**
     * Stream private manual-review e-KYC evidence strictly to authenticated URHP Admins
     * with no-store/no-cache headers so the browser never persists the image on disk.
     */
    public function adminEvidence(User $landlord, string $type): Response
    {
        if (!in_array($type, ['holding', 'mykad'], true)) {
            abort(404);
        }

        if ($landlord->verification_status !== 'pending_manual_review') {
            abort(403, 'Evidence is only accessible while pending manual review.');
        }

        $relativePath = $type === 'holding'
            ? $landlord->identity_selfie_path
            : $landlord->identity_mykad_path;

        if (!$relativePath || !Storage::disk('local')->exists($relativePath)) {
            abort(404, 'Verification evidence not found or already deleted.');
        }

        $bytes = Storage::disk('local')->get($relativePath);
        $mimeType = Storage::disk('local')->mimeType($relativePath) ?: 'image/jpeg';

        Log::info('URHP Admin inspected private e-KYC evidence', [
            'admin_id' => Auth::id(),
            'landlord_id' => $landlord->id,
            'evidence_type' => $type,
        ]);

        return response($bytes, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex, nofollow, noarchive',
        ]);
    }

    /**
     * Approve a landlord's manual e-KYC request and immediately purge private images.
     */
    public function adminApproveManual(Request $request, User $landlord): RedirectResponse
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $landlord) {
            $landlord = User::lockForUpdate()->findOrFail($landlord->id);
            abort_unless(Auth::user()->role === 'admin' && $landlord->role === 'landlord', 403);
            abort_unless(!$landlord->isIdentityVerified() && $landlord->verification_status === 'pending_manual_review', 409);
            abort_unless($landlord->identity_selfie_path && Storage::disk('local')->exists($landlord->identity_selfie_path), 409);
            return $this->adminApproveManualLocked($request, $landlord);
        });
    }

    private function adminApproveManualLocked(Request $request, User $landlord): RedirectResponse
    {
        $evidence = clone $landlord;
        \Illuminate\Support\Facades\DB::afterCommit(fn () => $this->purgeManualReviewFiles($evidence));

        $landlord->update([
            'is_identity_verified' => true,
            'identity_verified_at' => now(),
            'verification_status' => 'verified',
            'verification_method' => 'manual_urhp_review',
            'identity_selfie_path' => null,
            'identity_mykad_path' => null,
        ]);

        $landlord->notify(new IdentityVerificationStatusNotification('verified'));

        Log::info('URHP Admin approved manual e-KYC and purged private evidence', [
            'admin_id' => Auth::id(),
            'landlord_id' => $landlord->id,
        ]);

        return back()->with('status', "Landlord {$landlord->name} has been verified via manual review. All verification photos have been permanently deleted.");
    }

    /**
     * Reject a landlord's manual e-KYC request and immediately purge private images.
     */
    public function adminRejectManual(Request $request, User $landlord): RedirectResponse
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $landlord) {
            $landlord = User::lockForUpdate()->findOrFail($landlord->id);
            abort_unless(Auth::user()->role === 'admin' && $landlord->role === 'landlord', 403);
            abort_unless(!$landlord->isIdentityVerified() && $landlord->verification_status === 'pending_manual_review', 409);
            return $this->adminRejectManualLocked($request, $landlord);
        });
    }

    private function adminRejectManualLocked(Request $request, User $landlord): RedirectResponse
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $evidence = clone $landlord;
        \Illuminate\Support\Facades\DB::afterCommit(fn () => $this->purgeManualReviewFiles($evidence));

        $landlord->update([
            'is_identity_verified' => false,
            'identity_verified_at' => null,
            'verification_status' => 'rejected',
            'identity_selfie_path' => null,
            'identity_mykad_path' => null,
        ]);

        $landlord->notify(new IdentityVerificationStatusNotification('rejected', $request->input('reason')));

        Log::info('URHP Admin rejected manual e-KYC and purged private evidence', [
            'admin_id' => Auth::id(),
            'landlord_id' => $landlord->id,
            'reason' => $request->input('reason'),
        ]);

        return back()->with('status', "Manual verification for {$landlord->name} was rejected and all verification photos have been permanently deleted.");
    }

    /**
     * Reset and clear e-KYC verification records in the database for testing and QA verification.
     */
    public function resetForTesting(Request $request)
    {
        if (app()->environment('production')) {
            abort(404);
        }

        /** @var User $user */
        $user = Auth::user();

        $this->purgeManualReviewFiles($user);

        $user->update([
            'is_identity_verified' => false,
            'identity_verified_at' => null,
            'identity_score' => null,
            'verification_status' => 'unverified',
            'verification_method' => null,
            'mykad_name' => null,
            'mykad_number' => null,
            'identity_selfie_path' => null,
            'identity_mykad_path' => null,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'e-KYC verification status has been successfully reset in the database for testing.',
            ]);
        }

        return redirect()->route('landlord.ekyc')->with('status', 'e-KYC verification status has been reset in the database. You can now test with another document or photo.');
    }

    /**
     * Compare registered account name with OCR-extracted MyKad name using meaningful token matching.
     */
    protected function namesMatch(string $accountName, string $mykadName): bool
    {
        $accountTokens = $this->extractNameTokens($accountName);
        $mykadTokens = $this->extractNameTokens($mykadName);

        if ($accountTokens === [] || $mykadTokens === []) {
            return false;
        }

        foreach ($accountTokens as $accToken) {
            foreach ($mykadTokens as $icToken) {
                if ($accToken === $icToken) {
                    return true;
                }

                similar_text($accToken, $icToken, $percent);
                if (strlen($accToken) >= 4 && strlen($icToken) >= 4 && $percent >= 85.0) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Extract significant uppercase alphabetic name tokens, excluding common Malaysian connectors/prefixes.
     *
     * @return array<int, string>
     */
    protected function extractNameTokens(string $name): array
    {
        $cleaned = preg_replace('/[^A-Z\s]/', ' ', strtoupper($name)) ?? '';
        $words = preg_split('/\s+/', trim($cleaned)) ?: [];

        $ignored = [
            'BIN', 'BINTI', 'BT', 'BTE', 'AL', 'AP', 'MD', 'MOHD', 'MOHAMAD', 'MOHAMMAD',
            'MUHAMMAD', 'MUHD', 'ABD', 'ABDUL', 'SITI', 'NUR', 'NOR', 'WAN', 'NIK',
            'SYED', 'SHARIFAH', 'TUAN', 'CHE', 'ENGKU', 'TENGKU', 'RAJA',
        ];

        $meaningful = array_values(array_filter(
            $words,
            fn (string $word) => strlen($word) >= 3 && !in_array($word, $ignored, true)
        ));

        if ($meaningful !== []) {
            return $meaningful;
        }

        return array_values(array_filter($words, fn (string $word) => strlen($word) >= 2));
    }

    /**
     * Permanently delete private manual-review evidence files from disk.
     */
    protected function purgeManualReviewFiles(User $user): void
    {
        if ($user->identity_selfie_path && Storage::disk('local')->exists($user->identity_selfie_path)) {
            Storage::disk('local')->delete($user->identity_selfie_path);
        }
        if ($user->identity_mykad_path && Storage::disk('local')->exists($user->identity_mykad_path)) {
            Storage::disk('local')->delete($user->identity_mykad_path);
        }
    }
}
