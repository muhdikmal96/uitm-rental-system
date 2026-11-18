<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoomManagementController extends Controller
{
    /**
     * Authorize that current user is the property owner or an admin.
     */
    private function authorizePropertyAccess(Property $property): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        if (strtolower($user->role ?? '') !== 'admin' && (int) $property->user_id !== (int) $user->id) {
            abort(403, 'Unauthorized action: You do not have ownership permission for this property.');
        }
    }

    /**
     * Auto-generate rooms based on property room_count.
     */
    public function autoGenerateRooms(Property $property)
    {
        $this->authorizePropertyAccess($property);

        if ($property->rooms()->count() === 0) {
            $count = max(1, (int) $property->room_count);
            for ($i = 1; $i <= $count; $i++) {
                $name = ($i === 1) ? 'Master Bedroom' : "Bedroom {$i}";
                PropertyRoom::create([
                    'property_id' => $property->id,
                    'room_name'   => $name,
                    'capacity'    => 2, // Standard 2 persons per room
                    'is_private'  => false,
                ]);
            }
        }

        return back()->with('success', 'Rooms generated successfully according to house specs.');
    }

    /**
     * Add a custom room manually.
     */
    public function storeRoom(Request $request, Property $property)
    {
        $this->authorizePropertyAccess($property);

        $validated = $request->validate([
            'room_name' => 'required|string|max:100',
            'capacity'  => 'required|integer|min:1|max:6',
        ]);

        $property->rooms()->create([
            'room_name'  => $validated['room_name'],
            'capacity'   => $validated['capacity'],
            'is_private' => false,
        ]);

        return back()->with('success', 'New room added successfully.');
    }

    /**
     * Assign a registered student into a specific room.
     */
    public function assignTenant(Request $request, PropertyRoom $room)
    {
        $this->authorizePropertyAccess($room->property);

        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'is_private' => 'nullable',
        ]);

        $isPrivate = $request->has('is_private');

        return DB::transaction(function () use ($room, $validated, $isPrivate) {
            // Pessimistic lock on parent property to serialize room assignments
            $property = Property::lockForUpdate()->find($room->property_id);
            if (!$property) {
                return back()->with('error', 'Property not found.');
            }

            // Check if student already assigned to this house
            $existing = RoomTenant::whereHas('room', fn($q) => $q->where('property_id', $room->property_id))
                ->where('user_id', $validated['user_id'])
                ->first();

            if ($existing) {
                return back()->with('error', 'This student is already assigned to a room in this house.');
            }

            $lockedRoom = PropertyRoom::lockForUpdate()->find($room->id);

            // Check if room is full
            if (!$isPrivate && $lockedRoom->tenants()->count() >= $lockedRoom->capacity) {
                return back()->with('error', 'This room has already reached its maximum capacity.');
            }

            if ($isPrivate && $lockedRoom->tenants()->count() > 0) {
                return back()->with('error', 'Cannot set as private room because another student is currently occupying it.');
            }

            // Private occupant takes full room capacity shares (e.g. 2 shares)
            $shareCount = $isPrivate ? $lockedRoom->capacity : 1;

            RoomTenant::create([
                'property_room_id' => $lockedRoom->id,
                'user_id'          => $validated['user_id'],
                'share_count'      => $shareCount,
            ]);

            if ($isPrivate) {
                $lockedRoom->update(['is_private' => true]);
            }

            return back()->with('success', 'Student successfully assigned to ' . $lockedRoom->room_name . '.');
        });
    }

    /**
     * Remove / Checkout a student from room (e.g. got college offer).
     */
    public function removeTenant(RoomTenant $tenant)
    {
        $this->authorizePropertyAccess($tenant->property);

        $room = $tenant->room;
        $tenant->delete();

        // If no occupants remain in room, reset private status
        if ($room && $room->tenants()->count() === 0) {
            $room->update(['is_private' => false]);
        }

        return back()->with('success', 'Student removed from tenancy.');
    }
}
