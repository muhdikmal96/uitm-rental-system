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

        // 1. Fetch properties along with rooms, room tenants, student details, rent records, and rental applications
        $properties = Property::with([
            'rooms.activeTenants.student',
            'activeTenants.student',
            'activeTenants.room',
            'activeTenants.rentRecords',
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

        // 3. Fetch registered students list for room assignment dropdown
        $students = User::where('role', 'student')->orderBy('name')->get();
        $currentMonth = now()->format('Y-m');

        // Selectable billing months derived from actual initialized rent records (fallback to current month if none exist)
        $billingMonths = $properties
            ->flatMap(fn($p) => $p->activeTenants)
            ->flatMap(fn($t) => $t->rentRecords)
            ->pluck('billing_month')
            ->unique()
            ->sort()
            ->mapWithKeys(fn($m) => [$m => \Carbon\Carbon::createFromFormat('Y-m', $m)->format('F Y')]);

        if ($billingMonths->isEmpty()) {
            $billingMonths = collect([$currentMonth => now()->format('F Y')]);
        }

        if (!$billingMonths->has($currentMonth)) {
            $currentMonth = $billingMonths->keys()->first();
        }

        return view('landlord.properties', compact('properties', 'stats', 'students', 'pendingApplications', 'currentMonth', 'billingMonths'));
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
            'monthly_rent' => 'required|numeric|min:1',
            'distance_km' => 'required|numeric|min:0',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'room_count' => 'required|integer|min:1',
            'gender_preference' => 'nullable|string|in:Any / Mixed,Male Only,Female Only',
            'furnishing' => 'required|string|in:Fully Furnished,Partially Furnished,Unfurnished',
            'custom_amenities' => 'nullable|string|max:255',
            'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'property_images' => 'required|array|min:1|max:10',
            'property_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'property_video' => 'nullable|file|mimes:mp4,mov,webm|max:25600',
            'house_rules' => 'nullable|string|max:3000',
            'deposit_amount' => 'nullable|numeric|min:0',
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

        // Upload Ownership Document to private storage
        $docPath = $request->file('verification_document')->store('private/verification_documents', private_storage_disk());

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
        $property = Property::findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int)$property->user_id !== (int)Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to edit this property listing.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'monthly_rent' => 'required|numeric|min:1',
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
            'deposit_amount' => 'nullable|numeric|min:0',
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

        // Handle re-upload of ownership document if provided (locked once URHP-verified for non-admins)
        if ($request->hasFile('verification_document') && ($property->status !== 'verified' || Auth::user()->role === 'admin')) {
            $updateData['verification_document'] = $request->file('verification_document')->store('private/verification_documents', private_storage_disk());
            // Reset to pending for URHP re-verification if rejected
            if ($property->status === 'rejected') {
                $updateData['status'] = 'pending';
                $updateData['rejection_reason'] = null;
                $wasRejectedAndResubmitted = true;
            }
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

        $hasHistory = $property->allTenants()->exists() || $property->rentalApplications()->exists();

        if ($hasHistory) {
            return $this->archive($id);
        }

        $title = $property->title;
        $property->rooms()->delete();
        $property->delete();

        return redirect()->route('landlord.properties')
            ->with('success', "Property '{$title}' has been permanently deleted.");
    }

    /**
     * Build the base verified student directory query with gender scoping and filters.
     *
     * @return array{query: \Illuminate\Database\Eloquent\Builder, studentGender: string|null}
     */
    protected function buildDirectoryQuery(Request $request): array
    {
        // Eager load landlord, rooms, and room tenants (Only verified, unarchived listings with active landlords)
        $query = Property::with(['landlord', 'rooms.tenants', 'allTenants.student'])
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

        // Filter by maximum room budget per pax (against individual room rent / share cost)
        if ($request->filled('max_budget')) {
            $query->whereRaw(
                '(monthly_rent / GREATEST(1, COALESCE((SELECT SUM(capacity) FROM property_rooms WHERE property_id = properties.id AND capacity > 0), properties.room_count * 2))) <= ?',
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
                $query->orderByRaw('(monthly_rent / GREATEST(1, COALESCE((SELECT SUM(capacity) FROM property_rooms WHERE property_id = properties.id AND capacity > 0), properties.room_count * 2))) ASC');
                break;
            case 'most_vacancies':
                $query->orderByRaw('(COALESCE((SELECT SUM(GREATEST(0, pr.capacity - (SELECT COUNT(*) FROM room_tenants rt WHERE rt.property_room_id = pr.id AND rt.status = \'active\'))) FROM property_rooms pr WHERE pr.property_id = properties.id AND pr.is_private = false), 0)) DESC');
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
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $property = Property::with('landlord')->findOrFail($id);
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
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $property = Property::with('landlord')->findOrFail($id);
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
            . "Please re-upload a clear utility bill / proof of ownership or contact URHP for further clarification.";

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

        $query = Property::with('landlord')->latest();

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
                $report = \App\Models\LandlordReport::where('landlord_id', $landlord->id)->find($request->report_id);
                if ($report) {
                    $reportId = $report->id;
                    $report->update([
                        'status' => 'resolved',
                        'resolution_action' => 'landlord_suspended',
                        'resolution_reason' => $request->reason,
                        'assigned_admin_id' => Auth::id(),
                        'resolved_at' => now(),
                    ]);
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
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        delete_private_or_legacy_file($property->verification_document);

        $docPath = $request->file('verification_document')->store('private/verification_documents', private_storage_disk());

        $property->update([
            'verification_document' => $docPath,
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

        $isAllTime = $request->query('scope') === 'all' || $request->query('month') === 'all';
        $rawMonth = (string) $request->query('month', '');
        $selectedMonth = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $rawMonth)
            ? $rawMonth
            : now('Asia/Kuala_Lumpur')->format('Y-m');

        if ($isAllTime) {
            $periodLabel = 'All Time (Cumulative)';
            $verifiedPropertiesCount = Property::where('status', 'verified')->whereNull('archived_at')->count();
            $pendingPropertiesCount = Property::where('status', 'pending')->count();
            $activeLandlordsCount = User::where('role', 'landlord')->where('status', 'active')->count();
            $activeTenanciesCount = \App\Models\RoomTenant::where('status', 'active')->count();
            $incidentReportsCount = \App\Models\LandlordReport::count();

            $properties = Property::with('landlord')->withCount('activeTenants')->orderByDesc('created_at')->get();
            $reports = \App\Models\LandlordReport::with(['landlord', 'property'])->orderByDesc('submitted_at')->get();
        } else {
            $startDate = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth, 'Asia/Kuala_Lumpur')->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
            $periodLabel = $startDate->format('F Y');

            $verifiedPropertiesCount = Property::where('status', 'verified')
                ->whereNull('archived_at')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            $pendingPropertiesCount = Property::where('status', 'pending')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            $activeLandlordsCount = User::where('role', 'landlord')
                ->where('status', 'active')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            $activeTenanciesCount = \App\Models\RoomTenant::where('status', 'active')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            $incidentReportsCount = \App\Models\LandlordReport::whereBetween('submitted_at', [$startDate, $endDate])
                ->count();

            $properties = Property::with('landlord')
                ->withCount('activeTenants')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->orderByDesc('created_at')
                ->get();
            $reports = \App\Models\LandlordReport::with(['landlord', 'property'])
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->orderByDesc('submitted_at')
                ->get();
        }

        return view('admin.governance-report', compact(
            'isAllTime',
            'selectedMonth',
            'periodLabel',
            'verifiedPropertiesCount',
            'pendingPropertiesCount',
            'activeLandlordsCount',
            'activeTenanciesCount',
            'incidentReportsCount',
            'properties',
            'reports'
        ));
    }

    /**
     * Admin action: Download a styled native Excel (.xlsx) URHP governance report for the selected month.
     */
    public function adminExportExcel(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        if (strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $rawMonth = (string) $request->query('month', '');
        $selectedMonth = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $rawMonth)
            ? $rawMonth
            : now('Asia/Kuala_Lumpur')->format('Y-m');

        $startDate = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth, 'Asia/Kuala_Lumpur')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $periodLabel = $startDate->format('F Y');

        $metrics = [
            'Verified Active Properties' => Property::where('status', 'verified')->whereNull('archived_at')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'Pending Verification Properties' => Property::where('status', 'pending')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'Rejected Properties' => Property::where('status', 'rejected')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'Active Landlords' => User::where('role', 'landlord')->where('status', 'active')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'Active Student Tenancies' => \App\Models\RoomTenant::where('status', 'active')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'Landlord Incident Reports' => \App\Models\LandlordReport::whereBetween('submitted_at', [$startDate, $endDate])->count(),
        ];

        $properties = Property::with('landlord')
            ->withCount('activeTenants')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        $reports = \App\Models\LandlordReport::with(['landlord', 'property'])
            ->whereBetween('submitted_at', [$startDate, $endDate])
            ->orderByDesc('submitted_at')
            ->get();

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
    public function adminExportCsv(): \Symfony\Component\HttpFoundation\StreamedResponse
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

        $verifiedCount = Property::where('status', 'verified')->whereNull('archived_at')->count();
        $pendingCount = Property::where('status', 'pending')->count();
        $rejectedCount = Property::where('status', 'rejected')->count();
        $activeLandlordsCount = User::where('role', 'landlord')->where('status', 'active')->count();
        $suspendedLandlordsCount = User::where('role', 'landlord')->where('status', 'suspended')->count();
        $activeTenanciesCount = \App\Models\RoomTenant::where('status', 'active')->count();
        $openReportsCount = \App\Models\LandlordReport::whereIn('status', ['submitted', 'under_review'])->count();
        $closedReportsCount = \App\Models\LandlordReport::whereIn('status', ['resolved', 'dismissed'])->count();

        $properties = Property::with('landlord')->withCount(['activeTenants'])->orderBy('id')->get();
        $reports = \App\Models\LandlordReport::with(['landlord', 'property'])->orderByDesc('submitted_at')->get();

        $filename = 'urhp-governance-report-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use (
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
