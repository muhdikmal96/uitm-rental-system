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

        return back()
            ->with('open_room_modal', $property->id)
            ->with('success', 'Rooms generated successfully according to house specs.');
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

        return back()
            ->with('open_room_modal', $property->id)
            ->with('success', 'New room added successfully.');
    }

    /**
     * Update an existing room's capacity (1 to 6) or name.
     */
    public function updateRoom(Request $request, PropertyRoom $room)
    {
        $this->authorizePropertyAccess($room->property);

        $validated = $request->validate([
            'capacity'  => 'required|integer|min:1|max:6',
            'room_name' => 'nullable|string|max:100',
        ]);

        $activeCount = $room->activeTenants()->count();
        if ((int) $validated['capacity'] < $activeCount) {
            return back()
                ->with('open_room_modal', $room->property_id)
                ->with('error', "Capacity cannot be lower than current active occupants ({$activeCount}).");
        }

        $updateData = ['capacity' => (int) $validated['capacity']];
        if (!empty($validated['room_name'])) {
            $updateData['room_name'] = trim($validated['room_name']);
        }

        $room->update($updateData);

        return back()
            ->with('open_room_modal', $room->property_id)
            ->with('success', "Room '{$room->room_name}' capacity updated to {$room->capacity} occupants.");
    }

    /**
     * Batch update capacities for multiple rooms in a property.
     */
    public function updateRoomCapacities(Request $request, Property $property)
    {
        $this->authorizePropertyAccess($property);

        $validated = $request->validate([
            'capacities'   => 'required|array|min:1',
            'capacities.*' => 'required|integer|min:1|max:6',
        ]);

        $rooms = $property->rooms()->withCount('activeTenants')->get()->keyBy('id');

        foreach ($validated['capacities'] as $roomId => $newCap) {
            if (!isset($rooms[$roomId])) {
                continue;
            }
            $room = $rooms[$roomId];
            if ((int) $newCap < (int) $room->active_tenants_count) {
                return back()
                    ->with('open_room_modal', $property->id)
                    ->with('error', "'{$room->room_name}' capacity cannot be lower than current active occupants ({$room->active_tenants_count}).");
            }
        }

        DB::transaction(function () use ($validated, $rooms) {
            foreach ($validated['capacities'] as $roomId => $newCap) {
                if (isset($rooms[$roomId]) && (int) $rooms[$roomId]->capacity !== (int) $newCap) {
                    $rooms[$roomId]->update(['capacity' => (int) $newCap]);
                }
            }
        });

        return back()->with('success', 'Room capacities saved successfully.');
    }

    /**
     * Delete an unoccupied room from property inventory.
     */
    public function destroyRoom(PropertyRoom $room)
    {
        $propertyId = $room->property_id;
        $this->authorizePropertyAccess($room->property);

        if ($room->activeTenants()->count() > 0) {
            return back()
                ->with('open_room_modal', $propertyId)
                ->with('error', 'Cannot delete an occupied room. Please conclude active tenancies first.');
        }

        $roomName = $room->room_name;
        $room->delete();

        return back()
            ->with('open_room_modal', $propertyId)
            ->with('success', "Room '{$roomName}' deleted successfully.");
    }

    /**
     * Assign a registered student into a specific room.
     */
    public function assignTenant(Request $request, PropertyRoom $room)
    {
        $this->authorizePropertyAccess($room->property);

        $validated = $request->validate([
            'user_id'    => [
                'required',
                \Illuminate\Validation\Rule::exists('users', 'id')->where(fn($q) => $q->where('role', 'student')),
            ],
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
                ->active()
                ->first();

            if ($existing) {
                return back()->with('open_room_modal', $room->property_id)->with('error', 'This student is already assigned to a room in this house.');
            }

            $lockedRoom = PropertyRoom::lockForUpdate()->find($room->id);
            $activeCount = $lockedRoom->activeTenants()->count();

            // Enforce existing private room exclusivity and capacity
            if ($lockedRoom->is_private && $activeCount > 0) {
                return back()->with('open_room_modal', $room->property_id)->with('error', 'This private room is already occupied.');
            }

            if (!$isPrivate && $activeCount >= $lockedRoom->capacity) {
                return back()->with('open_room_modal', $room->property_id)->with('error', 'This room has already reached its maximum capacity.');
            }

            if ($isPrivate && $activeCount > 0) {
                return back()->with('open_room_modal', $room->property_id)->with('error', 'Cannot set as private room because another student is currently occupying it.');
            }

            // Private occupant takes full room capacity shares (e.g. 2 shares)
            $shareCount = $isPrivate ? $lockedRoom->capacity : 1;

            $roomTenant = RoomTenant::create([
                'property_room_id' => $lockedRoom->id,
                'user_id'          => $validated['user_id'],
                'share_count'      => $shareCount,
            ]);

            if ($isPrivate) {
                $lockedRoom->update(['is_private' => true]);
            }

            // Initialize 6 monthly billing cycles so Rent Tracker / Manual Mark Paid works immediately
            $capacitySum = $property->rooms()->sum('capacity');
            $roomSharePrice = $capacitySum > 0
                ? round(($property->monthly_rent ?? 0) / $capacitySum, 2)
                : round(($property->monthly_rent ?? 0) / max(1, ($property->room_count ?? 1) * 2), 2);
            $monthlyAmount = (int) round($shareCount * $roomSharePrice);
            $leaseStart = now()->startOfMonth();

            for ($i = 0; $i < 6; $i++) {
                \App\Models\MonthlyRentRecord::firstOrCreate(
                    [
                        'room_tenant_id' => $roomTenant->id,
                        'billing_month'  => $leaseStart->copy()->addMonthsNoOverflow($i)->format('Y-m'),
                    ],
                    [
                        'amount' => $monthlyAmount,
                        'status' => 'unpaid',
                    ]
                );
            }

            return back()
                ->with('open_room_modal', $room->property_id)
                ->with('success', 'Student successfully assigned to ' . $lockedRoom->room_name . '.');
        });
    }

    /**
     * Conclude / Checkout a student from room while strictly preserving financial ledger history.
     */
    public function removeTenant(RoomTenant $tenant)
    {
        $propertyId = $tenant->property?->id;
        $this->authorizePropertyAccess($tenant->property);

        $room = $tenant->room;
        
        // Preserve all financial history: transition status to concluded instead of deleting record
        $tenant->concludeTenancy();

        // Release lifestyle profile room assignment
        \App\Models\LifestyleProfile::where('user_id', $tenant->user_id)->update([
            'property_room_id' => null,
        ]);

        // If no active occupants remain in room, reset private status
        if ($room && $room->activeTenants()->count() === 0) {
            $room->update(['is_private' => false]);
        }

        return back()
            ->with('open_room_modal', $propertyId)
            ->with('success', 'Student tenancy concluded successfully. Rent ledger records and receipts preserved.');
    }
}
