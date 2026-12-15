<?php

namespace App\Services;

use App\Models\LifestyleProfile;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TenancyConclusionService
{
    /**
     * Conclude an active tenancy manually by an authorized property owner or admin.
     *
     * @return array{outcome: string, property_id: int|null, tenant?: RoomTenant, reason?: string}
     */
    public function concludeManually(RoomTenant $tenant, User $actor, string $reason): array
    {
        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw new \InvalidArgumentException('A non-empty conclusion reason is required.');
        }

        return $this->concludeAtomically(
            tenant: $tenant,
            type: RoomTenant::CONCLUSION_MANUAL,
            reason: $trimmedReason,
            actor: $actor
        );
    }

    /**
     * Conclude an active tenancy automatically when its end_date is strictly before
     * the current local calendar date in Asia/Kuala_Lumpur.
     *
     * @return array{outcome: string, property_id: int|null, tenant?: RoomTenant, reason?: string}
     */
    public function concludeAutomatically(RoomTenant $tenant, ?string $localToday = null): array
    {
        $today = $localToday ?? now('Asia/Kuala_Lumpur')->toDateString();

        return $this->concludeAtomically(
            tenant: $tenant,
            type: RoomTenant::CONCLUSION_AUTOMATIC,
            reason: 'Automatic expiry after end of tenancy term',
            actor: null,
            localToday: $today
        );
    }

    /**
     * Execute the shared atomic tenancy conclusion transition using Property -> PropertyRoom lock order.
     *
     * @return array{outcome: string, property_id: int|null, tenant?: RoomTenant, reason?: string}
     */
    private function concludeAtomically(
        RoomTenant $tenant,
        string $type,
        string $reason,
        ?User $actor,
        ?string $localToday = null
    ): array {
        $expectedRoomId = (int) $tenant->property_room_id;
        $expectedUserId = (int) $tenant->user_id;
        $expectedPropertyId = $expectedRoomId ? PropertyRoom::whereKey($expectedRoomId)->value('property_id') : null;
        $expectedPropertyId = $expectedPropertyId !== null ? (int) $expectedPropertyId : null;

        return DB::transaction(function () use (
            $tenant,
            $type,
            $reason,
            $actor,
            $localToday,
            $expectedRoomId,
            $expectedUserId,
            $expectedPropertyId
        ) {
            $lockedProperty = $expectedPropertyId
                ? Property::whereKey($expectedPropertyId)->lockForUpdate()->first()
                : null;

            $lockedRoom = $expectedRoomId
                ? PropertyRoom::whereKey($expectedRoomId)->lockForUpdate()->first()
                : null;

            $lockedTenant = RoomTenant::whereKey($tenant->id)->lockForUpdate()->first();
            if (!$lockedTenant) {
                return [
                    'outcome' => 'missing',
                    'property_id' => $lockedProperty?->id,
                ];
            }

            if (
                !$lockedRoom ||
                !$lockedProperty ||
                (int) $lockedTenant->property_room_id !== $expectedRoomId ||
                (int) $lockedTenant->user_id !== $expectedUserId ||
                (int) $lockedRoom->property_id !== (int) $lockedProperty->id
            ) {
                return [
                    'outcome' => 'stale_association',
                    'property_id' => $lockedProperty?->id,
                ];
            }

            if ($type === RoomTenant::CONCLUSION_MANUAL) {
                if (!$actor || (strtolower($actor->role ?? '') !== 'admin' && (int) $lockedProperty->user_id !== (int) $actor->id)) {
                    abort(403, 'Unauthorized action: You do not have ownership permission for this property.');
                }
            }

            if ($lockedTenant->status !== 'active') {
                return [
                    'outcome' => 'already_concluded',
                    'property_id' => $lockedProperty->id,
                    'tenant' => $lockedTenant,
                ];
            }

            if ($type === RoomTenant::CONCLUSION_AUTOMATIC) {
                $rawStartDate = $lockedTenant->getRawOriginal('start_date');
                $rawEndDate = $lockedTenant->getRawOriginal('end_date');

                if ($rawStartDate === null || $rawEndDate === null) {
                    return [
                        'outcome' => 'ineligible',
                        'reason' => 'missing_dates',
                        'property_id' => $lockedProperty->id,
                    ];
                }

                $startYmd = self::parseStrictCalendarDate($rawStartDate);
                $endYmd = self::parseStrictCalendarDate($rawEndDate);

                if ($startYmd === null || $endYmd === null) {
                    Log::warning('tenancies:conclude-expired skipped invalid calendar date under lock.', [
                        'tenancy_id' => $lockedTenant->id,
                    ]);

                    return [
                        'outcome' => 'ineligible',
                        'reason' => 'invalid_dates',
                        'property_id' => $lockedProperty->id,
                    ];
                }

                if ($endYmd < $startYmd) {
                    return [
                        'outcome' => 'ineligible',
                        'reason' => 'inconsistent_dates',
                        'property_id' => $lockedProperty->id,
                    ];
                }

                $today = $localToday ?? now('Asia/Kuala_Lumpur')->toDateString();
                if ($endYmd >= $today) {
                    return [
                        'outcome' => 'ineligible',
                        'reason' => 'not_yet_expired',
                        'property_id' => $lockedProperty->id,
                    ];
                }
            }

            $lockedTenant->update([
                'status' => 'concluded',
                'concluded_at' => now(),
                'conclusion_type' => $type,
                'conclusion_reason' => $reason,
                'concluded_by' => $actor?->id,
            ]);

            $hasOtherActiveTenancy = RoomTenant::where('user_id', $lockedTenant->user_id)
                ->where('id', '!=', $lockedTenant->id)
                ->where('status', 'active')
                ->exists();

            if (!$hasOtherActiveTenancy) {
                LifestyleProfile::where('user_id', $lockedTenant->user_id)
                    ->where('property_room_id', $lockedTenant->property_room_id)
                    ->update(['property_room_id' => null]);
            }

            if ($lockedRoom && $lockedRoom->activeTenants()->count() === 0) {
                $lockedRoom->update(['is_private' => false]);
            }

            return [
                'outcome' => 'concluded',
                'property_id' => $lockedProperty?->id,
                'tenant' => $lockedTenant->fresh(),
            ];
        });
    }

    /**
     * Validate a raw stored date value against the Gregorian calendar without rollover normalization.
     */
    public static function parseStrictCalendarDate(mixed $rawValue): ?string
    {
        if ($rawValue instanceof \DateTimeInterface) {
            return $rawValue->format('Y-m-d');
        }

        if (!is_string($rawValue)) {
            return null;
        }

        $trimmed = trim($rawValue);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $trimmed, $matches) === 1) {
            $year = (int) $matches[1];
            $month = (int) $matches[2];
            $day = (int) $matches[3];

            return checkdate($month, $day, $year)
                ? sprintf('%04d-%02d-%02d', $year, $month, $day)
                : null;
        }

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2}):(\d{2})(?:\.\d+)?$/', $trimmed, $matches) === 1) {
            $year = (int) $matches[1];
            $month = (int) $matches[2];
            $day = (int) $matches[3];
            $hour = (int) $matches[4];
            $minute = (int) $matches[5];
            $second = (int) $matches[6];

            if (!checkdate($month, $day, $year) || $hour > 23 || $minute > 59 || $second > 59) {
                return null;
            }

            return sprintf('%04d-%02d-%02d', $year, $month, $day);
        }

        return null;
    }
}
