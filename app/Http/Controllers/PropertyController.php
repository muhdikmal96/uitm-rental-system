<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    /**
     * Paparan Dashboard Landlord (Borang + Senarai + Statistik + Bilik & Pelajar)
     */
    public function index()
    {
        $userId = Auth::id();

        // 1. Ambil rumah berserta senarai bilik, penyewa bilik dan maklumat pelajar
        $properties = Property::with(['rooms.tenants.student', 'allTenants'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $stats = [
            'total' => $properties->count(),
            'approved' => $properties->where('status', 'verified')->count(),
            'pending' => $properties->where('status', 'pending')->count(),
        ];

        // 2. Ambil senarai pelajar berdaftar untuk pilihan dropdown assign bilik
        $students = User::where('role', 'student')->orderBy('name')->get();

        return view('landlord.properties', compact('properties', 'stats', 'students'));
    }

    /**
     * Simpan Permohonan Rumah Sewa Baharu
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'monthly_rent' => 'required|numeric|min:1',
            'distance_km' => 'required|numeric|min:0',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'room_count' => 'required|integer|min:1',
            'furnishing' => 'required|string|in:Fully Furnished,Partially Furnished,Unfurnished',
            'verification_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'property_images' => 'required|array|min:1|max:10',
            'property_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'property_video' => 'nullable|file|mimes:mp4,mov,webm|max:25600',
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

        Property::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'address' => $validated['address'],
            'monthly_rent' => $validated['monthly_rent'],
            'distance_km' => $validated['distance_km'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'room_count' => $validated['room_count'],
            'furnishing' => $validated['furnishing'],
            'verification_document' => $docPath,
            'property_image' => $uploadedImages[0] ?? null, // Gambar pertama sebagai cover thumbnail
            'property_images' => $uploadedImages,           // Galeri penuh
            'property_video' => $videoPath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Rental house submitted successfully for UPNR verification.');
    }

    /**
     * Display verified properties for students with optional search filters.
     */
    public function directory(Request $request)
    {
        // Eager load landlord, rooms, and room tenants
        $query = Property::with(['landlord', 'rooms.tenants'])->where('status', 'verified');

        // Filter by search keyword (title or address)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by maximum monthly budget
        if ($request->filled('max_budget')) {
            $query->where('monthly_rent', '<=', $request->max_budget);
        }

        // Filter by maximum distance to campus
        if ($request->filled('max_distance')) {
            $query->where('distance_km', '<=', $request->max_distance);
        }

        // Filter by furnishing condition
        if ($request->filled('furnishing')) {
            $query->where('furnishing', $request->furnishing);
        }

        $properties = $query->latest()->paginate(9);

        return view('student.directory', compact('properties'));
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

        $property = Property::findOrFail($id);
        $property->update(['status' => 'verified']);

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

        $property = Property::findOrFail($id);
        $property->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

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
