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
     * Landlord Dashboard View (Listings + Statistics + Room & Tenant Management)
     */
    public function index()
    {
        $userId = Auth::id();

        // 1. Fetch properties along with rooms, room tenants, student details, rent records, and rental applications
        $properties = Property::with([
            'rooms.tenants.student',
            'allTenants.student',
            'allTenants.room',
            'allTenants.rentRecords',
            'rentalApplications.student',
            'rentalApplications.room'
        ])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $stats = [
            'total' => $properties->count(),
            'approved' => $properties->where('status', 'verified')->count(),
            'pending' => $properties->where('status', 'pending')->count(),
            'rejected' => $properties->where('status', 'rejected')->count(),
            'total_tenants' => $properties->sum(fn($p) => $p->allTenants->count()),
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

        // Selectable billing months for the landlord rent checklist (past 5 months + current + next 2 months)
        $billingMonths = collect();
        for ($i = -5; $i <= 2; $i++) {
            $date = now()->addMonths($i);
            $billingMonths->put($date->format('Y-m'), $date->format('F Y'));
        }

        return view('landlord.properties', compact('properties', 'stats', 'students', 'pendingApplications', 'currentMonth', 'billingMonths'));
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
            'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'property_images' => 'required|array|min:1|max:10',
            'property_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'property_video' => 'nullable|file|mimes:mp4,mov,webm|max:25600',
            'house_rules' => 'nullable|string|max:3000',
            'deposit_amount' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_holder' => 'nullable|string|max:150',
            'duitnow_qr' => 'nullable|image|max:3072',
        ], [
            'property_images.required' => 'Please upload at least one property photo.',
            'property_images.max' => 'You can upload a maximum of 10 property photos.',
        ]);

        // Upload Ownership Document
        $docPath = $request->file('verification_document')->store('verification_documents', 'public');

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
            $duitnowQrPath = $request->file('duitnow_qr')->store('properties/qr', 'public');
            \App\Services\ImageService::autoCropQrCode(storage_path('app/public/' . $duitnowQrPath));
        } elseif ($request->filled('existing_duitnow_qr')) {
            $duitnowQrPath = $request->input('existing_duitnow_qr');
        }

        Property::create([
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
            'amenities' => $request->input('amenities', []),
            'verification_document' => $docPath,
            'property_image' => $uploadedImages[0] ?? null, // First image as cover thumbnail
            'property_images' => $uploadedImages,           // Full photo gallery
            'property_video' => $videoPath,
            'house_rules' => $request->input('house_rules'),
            'deposit_amount' => $request->filled('deposit_amount') ? (float) $request->input('deposit_amount') : null,
            'bank_name' => $request->input('bank_name'),
            'bank_account_number' => $request->input('bank_account_number'),
            'bank_account_holder' => $request->input('bank_account_holder'),
            'duitnow_qr' => $duitnowQrPath,
            'status' => 'pending',
        ]);

        return redirect()->route('landlord.properties')->with('success', 'Rental house submitted successfully for UPNR verification.');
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
            'verification_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'property_images' => 'nullable|array|max:10',
            'property_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'property_video' => 'nullable|file|mimes:mp4,mov,webm|max:25600',
            'house_rules' => 'nullable|string|max:3000',
            'deposit_amount' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_holder' => 'nullable|string|max:150',
            'duitnow_qr' => 'nullable|image|max:3072',
        ]);

        $updateData = [
            'title' => $validated['title'],
            'address' => $validated['address'],
            'monthly_rent' => $validated['monthly_rent'],
            'distance_km' => $validated['distance_km'],
            'latitude' => $validated['latitude'] ?? $property->latitude,
            'longitude' => $validated['longitude'] ?? $property->longitude,
            'room_count' => $validated['room_count'],
            'gender_preference' => $request->input('gender_preference', 'Any / Mixed'),
            'furnishing' => $validated['furnishing'],
            'amenities' => $request->input('amenities', []),
            'house_rules' => $request->input('house_rules'),
            'deposit_amount' => $request->filled('deposit_amount') ? (float) $request->input('deposit_amount') : null,
            'bank_name' => $request->input('bank_name'),
            'bank_account_number' => $request->input('bank_account_number'),
            'bank_account_holder' => $request->input('bank_account_holder'),
        ];

        // Handle re-upload of ownership document if provided
        if ($request->hasFile('verification_document')) {
            $updateData['verification_document'] = $request->file('verification_document')->store('verification_documents', 'public');
            // Reset to pending for UPNR re-verification if rejected
            if ($property->status === 'rejected') {
                $updateData['status'] = 'pending';
                $updateData['rejection_reason'] = null;
            }
        }

        // Handle addition or replacement of photos
        if ($request->hasFile('property_images')) {
            $uploadedImages = [];
            foreach ($request->file('property_images') as $file) {
                $uploadedImages[] = $file->store('properties/images', 'public');
            }
            $updateData['property_images'] = $uploadedImages;
            $updateData['property_image'] = $uploadedImages[0] ?? null;
        }

        // Handle new video tour
        if ($request->hasFile('property_video')) {
            $updateData['property_video'] = $request->file('property_video')->store('properties/videos', 'public');
        }

        // Handle DuitNow QR
        if ($request->hasFile('duitnow_qr')) {
            $updateData['duitnow_qr'] = $request->file('duitnow_qr')->store('properties/qr', 'public');
            \App\Services\ImageService::autoCropQrCode(storage_path('app/public/' . $updateData['duitnow_qr']));
        }

        $property->update($updateData);

        return redirect()->route('landlord.properties')->with('success', 'Property listing updated successfully.');
    }

    /**
     * Delete an existing property listing (UC008).
     */
    public function destroy($id)
    {
        $property = Property::with('allTenants')->findOrFail($id);

        if (Auth::user()->role !== 'admin' && (int)$property->user_id !== (int)Auth::id()) {
            abort(403, 'Unauthorized action: You do not have ownership permission to delete this property listing.');
        }

        // Prevent deletion if active tenants exist
        if ($property->allTenants()->count() > 0) {
            return back()->with('error', 'Cannot delete listing: There are active student tenants residing in this property. Please checkout or reassign tenants first.');
        }

        // Remove related rooms and applications
        RentalApplication::whereHas('room', fn($q) => $q->where('property_id', $property->id))->delete();
        $property->rooms()->delete();
        $property->delete();

        return redirect()->route('landlord.properties')->with('success', 'Property listing deleted successfully.');
    }

    /**
     * Display verified properties for students with optional search filters.
     */
    public function directory(Request $request)
    {
        // Eager load landlord, rooms, and room tenants
        $query = Property::with(['landlord', 'rooms.tenants', 'allTenants.student'])->where('status', 'verified');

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

        // Filter by search keyword (title or address)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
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

        // Sorting options: nearest to campus, lowest room price first, most vacancies
        switch ($request->input('sort')) {
            case 'nearest':
                $query->orderBy('distance_km', 'asc');
                break;
            case 'lowest_price':
                $query->orderByRaw('(monthly_rent / GREATEST(1, COALESCE((SELECT SUM(capacity) FROM property_rooms WHERE property_id = properties.id AND capacity > 0), properties.room_count * 2))) ASC');
                break;
            case 'most_vacancies':
                $query->orderByRaw('(COALESCE((SELECT SUM(GREATEST(0, pr.capacity - (SELECT COUNT(*) FROM room_tenants rt WHERE rt.property_room_id = pr.id))) FROM property_rooms pr WHERE pr.property_id = properties.id AND pr.is_private = false), 0)) DESC');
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
     * Display pending and verified properties for UPNR Admin verification.
     */
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action. UPNR Admin access only.');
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

        $noticeBody = "⚠️ [UPNR Verification Notice]\n"
            . "Listing: {$property->title}\n"
            . "Status: REJECTED\n"
            . "Reason: {$request->rejection_reason}\n\n"
            . "Please re-upload a clear utility bill / proof of ownership or contact UPNR for further clarification.";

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
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('address', 'like', "%{$searchTerm}%");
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
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone_number', 'like', "%{$searchTerm}%");
            });
        }

        $landlords = $query->paginate(10)->withQueryString();

        return view('admin.landlords', compact('landlords'));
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

        if ($property->verification_document && Storage::disk('public')->exists($property->verification_document)) {
            Storage::disk('public')->delete($property->verification_document);
        }

        $docPath = $request->file('verification_document')->store('verification_documents', 'public');

        $property->update([
            'verification_document' => $docPath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', "Listing '{$property->title}' has been re-submitted with new proof of ownership and is now back in the UPNR verification queue.");
    }
}
