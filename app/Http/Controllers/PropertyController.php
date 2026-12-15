<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\User;
use App\Notifications\PropertyVerificationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    /**
     * Lightweight endpoint for student directory live-check polling.
     * Returns rendered HTML for newly verified listings so the grid can prepend them seamlessly.
     */
    public function liveCheck(Request $request)
    {
        $sinceTs = (int) $request->query('since_ts', time());
        $since = \Carbon\Carbon::createFromTimestamp($sinceTs);
        $page = max(1, (int) $request->query('page', 1));
        $sort = (string) $request->query('sort', '');

        // Only auto-prepend on page 1 with default (latest) sorting
        if ($page > 1 || ($sort !== '' && $sort !== 'latest')) {
            return response()->json([
                'new_count' => 0,
                'cards_html' => [],
                'latest_ts' => time(),
            ]);
        }

        $excludeIds = collect(explode(',', (string) $request->query('exclude_ids', '')))
            ->filter(fn($id) => is_numeric($id))
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();

        ['query' => $query] = $this->buildDirectoryQuery($request);

        $newProperties = $query
            ->where('updated_at', '>', $since)
            ->when(!empty($excludeIds), fn($q) => $q->whereNotIn('id', $excludeIds))
            ->latest()
            ->take(9)
            ->get();

        $cardsHtml = $newProperties->map(function (Property $property) {
            return view('student.partials.property-card', [
                'property' => $property,
                'loopIndex' => 0,
                'isLiveInserted' => true,
            ])->render();
        })->values()->all();

        return response()->json([
            'new_count' => $newProperties->count(),
            'cards_html' => $cardsHtml,
            'latest_ts' => time(),
        ]);
    }

    /**
     * Lightweight endpoint for Admin Verification Queue live-check polling.
     */
    public function adminLiveCheck(Request $request)
    {
        $sinceTs = (int) $request->query('since_ts', time());
        $since = \Carbon\Carbon::createFromTimestamp($sinceTs);

        $newCount = Property::where('status', 'pending')
            ->where('updated_at', '>', $since)
            ->count();

        return response()->json([
            'new_count' => $newCount,
        ]);
    }

    /**
     * Landlord Dashboard View (Listings + Statistics + Room & Tenant Management)
     */
    public function index()
    {
        $userId = Auth::id();

        // Lazily expire stale applications for this landlord's properties before rendering
        RentalApplication::expireStale(landlordId: $userId);

        // 1. Fetch properties along with rooms, room tenants, student details, and rental applications
        $properties = Property::with([
            'rooms' => fn ($q) => $q->withCount([
                'tenants',
                'applications',
                'lifestyleProfiles',
            ]),
            'rooms.activeTenants.student',
            'rooms.tenants',
            'rooms.applications',
            'activeTenants.student',
            'activeTenants.room',
            'rentalApplications.student',
            'rentalApplications.room'
        ])
            ->where('user_id', $userId)
            ->orderByRaw('CASE WHEN archived_at IS NULL THEN 0 ELSE 1 END ASC')
            ->latest()
            ->get();

        $stats = [
            'total' => $properties->count(),
            'approved' => $properties->filter(fn($p) => $p->status === 'verified' && !$p->isArchived())->count(),
            'pending' => $properties->filter(fn($p) => $p->status === 'pending' && !$p->isArchived())->count(),
            'rejected' => $properties->filter(fn($p) => $p->status === 'rejected' && !$p->isArchived())->count(),
            'archived' => $properties->filter(fn($p) => $p->isArchived())->count(),
            'total_tenants' => $properties->sum(fn($p) => $p->activeTenants->count()),
        ];

        // 2. Fetch active room tenancy applications for this landlord (pending, contract offered, awaiting deposit, deposit submitted)
        $pendingApplications = RentalApplication::with(['student', 'room.property'])
            ->whereHas('room.property', fn($q) => $q->where('user_id', $userId))
            ->whereIn('status', ['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted'])
            ->latest()
            ->get();

        return view('landlord.properties', compact('properties', 'stats', 'pendingApplications'));
    }

    /**
     * Display all incoming and historical rental applications for the authenticated landlord.
     */
    public function applications()
    {
        $userId = Auth::id();
        RentalApplication::expireStale(landlordId: $userId);

        $applications = RentalApplication::with(['student', 'room.property'])
            ->whereHas('room.property', fn($q) => $q->where('user_id', $userId))
            ->latest()
            ->get();

        return view('landlord.applications', compact('applications'));
    }

    /**
     * Show the form for registering a new rental property.
     */
    public function create()
    {
        if (Auth::user()->role === 'landlord' && !Auth::user()->isIdentityVerified()) {
            return redirect()->route('landlord.ekyc')
                ->with('info', 'Please complete your one-time Biometric Identity Verification (e-KYC) before listing a rental accommodation.');
        }

        // Fetch landlord's most recent listing with bank details to auto-prefill subsequent registrations
        $savedBankDetails = Property::where('user_id', Auth::id())
            ->whereNotNull('bank_account_number')
            ->where('bank_account_number', '!=', '')
            ->latest()
            ->first();

        return view('landlord.create', compact('savedBankDetails'));
    }

    /**
     * Store a newly created rental property in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role === 'landlord' && !Auth::user()->isIdentityVerified()) {
            return redirect()->route('landlord.ekyc')
                ->with('error', 'You must verify your identity via e-KYC before submitting a rental listing.');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'monthly_rent' => 'required|numeric|decimal:0,2|min:1|max:99999999.99',
            'distance_km' => 'required|numeric|min:0',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'room_count' => 'required|integer|min:1',
            'gender_preference' => 'nullable|string|in:Any / Mixed,Male Only,Female Only',
            'furnishing' => 'required|string|in:Fully Furnished,Partially Furnished,Unfurnished',
            'custom_amenities' => 'nullable|string|max:255',
            'authorized_listing' => 'required|accepted',
            'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'property_images' => 'required|array|min:1|max:10',
            'property_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'property_video' => 'nullable|file|mimes:mp4,mov,webm|max:25600',
            'house_rules' => 'nullable|string|max:3000',
            'deposit_amount' => 'nullable|numeric|decimal:0,2|min:0|max:99999999.99',
            'allowed_tenancy_durations' => 'required|array|min:1',
            'allowed_tenancy_durations.*' => 'integer|in:3,4,6,12',
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => ['required', 'string', 'max:30', 'regex:/^[0-9\-\s]{6,30}$/'],
            'bank_account_holder' => ['required', 'string', 'max:150', "regex:/^[A-Za-z\s@'.\-\/]+$/"],
            'duitnow_qr' => 'nullable|image|max:3072',
        ], [
            'property_images.required' => 'Please upload at least one property photo.',
            'property_images.max' => 'You can upload a maximum of 10 property photos.',
        ]);

        // Keep the utility bill in private storage.
        $docPath = $request->file('verification_document')->store('private/verification_documents', private_storage_disk());
        abort_unless($docPath, 503, 'The bill could not be stored. Please retry.');

        // Upload Multiple Property Photos
        $uploadedImages = [];
        if ($request->hasFile('property_images')) {
            foreach ($request->file('property_images') as $file) {
                $uploadedImages[] = $file->store('properties/images', 'public');
            }
        }

        // Upload Video Tour
        $videoPath = null;
        if ($request->hasFile('property_video')) {
            $videoPath = $request->file('property_video')->store('properties/videos', 'public');
        }

        // Upload or reuse DuitNow QR
        $duitnowQrPath = null;
        if ($request->hasFile('duitnow_qr')) {
            $qrFile = $request->file('duitnow_qr');
            \App\Services\ImageService::autoCropQrCode($qrFile->getRealPath());
            $duitnowQrPath = $qrFile->store('properties/qr', 'public');
        } elseif ($request->filled('existing_duitnow_qr')) {
            $candidateQr = (string) $request->input('existing_duitnow_qr');
            $ownsQr = Property::where('user_id', Auth::id())
                ->where('duitnow_qr', $candidateQr)
                ->exists();
            if ($ownsQr) {
                $duitnowQrPath = $candidateQr;
            }
        }

        $amenities = $request->input('amenities', []);
        if ($request->filled('custom_amenities')) {
            $customItems = array_filter(array_map('trim', explode(',', $request->input('custom_amenities'))));
            $amenities = array_values(array_unique(array_merge($amenities, $customItems)));
        }

        $allowedDurations = array_values(array_unique(array_map('intval', $request->input('allowed_tenancy_durations', [6, 12]))));
        sort($allowedDurations);
        if (empty($allowedDurations)) {
            $allowedDurations = [6, 12];
        }

        $property = Property::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'address' => $validated['address'],
            'monthly_rent' => $validated['monthly_rent'],
            'distance_km' => $validated['distance_km'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'room_count' => $validated['room_count'],
            'gender_preference' => $request->input('gender_preference', 'Any / Mixed'),
            'furnishing' => $validated['furnishing'],
            'amenities' => $amenities,
            'verification_document' => $docPath,
            'authorized_at' => now(),
            'property_image' => $uploadedImages[0] ?? null, // First image as cover thumbnail
            'property_images' => $uploadedImages,           // Full photo gallery
            'property_video' => $videoPath,
            'house_rules' => $request->input('house_rules'),
            'deposit_amount' => $request->filled('deposit_amount') ? (float) $request->input('deposit_amount') : null,
            'allowed_tenancy_durations' => $allowedDurations,
            'bank_name' => $request->input('bank_name'),
            'bank_account_number' => $request->input('bank_account_number'),
            'bank_account_holder' => $request->input('bank_account_holder'),
            'duitnow_qr' => $duitnowQrPath,
            'status' => 'pending',
        ]);

        // Notify landlord of successful submission and alert URHP Admins for review
        $this->notifyPropertySubmitted($property);

        return redirect()->route('landlord.properties')->with('success', 'Rental house submitted successfully for URHP verification.');
    }

    /**
     * Show the form for editing an existing property listing (UC007).
     */
    public function edit($id)
    {
        $property = Property::findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int)$property->user_id !== (int)Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to edit this property listing.');
        }

        return view('landlord.edit_property', compact('property'));
    }

    /**
     * Update an existing property listing (UC007).
     */
    public function update(Request $request, $id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id) {
            Property::lockForUpdate()->findOrFail($id);
            return $this->updateLocked($request, $id);
        });
    }

    private function updateLocked(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int)$property->user_id !== (int)Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to edit this property listing.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'monthly_rent' => 'required|numeric|decimal:0,2|min:1|max:99999999.99',
            'distance_km' => 'required|numeric|min:0',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'room_count' => 'required|integer|min:1',
            'gender_preference' => 'nullable|string|in:Any / Mixed,Male Only,Female Only',
            'furnishing' => 'required|string|in:Fully Furnished,Partially Furnished,Unfurnished',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string',
            'custom_amenities' => 'nullable|string|max:255',
            'verification_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'property_images' => 'nullable|array|max:10',
            'property_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'property_video' => 'nullable|file|mimes:mp4,mov,webm|max:25600',
            'house_rules' => 'nullable|string|max:3000',
            'deposit_amount' => 'nullable|numeric|decimal:0,2|min:0|max:99999999.99',
            'allowed_tenancy_durations' => 'required|array|min:1',
            'allowed_tenancy_durations.*' => 'integer|in:3,4,6,12',
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => ['required', 'string', 'max:30', 'regex:/^[0-9\-\s]{6,30}$/'],
            'bank_account_holder' => ['required', 'string', 'max:150', "regex:/^[A-Za-z\s@'.\-\/]+$/"],
            'duitnow_qr' => 'nullable|image|max:3072',
        ]);

        $amenities = $request->input('amenities', []);
        if ($request->filled('custom_amenities')) {
            $customItems = array_filter(array_map('trim', explode(',', $request->input('custom_amenities'))));
            $amenities = array_values(array_unique(array_merge($amenities, $customItems)));
        }

        $allowedDurations = array_values(array_unique(array_map('intval', $request->input('allowed_tenancy_durations', [6, 12]))));
        sort($allowedDurations);
        if (empty($allowedDurations)) {
            $allowedDurations = [6, 12];
        }

        $requestedGender = $request->input('gender_preference', $property->gender_preference ?? 'Any / Mixed');
        $currentGender = $property->gender_preference ?? 'Any / Mixed';
        if ($property->activeTenants()->exists() && $requestedGender !== $currentGender) {
            return back()
                ->withErrors(['gender_preference' => 'Gender preference is locked and cannot be changed while active tenants are residing in this property.'])
                ->withInput();
        }

        $updateData = [
            'title' => $validated['title'],
            'address' => $validated['address'],
            'monthly_rent' => $validated['monthly_rent'],
            'distance_km' => $validated['distance_km'],
            'latitude' => $validated['latitude'] ?? $property->latitude,
            'longitude' => $validated['longitude'] ?? $property->longitude,
            'room_count' => $validated['room_count'],
            'gender_preference' => $requestedGender,
            'furnishing' => $validated['furnishing'],
            'amenities' => $amenities,
            'house_rules' => $request->input('house_rules'),
            'deposit_amount' => $request->filled('deposit_amount') ? (float) $request->input('deposit_amount') : null,
            'allowed_tenancy_durations' => $allowedDurations,
            'bank_name' => $request->input('bank_name'),
            'bank_account_number' => $request->input('bank_account_number'),
            'bank_account_holder' => $request->input('bank_account_holder'),
        ];

        $wasRejectedAndResubmitted = false;

        $relocated = trim($validated['address']) !== trim($property->address);
        foreach (['latitude', 'longitude'] as $coordinate) {
            if (isset($validated[$coordinate]) && ($property->$coordinate === null
                || round((float) $validated[$coordinate], 6) !== round((float) $property->$coordinate, 6))) {
                $relocated = true;
            }
        }
        if ($relocated || $request->hasFile('verification_document')) {
            abort_unless($property->user_id === Auth::id(), 403);
            if ($property->activeTenants()->exists() || $property->rentalApplications()
                ->whereIn('rental_applications.status', ['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted'])->exists()) {
                return back()->withErrors(['address' => 'Resolve active tenancies and open applications before changing location or evidence.'])->withInput();
            }
            $request->validate([
                'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'authorized_listing' => 'required|accepted',
            ]);
            $updateData['verification_document'] = $request->file('verification_document')->store('private/verification_documents', private_storage_disk());
            abort_unless($updateData['verification_document'], 503, 'The bill could not be stored. Please retry.');
            $updateData['authorized_at'] = now();
            $updateData['status'] = 'pending';
            $updateData['rejection_reason'] = null;
            $wasRejectedAndResubmitted = true;
        }

        // Handle photo reordering, removal, and new uploads
        $newUploadedImages = [];
        if ($request->hasFile('property_images')) {
            foreach ($request->file('property_images') as $file) {
                $newUploadedImages[] = $file->store('properties/images', 'public');
            }
        }

        if ($request->filled('photo_order')) {
            $orderList = json_decode($request->input('photo_order'), true);
            $allowedExisting = is_array($property->property_images) && count($property->property_images) > 0
                ? $property->property_images
                : ($property->property_image ? [$property->property_image] : []);

            if (is_array($orderList)) {
                $finalImages = [];
                foreach ($orderList as $item) {
                    if (($item['type'] ?? '') === 'existing' && in_array($item['path'] ?? '', $allowedExisting, true)) {
                        $finalImages[] = $item['path'];
                    } elseif (($item['type'] ?? '') === 'new' && isset($newUploadedImages[$item['index'] ?? -1])) {
                        $finalImages[] = $newUploadedImages[$item['index']];
                    }
                }
                if (count($finalImages) > 0) {
                    $updateData['property_images'] = array_slice($finalImages, 0, 10);
                    $updateData['property_image'] = $updateData['property_images'][0];
                }
            }
        } elseif (count($newUploadedImages) > 0) {
            $updateData['property_images'] = $newUploadedImages;
            $updateData['property_image'] = $newUploadedImages[0];
        }

        // Handle new video tour
        if ($request->hasFile('property_video')) {
            $updateData['property_video'] = $request->file('property_video')->store('properties/videos', 'public');
        }

        // Handle DuitNow QR
        if ($request->hasFile('duitnow_qr')) {
            $qrFile = $request->file('duitnow_qr');
            \App\Services\ImageService::autoCropQrCode($qrFile->getRealPath());
            $updateData['duitnow_qr'] = $qrFile->store('properties/qr', 'public');
        }

        $property->update($updateData);

        if ($wasRejectedAndResubmitted) {
            $this->notifyPropertySubmitted($property);
        }

        return redirect()->route('landlord.properties')->with('success', 'Property listing updated successfully.');
    }

    /**
     * Delete an existing property listing (UC008).
     */
    /**
     * Landlord/Admin action: Archive listing (withdraw from advertising without deleting historical records).
     */
    public function archive($id)
    {
        $property = Property::findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int)$property->user_id !== (int)Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to archive this property listing.');
        }

        $property->update([
            'archived_at' => now(),
        ]);

        return redirect()->route('landlord.properties')->with('success', "Property '{$property->title}' has been archived. It is now hidden from public search while historical tenancy records remain safe.");
    }

    /**
     * Landlord/Admin action: Restore archived listing.
     */
    public function restore($id)
    {
        $property = Property::findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int)$property->user_id !== (int)Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to restore this property listing.');
        }

        if ($property->landlord && $property->landlord->isSuspended()) {
            return back()->with('error', 'Cannot restore listing: The landlord account is currently suspended by URHP administration.');
        }

        $property->update([
            'archived_at' => null,
        ]);

        return redirect()->route('landlord.properties')->with('success', "Property '{$property->title}' has been restored and unarchived successfully.");
    }

    /**
     * Delete disposable property listing permanently if it has no tenancies or applications,
     * otherwise safely archive it to preserve historical records.
     */
    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int) $property->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to delete this property listing.');
        }

        $outcome = \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
            $lockedProperty = Property::whereKey($id)->lockForUpdate()->firstOrFail();
            $lockedProperty->rooms()->lockForUpdate()->get();

            $hasHistory = $lockedProperty->allTenants()->exists()
                || $lockedProperty->rentalApplications()->exists()
                || $lockedProperty->rooms()->archived()->exists()
                || $lockedProperty->rooms()->whereHas('lifestyleProfiles')->exists();

            if ($hasHistory) {
                if (!$lockedProperty->isArchived()) {
                    $lockedProperty->update(['archived_at' => now()]);
                }
                return [
                    'archived' => true,
                    'title' => $lockedProperty->title,
                ];
            }

            $title = $lockedProperty->title;
            $lockedProperty->rooms()->delete();
            $lockedProperty->delete();

            return [
                'archived' => false,
                'title' => $title,
            ];
        });

        if ($outcome['archived']) {
            return redirect()->route('landlord.properties')
                ->with('success', "Property '{$outcome['title']}' has been archived. It is now hidden from public search while historical tenancy records remain safe.");
        }

        return redirect()->route('landlord.properties')
            ->with('success', "Property '{$outcome['title']}' has been permanently deleted.");
    }

    /**
     * ANSI SQL expression for active room capacity sum (returns NULL when zero active rooms exist).
     */
    private function activeCapacitySql(): string
    {
        return '(SELECT SUM(capacity) FROM property_rooms WHERE property_id = properties.id AND archived_at IS NULL AND capacity > 0)';
    }

    /**
     * Build the base verified student directory query with gender scoping and filters.
     *
     * @return array{query: \Illuminate\Database\Eloquent\Builder, studentGender: string|null}
     */
    protected function buildDirectoryQuery(Request $request): array
    {
        // Eager load landlord, active rooms, and room tenants (Only verified, unarchived listings with active landlords)
        $query = Property::with([
            'landlord',
            'rooms' => fn ($q) => $q->whereNull('archived_at'),
            'rooms.activeTenants',
            'allTenants.student',
        ])
            ->where('status', 'verified')
            ->whereNull('archived_at')
            ->whereHas('landlord', fn($q) => $q->where('status', 'active'));

        // Automatic Gender Restriction Scoping with Dynamic Tenant Locking:
        // - Authenticated students cannot see opposite-gender restricted listings.
        // - 'Any / Mixed' listings with active residents are dynamically locked to that gender.
        // - Completely vacant 'Any / Mixed' listings remain visible to both genders.
        $studentGender = null;
        if (Auth::check()) {
            $user = Auth::user();
            $studentGender = $user->gender;
            if (empty($studentGender)) {
                $studentGender = \App\Models\LifestyleProfile::where('user_id', $user->id)->value('gender');
            }
            if (empty($studentGender)) {
                $studentGender = \App\Http\Controllers\Auth\AuthController::detectGenderFromName($user->name);
            }
        }

        if ($studentGender) {
            $query->forStudentGender($studentGender);
        }

        // Filter by search keyword (case-insensitive across PostgreSQL & MySQL)
        if ($request->filled('search')) {
            $searchPattern = '%' . mb_strtolower(trim($request->search)) . '%';
            $query->where(function ($q) use ($searchPattern) {
                $q->whereRaw('LOWER(title) LIKE ?', [$searchPattern])
                    ->orWhereRaw('LOWER(address) LIKE ?', [$searchPattern]);
            });
        }

        // Filter by maximum room budget per pax (requires active room capacity > 0)
        if ($request->filled('max_budget')) {
            $capSql = $this->activeCapacitySql();
            $query->whereRaw(
                "COALESCE({$capSql}, 0) > 0 AND (monthly_rent / {$capSql}) <= CAST(? AS DECIMAL(10,2))",
                [(float) $request->max_budget]
            );
        }

        // Filter by maximum distance to campus
        if ($request->filled('max_distance')) {
            $query->where('distance_km', '<=', $request->max_distance);
        }

        // Filter by furnishing condition
        if ($request->filled('furnishing')) {
            $query->where('furnishing', $request->furnishing);
        }

        return [
            'query' => $query,
            'studentGender' => $studentGender,
        ];
    }

    /**
     * Display verified properties for students with optional search filters.
     */
    public function directory(Request $request)
    {
        ['query' => $query, 'studentGender' => $studentGender] = $this->buildDirectoryQuery($request);

        // Sorting options: nearest to campus, lowest room price first, most vacancies
        switch ($request->input('sort')) {
            case 'nearest':
                $query->orderBy('distance_km', 'asc');
                break;
            case 'lowest_price':
                $capSql = $this->activeCapacitySql();
                $query->orderByRaw("CASE WHEN COALESCE({$capSql}, 0) > 0 THEN 0 ELSE 1 END ASC")
                    ->orderByRaw("CASE WHEN COALESCE({$capSql}, 0) > 0 THEN (monthly_rent / {$capSql}) ELSE NULL END ASC");
                break;
            case 'most_vacancies':
                $vacExpr = 'pr.capacity - (SELECT COUNT(*) FROM room_tenants rt WHERE rt.property_room_id = pr.id AND rt.status = \'active\')';
                $query->orderByRaw("(COALESCE((SELECT SUM(CASE WHEN ({$vacExpr}) > 0 THEN ({$vacExpr}) ELSE 0 END) FROM property_rooms pr WHERE pr.property_id = properties.id AND pr.archived_at IS NULL AND pr.is_private = false), 0)) DESC");
                break;
            default:
                $query->latest();
                break;
        }

        $properties = $query->paginate(9)->withQueryString();

        $activeTenancy = Auth::check() ? Auth::user()->roomTenant?->load(['room', 'property']) : null;

        return view('student.directory', compact('properties', 'studentGender', 'activeTenancy'));
    }

    /**
     * Display pending and verified properties for URHP Admin verification.
     */
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action. URHP Admin access only.');
        }

        $pendingProperties = Property::with('landlord')->where('status', 'pending')->latest()->get();
        $verifiedProperties = Property::with('landlord')->where('status', 'verified')->latest()->get();
        $rejectedProperties = Property::with('landlord')->where('status', 'rejected')->latest()->get();

        return view('admin.properties', compact('pendingProperties', 'verifiedProperties', 'rejectedProperties'));
    }

    /**
     * Approve property listing to make it live for students.
     */
    public function approve($id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
            Property::lockForUpdate()->findOrFail($id);
            return $this->approveLocked($id);
        });
    }

    private function approveLocked($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $property = Property::with('landlord')->findOrFail($id);
        abort_unless($property->status === 'pending'
            && request('review_token') === $property->reviewToken(), 409, 'Reload the current submission.');
        $disk = Storage::disk(private_storage_disk());
        if (!$property->verification_document || !$property->authorized_at || !$property->landlord?->isIdentityVerified()
            || !$disk->exists($property->verification_document) || $disk->size($property->verification_document) < 1) {
            return back()->with('error', 'Identity, a utility bill and the authority declaration are required. Request a corrected submission.');
        }
        $property->update(['status' => 'verified']);

        if ($property->landlord) {
            try {
                $property->landlord->notify(new PropertyVerificationNotification($property, 'verified'));
            } catch (\Throwable $e) {
                Log::warning('Property verification notify error: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', "Property '{$property->title}' approved successfully and is now LIVE!");
    }

    /**
     * Reject property listing with a stated reason and notify landlord via chat.
     */
    public function reject(Request $request, $id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id) {
            Property::lockForUpdate()->findOrFail($id);
            return $this->rejectLocked($request, $id);
        });
    }

    private function rejectLocked(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $property = Property::with('landlord')->findOrFail($id);
        abort_unless($property->status === 'pending'
            && request('review_token') === $property->reviewToken(), 409, 'Reload the current submission.');
        $property->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        if ($property->landlord) {
            try {
                $property->landlord->notify(new PropertyVerificationNotification($property, 'rejected', $request->rejection_reason));
            } catch (\Throwable $e) {
                Log::warning('Property rejection notify error: ' . $e->getMessage());
            }
        }

        $adminId = Auth::id();
        $landlordId = $property->user_id;

        $conversation = Conversation::where(function ($q) use ($adminId, $landlordId) {
            $q->where('sender_id', $adminId)->where('receiver_id', $landlordId);
        })->orWhere(function ($q) use ($adminId, $landlordId) {
            $q->where('sender_id', $landlordId)->where('receiver_id', $adminId);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'sender_id' => $adminId,
                'receiver_id' => $landlordId,
            ]);
        }

        $noticeBody = "⚠️ [URHP Verification Notice]\n"
            . "Listing: {$property->title}\n"
            . "Status: REJECTED\n"
            . "Reason: {$request->rejection_reason}\n\n"
            . "Please upload a recent electricity or water bill showing the listing address and issue date, or contact URHP for clarification.";

        Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $adminId,
            'body' => $noticeBody,
        ]);

        $conversation->touch();

        return redirect()->back()->with('success', "Property '{$property->title}' rejected. Reason recorded and sent to landlord's inbox.");
    }

    /**
     * Display all properties (verified, pending, rejected) with search and filters for Admin.
     */
    public function adminAllProperties(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $query = Property::with(['landlord', 'rooms.activeTenants.student:id,name'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $searchPattern = '%' . mb_strtolower(trim($request->search)) . '%';
            $query->where(function ($q) use ($searchPattern) {
                $q->whereRaw('LOWER(title) LIKE ?', [$searchPattern])
                    ->orWhereRaw('LOWER(address) LIKE ?', [$searchPattern])
                    ->orWhereHas('landlord', function ($lq) use ($searchPattern) {
                        $lq->whereRaw('LOWER(name) LIKE ?', [$searchPattern]);
                    });
            });
        }

        $properties = $query->paginate(12)->withQueryString();

        return view('admin.all-properties', compact('properties'));
    }

    /**
     * Display all registered landlords and their property portfolios for Admin.
     */
    public function adminLandlords(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $query = User::where('role', 'landlord')->with('properties')->latest();

        if ($request->filled('search')) {
            $searchPattern = '%' . mb_strtolower(trim($request->search)) . '%';
            $query->where(function ($q) use ($searchPattern) {
                $q->whereRaw('LOWER(name) LIKE ?', [$searchPattern])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$searchPattern])
                    ->orWhereRaw('LOWER(phone_number) LIKE ?', [$searchPattern]);
            });
        }

        $landlords = $query->paginate(10)->withQueryString();
        $pendingManualKycCount = User::where('role', 'landlord')
            ->where('verification_status', 'pending_manual_review')
            ->count();

        return view('admin.landlords', compact('landlords', 'pendingManualKycCount'));
    }

    /**
     * Admin action: Suspend a non-compliant or fraudulent landlord account (UC012).
     */
    public function adminSuspendLandlord(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
            'report_id' => 'nullable|exists:landlord_reports,id',
        ]);

        $landlord = User::where('role', 'landlord')->findOrFail($id);

        if ((int)$landlord->id === (int)Auth::id()) {
            return back()->with('error', 'You cannot suspend your own administrative account.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($landlord, $request) {
            $landlord->update([
                'status' => 'suspended',
                'suspension_reason' => $request->reason,
                'suspended_at' => now(),
            ]);

            $reportId = null;
            if ($request->filled('report_id')) {
                $report = \App\Models\LandlordReport::where('landlord_id', $landlord->id)->lockForUpdate()->findOrFail($request->report_id);
                if ($report) {
                    $reportId = $report->id;
                    $previous = $report->status;
                    $report->update([
                        'status' => 'resolved',
                        'resolution_action' => 'landlord_suspended',
                        'resolution_reason' => $request->reason,
                        'assigned_admin_id' => Auth::id(),
                        'reviewed_at' => $report->reviewed_at ?? now(),
                        'resolved_at' => now(),
                    ]);
                    if ($previous !== 'resolved') {
                        $report->reporter?->notify(new \App\Notifications\ReportStatusChanged($report));
                    }
                }
            }

            \App\Models\LandlordAuditLog::create([
                'admin_id' => Auth::id(),
                'landlord_id' => $landlord->id,
                'report_id' => $reportId,
                'action' => 'suspended',
                'reason' => $request->reason,
            ]);
        });

        return back()->with('success', "Landlord '{$landlord->name}' has been suspended successfully. Their listings are now hidden from public search.");
    }

    /**
     * Admin action: Reinstate a suspended landlord account (UC012).
     */
    public function adminReinstateLandlord(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $landlord = User::where('role', 'landlord')->findOrFail($id);

        \Illuminate\Support\Facades\DB::transaction(function () use ($landlord, $request) {
            $landlord->update([
                'status' => 'active',
                'suspension_reason' => null,
                'suspended_at' => null,
            ]);

            \App\Models\LandlordAuditLog::create([
                'admin_id' => Auth::id(),
                'landlord_id' => $landlord->id,
                'action' => 'reinstated',
                'reason' => $request->reason,
            ]);
        });

        return back()->with('success', "Landlord '{$landlord->name}' has been reinstated successfully.");
    }

    /**
     * Landlord resubmits a rejected property with a new utility bill.
     */
    public function resubmit(Request $request, $id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id) {
            Property::lockForUpdate()->findOrFail($id);
            return $this->resubmitLocked($request, $id);
        });
    }

    private function resubmitLocked(Request $request, $id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'authorized_listing' => 'required|accepted',
            'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        abort_unless($property->status === 'rejected', 409);

        $docPath = $request->file('verification_document')->store('private/verification_documents', private_storage_disk());
        abort_unless($docPath, 503, 'The bill could not be stored. Please retry.');

        $property->update([
            'verification_document' => $docPath,
            'authorized_at' => now(),
            'status' => 'pending',
            'rejection_reason' => null,
        ]);

        $this->notifyPropertySubmitted($property);

        return redirect()->back()->with('success', "Listing '{$property->title}' has been resubmitted for verification.");
    }

    /**
     * Send submission confirmation to the landlord and alert all admins for review.
     */
    protected function notifyPropertySubmitted(Property $property): void
    {
        try {
            $property->loadMissing('landlord');
            $property->landlord?->notify(new PropertyVerificationNotification($property, 'submitted'));

            User::where('role', 'admin')->get()->each(function (User $admin) use ($property) {
                $admin->notify(new PropertyVerificationNotification($property, 'pending_review'));
            });
        } catch (\Throwable $e) {
            Log::warning('Property submission notify error: ' . $e->getMessage());
        }
    }

    /**
     * Authenticated, ownership-verified streaming of a property's verification/ownership document.
     */
    public function viewVerificationDocument($id): \Symfony\Component\HttpFoundation\Response
    {
        $property = Property::findOrFail($id);
        $user = Auth::user();

        $isAdmin = strtolower($user->role ?? '') === 'admin';
        $isOwner = (int) $property->user_id === (int) $user->id;
        $isActiveTenant = $property->activeTenants()->where('user_id', $user->id)->exists();

        if (!$isAdmin && !$isOwner && !$isActiveTenant) {
            abort(403, 'Unauthorized access to property verification document.');
        }

        return stream_private_or_legacy_file($property->verification_document);
    }

    /**
     * Admin view: Official printable A4 URHP Monthly Governance Report.
     */
    public function adminGovernanceReport(Request $request)
    {
        if (strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.governance-report', $this->governanceData($request));
    }

    private function governanceData(Request $request): array
    {
        $isAllTime = $request->query('scope') === 'all' || $request->query('month') === 'all';
        $rawMonth = $request->query('month');
        $selectedMonth = is_string($rawMonth) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $rawMonth)
            ? $rawMonth : now('Asia/Kuala_Lumpur')->format('Y-m');
        $startDate = \Carbon\Carbon::createFromFormat('!Y-m', $selectedMonth, 'Asia/Kuala_Lumpur');
        $periodLabel = $isAllTime ? 'All Time (Cumulative)' : $startDate->format('F Y');
        $period = static function ($query, $column = 'created_at') use ($isAllTime, $startDate) {
            return $isAllTime ? $query : $query->where($column, '>=', $startDate)
                ->where($column, '<', $startDate->copy()->addMonth());
        };

        $listings = $period(Property::query());
        $owners = $period(User::where('role', 'landlord'));
        $verifiedPropertiesCount = (clone $listings)->where('status', 'verified')->whereNull('archived_at')->count();
        $pendingPropertiesCount = (clone $listings)->where('status', 'pending')->count();
        $rejectedCount = (clone $listings)->where('status', 'rejected')->count();
        $activeLandlordsCount = (clone $owners)->where('status', 'active')->count();
        $suspendedLandlordsCount = (clone $owners)->where('status', 'suspended')->count();
        $activeTenanciesCount = $period(\App\Models\RoomTenant::active())->count();
        $properties = $listings->with('landlord')->withCount('activeTenants')->latest()->get();
        $reports = $period(\App\Models\LandlordReport::query(), 'submitted_at')
            ->with(['landlord', 'property'])->orderByDesc('submitted_at')->get();
        $incidentReportsCount = $reports->count();

        return compact('isAllTime', 'selectedMonth', 'periodLabel', 'verifiedPropertiesCount',
            'pendingPropertiesCount', 'activeLandlordsCount', 'activeTenanciesCount', 'incidentReportsCount',
            'properties', 'reports', 'rejectedCount', 'suspendedLandlordsCount');
    }

    /**
     * Admin action: Download a styled native Excel (.xlsx) URHP governance report for the selected month.
     */
    public function adminExportExcel(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        if (strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $data = $this->governanceData($request);
        $selectedMonth = $data['isAllTime'] ? 'all' : $data['selectedMonth'];
        $periodLabel = $data['periodLabel'].' | Current status of records created or submitted in this period';
        $properties = $data['properties'];
        $reports = $data['reports'];
        $metrics = [
            'Verified Active Properties' => $data['verifiedPropertiesCount'],
            'Pending Verification Properties' => $data['pendingPropertiesCount'],
            'Rejected Properties' => $data['rejectedCount'],
            'Active Landlords' => $data['activeLandlordsCount'],
            'Active Student Tenancies' => $data['activeTenanciesCount'],
            'Landlord Incident Reports' => $data['incidentReportsCount'],
        ];

        $exporter = new \App\Services\GovernanceExcelExporter();
        $filePath = $exporter->build($periodLabel, $metrics, $properties, $reports);
        $downloadName = "urhp-governance-report-{$selectedMonth}.xlsx";

        return response()->download($filePath, $downloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'X-Content-Type-Options' => 'nosniff',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Admin action: Stream a formula-safe CSV governance summary report for URHP/HEP.
     */
    public function adminExportCsv(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        if (strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $sanitizeCell = static function ($value): string {
            $str = (string) ($value ?? '');
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'" . $str;
            }
            return $str;
        };

        $data = $this->governanceData($request);
        $periodLabel = $data['periodLabel'];
        $properties = $data['properties'];
        $reports = $data['reports'];
        $verifiedCount = $data['verifiedPropertiesCount'];
        $pendingCount = $data['pendingPropertiesCount'];
        $rejectedCount = $data['rejectedCount'];
        $activeLandlordsCount = $data['activeLandlordsCount'];
        $suspendedLandlordsCount = $data['suspendedLandlordsCount'];
        $activeTenanciesCount = $data['activeTenanciesCount'];
        $openReportsCount = $reports->whereIn('status', ['submitted', 'under_review'])->count();
        $closedReportsCount = $reports->whereIn('status', ['resolved', 'dismissed'])->count();
        $filename = 'urhp-governance-report-'.($data['isAllTime'] ? 'all' : $data['selectedMonth']).'.csv';

        return response()->streamDownload(function () use (
            $periodLabel,
            $sanitizeCell,
            $verifiedCount,
            $pendingCount,
            $rejectedCount,
            $activeLandlordsCount,
            $suspendedLandlordsCount,
            $activeTenanciesCount,
            $openReportsCount,
            $closedReportsCount,
            $properties,
            $reports
        ) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel rendering
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['URHP Governance Summary Report', 'Generated At', now()->toDateTimeString()]);
            fputcsv($out, []);
            fputcsv($out, ['Current status of records created or submitted in', $periodLabel]);
            fputcsv($out, ['Metric', 'Count']);
            fputcsv($out, ['Verified Active Properties', $verifiedCount]);
            fputcsv($out, ['Pending Verification Properties', $pendingCount]);
            fputcsv($out, ['Rejected Properties', $rejectedCount]);
            fputcsv($out, ['Active Landlords', $activeLandlordsCount]);
            fputcsv($out, ['Suspended Landlords', $suspendedLandlordsCount]);
            fputcsv($out, ['Active Student Tenancies', $activeTenanciesCount]);
            fputcsv($out, ['Open Incident Reports', $openReportsCount]);
            fputcsv($out, ['Resolved / Dismissed Incident Reports', $closedReportsCount]);

            fputcsv($out, []);
            fputcsv($out, ['--- Properties Breakdown ---']);
            fputcsv($out, ['Property ID', 'Title', 'Address', 'Monthly Rent (RM)', 'Status', 'Archived', 'Landlord Name', 'Landlord Status', 'Active Tenants']);
            foreach ($properties as $prop) {
                fputcsv($out, [
                    $prop->id,
                    $sanitizeCell($prop->title),
                    $sanitizeCell($prop->address),
                    number_format((float) $prop->monthly_rent, 2, '.', ''),
                    $sanitizeCell($prop->status),
                    $prop->archived_at ? 'Yes' : 'No',
                    $sanitizeCell($prop->landlord?->name ?? 'Unknown'),
                    $sanitizeCell($prop->landlord?->status ?? 'Unknown'),
                    $prop->active_tenants_count,
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['--- Landlord Incident Reports ---']);
            fputcsv($out, ['Reference', 'Category', 'Status', 'Landlord Name', 'Property Title', 'Submitted At']);
            foreach ($reports as $rep) {
                fputcsv($out, [
                    $sanitizeCell($rep->reference),
                    $sanitizeCell($rep->category),
                    $sanitizeCell($rep->status),
                    $sanitizeCell($rep->landlord?->name ?? 'Unknown'),
                    $sanitizeCell($rep->property?->title ?? 'N/A'),
                    $rep->submitted_at ? $rep->submitted_at->toDateTimeString() : '',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
