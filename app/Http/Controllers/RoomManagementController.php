<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Services\TenancyConclusionService;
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

        DB::transaction(function () use ($property) {
            $lockedProperty = Property::whereKey($property->id)->lockForUpdate()->firstOrFail();

            if ($lockedProperty->rooms()->count() === 0) {
                $count = max(1, (int) $lockedProperty->room_count);
                for ($i = 1; $i <= $count; $i++) {
                    $name = ($i === 1) ? 'Master Bedroom' : "Bedroom {$i}";
                    PropertyRoom::create([
                        'property_id' => $lockedProperty->id,
                        'room_name'   => $name,
                        'capacity'    => 2, // Standard 2 persons per room
                        'is_private'  => false,
                    ]);
                }
            }
        });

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

        DB::transaction(function () use ($property, $validated) {
            $lockedProperty = Property::whereKey($property->id)->lockForUpdate()->firstOrFail();
            $lockedProperty->rooms()->create([
                'room_name'  => $validated['room_name'],
                'capacity'   => $validated['capacity'],
                'is_private' => false,
            ]);
        });

        return back()
            ->with('open_room_modal', $property->id)
            ->with('success', 'New room added successfully.');
    }

    /**
     * Update an existing active room's capacity (1 to 6) or name.
     */
    public function updateRoom(Request $request, PropertyRoom $room)
    {
        $this->authorizePropertyAccess($room->property);

        $validated = $request->validate([
            'capacity'  => 'required|integer|min:1|max:6',
            'room_name' => 'sometimes|required|string|max:100',
        ]);

        $result = DB::transaction(function () use ($room, $validated) {
            Property::whereKey($room->property_id)->lockForUpdate()->firstOrFail();
            $lockedRoom = PropertyRoom::whereKey($room->id)->lockForUpdate()->firstOrFail();

            if ($lockedRoom->isArchived()) {
                return [
                    'type' => 'error',
                    'message' => "Cannot edit '{$lockedRoom->room_name}': Archived rooms are read-only. Restore the room first.",
                ];
            }

            if ((int) $validated['capacity'] !== $lockedRoom->capacity && $lockedRoom->hasPrivateCommitment()) {
                return ['type' => 'error', 'message' => 'Capacity is fixed for a private offer or tenancy.'];
            }
            $activeCount = $lockedRoom->activeTenants()->count();
            if ((int) $validated['capacity'] < $activeCount) {
                return [
                    'type' => 'error',
                    'message' => "Capacity cannot be lower than current active occupants ({$activeCount}).",
                ];
            }

            $updateData = ['capacity' => (int) $validated['capacity']];
            if (isset($validated['room_name'])) {
                $updateData['room_name'] = trim($validated['room_name']);
            }

            $lockedRoom->update($updateData);

            return [
                'type' => 'success',
                'message' => "Room '{$lockedRoom->room_name}' capacity updated to {$lockedRoom->capacity} occupants.",
            ];
        });

        return back()
            ->with('open_room_modal', $room->property_id)
            ->with($result['type'], $result['message']);
    }

    /**
     * Batch update capacities for multiple active rooms in a property.
     */
    public function updateRoomCapacities(Request $request, Property $property)
    {
        $this->authorizePropertyAccess($property);

        $validated = $request->validate([
            'capacities'   => 'required|array|min:1',
            'capacities.*' => 'required|integer|min:1|max:6',
        ]);

        $seenRoomIds = [];
        foreach (array_keys($validated['capacities']) as $rawKey) {
            if (!is_int($rawKey) || $rawKey <= 0 || isset($seenRoomIds[$rawKey])) {
                return back()
                    ->with('open_room_modal', $property->id)
                    ->with('error', 'Invalid or conflicting room identifier supplied in capacity update.');
            }
            $seenRoomIds[$rawKey] = true;
        }

        $result = DB::transaction(function () use ($property, $validated) {
            Property::whereKey($property->id)->lockForUpdate()->firstOrFail();

            $allRooms = $property->rooms()->lockForUpdate()->withCount('activeTenants')->get()->keyBy('id');

            foreach ($validated['capacities'] as $rawId => $newCap) {
                $roomId = (int) $rawId;
                if (!$allRooms->has($roomId)) {
                    return [
                        'type' => 'error',
                        'message' => 'One or more selected rooms no longer exist or do not belong to this property. Please refresh and try again.',
                    ];
                }

                $room = $allRooms->get($roomId);
                if ($room->isArchived()) {
                    return [
                        'type' => 'error',
                        'message' => 'Cannot update capacity for archived rooms. Restore the room first.',
                    ];
                }

                if ((int) $newCap !== $room->capacity && $room->hasPrivateCommitment()) {
                    return ['type' => 'error', 'message' => 'Capacity is fixed for a private offer or tenancy.'];
                }
                if ((int) $newCap < (int) $room->active_tenants_count) {
                    return [
                        'type' => 'error',
                        'message' => "'{$room->room_name}' capacity cannot be lower than current active occupants ({$room->active_tenants_count}).",
                    ];
                }
            }

            foreach ($validated['capacities'] as $rawId => $newCap) {
                $room = $allRooms->get((int) $rawId);
                if ((int) $room->capacity !== (int) $newCap) {
                    $room->update(['capacity' => (int) $newCap]);
                }
            }

            return [
                'type' => 'success',
                'message' => 'Room capacities saved successfully.',
            ];
        });

        if ($result['type'] === 'error') {
            return back()
                ->with('open_room_modal', $property->id)
                ->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    /**
     * Archive an eligible room while strictly preserving all historical records.
     */
    public function archiveRoom(PropertyRoom $room)
    {
        $propertyId = $room->property_id;
        $this->authorizePropertyAccess($room->property);

        $result = DB::transaction(function () use ($room) {
            Property::whereKey($room->property_id)->lockForUpdate()->firstOrFail();
            $lockedRoom = PropertyRoom::whereKey($room->id)->lockForUpdate()->firstOrFail();

            if ($lockedRoom->isArchived()) {
                return ['type' => 'success', 'message' => "Room '{$lockedRoom->room_name}' is already archived."];
            }

            if ($blocker = $lockedRoom->getRemovalBlocker()) {
                return ['type' => 'error', 'message' => $blocker];
            }

            $lockedRoom->update([
                'archived_at' => now(),
                'is_private' => false,
            ]);

            return [
                'type' => 'success',
                'message' => "Room '{$lockedRoom->room_name}' has been archived. Historical tenancy and application records remain preserved.",
            ];
        });

        return back()
            ->with('open_room_modal', $propertyId)
            ->with($result['type'], $result['message']);
    }

    /**
     * Restore an archived room back to active inventory without recreating occupants or reopening applications.
     */
    public function restoreRoom(PropertyRoom $room)
    {
        $propertyId = $room->property_id;
        $this->authorizePropertyAccess($room->property);

        $result = DB::transaction(function () use ($room) {
            Property::whereKey($room->property_id)->lockForUpdate()->firstOrFail();
            $lockedRoom = PropertyRoom::whereKey($room->id)->lockForUpdate()->firstOrFail();

            if ($lockedRoom->isActive()) {
                return ['type' => 'success', 'message' => "Room '{$lockedRoom->room_name}' is already active."];
            }

            $lockedRoom->update(['archived_at' => null]);

            return [
                'type' => 'success',
                'message' => "Room '{$lockedRoom->room_name}' has been restored to active inventory.",
            ];
        });

        return back()
            ->with('open_room_modal', $propertyId)
            ->with($result['type'], $result['message']);
    }

    /**
     * Permanently delete a never-used room with no dependent history.
     * Fails safely if active occupants, unresolved applications, or historical records exist.
     */
    public function destroyRoom(PropertyRoom $room)
    {
        $propertyId = $room->property_id;
        $this->authorizePropertyAccess($room->property);

        $result = DB::transaction(function () use ($room) {
            Property::whereKey($room->property_id)->lockForUpdate()->firstOrFail();
            $lockedRoom = PropertyRoom::whereKey($room->id)->lockForUpdate()->firstOrFail();

            if ($lockedRoom->isArchived()) {
                return [
                    'type' => 'error',
                    'message' => "Cannot permanently delete '{$lockedRoom->room_name}': Archived rooms preserve historical records and cannot be permanently deleted.",
                ];
            }

            if ($blocker = $lockedRoom->getRemovalBlocker()) {
                return ['type' => 'error', 'message' => $blocker];
            }

            if ($lockedRoom->hasDependentHistory()) {
                return [
                    'type' => 'error',
                    'message' => "Cannot permanently delete '{$lockedRoom->room_name}' because it has historical tenancy or application records. Use Archive Room instead.",
                ];
            }

            $roomName = $lockedRoom->room_name;
            $lockedRoom->delete();

            return [
                'type' => 'success',
                'message' => "Room '{$roomName}' deleted permanently.",
            ];
        });

        return back()
            ->with('open_room_modal', $propertyId)
            ->with($result['type'], $result['message']);
    }

    /**
     * Conclude a student tenancy manually while strictly preserving tenancy and historical records.
     */
    public function removeTenant(Request $request, RoomTenant $tenant, TenancyConclusionService $conclusionService)
    {
        $property = $tenant->room?->property;
        if (!$property) {
            abort(404);
        }

        $this->authorizePropertyAccess($property);

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (trim((string) $value) === '') {
                        $fail('Please provide a non-empty reason for ending this tenancy.');
                    }
                },
            ],
            'confirm_end_tenancy' => ['required', 'accepted'],
        ]);

        $result = $conclusionService->concludeManually($tenant, Auth::user(), $validated['reason']);
        $propertyId = $result['property_id'] ?? $property->id;

        if (($result['outcome'] ?? null) === 'already_concluded') {
            return back()
                ->with('open_room_modal', $propertyId)
                ->with('error', 'This tenancy has already been concluded.');
        }

        if (($result['outcome'] ?? null) === 'stale_association') {
            return back()
                ->with('open_room_modal', $propertyId)
                ->with('error', 'This tenancy assignment changed before completion. Please refresh and try again.');
        }

        if (($result['outcome'] ?? null) !== 'concluded') {
            return back()
                ->with('open_room_modal', $propertyId)
                ->with('error', 'Unable to conclude this tenancy.');
        }

        return back()
            ->with('open_room_modal', $propertyId)
            ->with('success', 'Tenancy concluded successfully. Room occupancy was released and historical records remain preserved.');
    }
}
