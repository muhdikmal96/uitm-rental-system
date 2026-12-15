<?php

namespace App\Http\Controllers;

use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Services\TenancyConclusionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAccommodationController extends Controller
{
    /**
     * Display student's current active tenancy, room allocation, and housemates.
     */
    public function index()
    {
        $userId = Auth::id();

        // Lazily expire stale applications for this student before rendering
        RentalApplication::expireStale(studentId: $userId);

        // Retrieve active tenancy record for the authenticated student
        $myTenancy = RoomTenant::with([
            'room.property.landlord',
            'room.property.rooms' => fn ($q) => $q->whereNull('archived_at'),
            'room.property.rooms.activeTenants.student'
        ])->where('user_id', $userId)->active()->first();

        // Retrieve student's rental applications (pending, offered, awaiting deposit, verified)
        $myApplications = RentalApplication::with([
            'room.property.landlord'
        ])->where('student_id', $userId)->latest()->get();

        $activeTenancies = RoomTenant::where('user_id', $userId)
            ->where('status', 'active')
            ->get();

        $concludedTenancies = RoomTenant::where('user_id', $userId)
            ->where('status', 'concluded')
            ->orderByDesc('concluded_at')
            ->get();

        $allStudentTenancies = $activeTenancies->concat($concludedTenancies);

        $applicationTenancyStatuses = [];
        $applicationPeriodLabels = [];
        $matchedTenancyByApp = [];
        $tenancyClaimCounts = [];

        foreach ($myApplications as $app) {
            if ($app->status !== 'approved') {
                continue;
            }

            $appCheckIn = TenancyConclusionService::parseStrictCalendarDate($app->getRawOriginal('check_in_date'));
            $appCheckOut = TenancyConclusionService::parseStrictCalendarDate($app->getRawOriginal('check_out_date'));
            if ($appCheckIn !== null && $appCheckOut !== null && $appCheckOut >= $appCheckIn) {
                $applicationPeriodLabels[$app->id] = Carbon::createFromFormat('Y-m-d', $appCheckIn)->format('d M Y')
                    . ' to '
                    . Carbon::createFromFormat('Y-m-d', $appCheckOut)->format('d M Y');
            } else {
                $applicationPeriodLabels[$app->id] = 'Period Unavailable';
            }

            $matchesTenancy = static function (RoomTenant $tenancy) use ($app, $userId): bool {
                if ((int) $tenancy->user_id !== (int) $userId || (int) $tenancy->property_room_id !== (int) $app->room_id) {
                    return false;
                }

                $tenancyStart = TenancyConclusionService::parseStrictCalendarDate($tenancy->getRawOriginal('start_date'));
                $tenancyEnd = TenancyConclusionService::parseStrictCalendarDate($tenancy->getRawOriginal('end_date'));
                $appCheckIn = TenancyConclusionService::parseStrictCalendarDate($app->getRawOriginal('check_in_date'));
                $appCheckOut = TenancyConclusionService::parseStrictCalendarDate($app->getRawOriginal('check_out_date'));

                if ($tenancyStart === null || $tenancyEnd === null || $appCheckIn === null || $appCheckOut === null) {
                    return false;
                }

                if ($tenancyEnd < $tenancyStart || $appCheckOut < $appCheckIn) {
                    return false;
                }

                return $tenancyStart === $appCheckIn && $tenancyEnd === $appCheckOut;
            };

            $matches = $allStudentTenancies->filter($matchesTenancy)->values();
            if ($matches->count() !== 1) {
                $applicationTenancyStatuses[$app->id] = 'unknown';
                continue;
            }

            $matchedTenancy = $matches->first();
            $matchedTenancyByApp[$app->id] = $matchedTenancy;
            $tenancyClaimCounts[$matchedTenancy->id] = ($tenancyClaimCounts[$matchedTenancy->id] ?? 0) + 1;
        }

        foreach ($matchedTenancyByApp as $appId => $matchedTenancy) {
            if (($tenancyClaimCounts[$matchedTenancy->id] ?? 0) !== 1) {
                $applicationTenancyStatuses[$appId] = 'unknown';
                continue;
            }

            $applicationTenancyStatuses[$appId] = match ($matchedTenancy->status) {
                'active' => 'active',
                'concluded' => 'concluded',
                default => 'unknown',
            };
        }

        $property = null;
        $myRoom = null;
        $housemates = collect();
        $financials = null;

        if ($myTenancy && $myTenancy->room && $myTenancy->room->property) {
            $myRoom = $myTenancy->room;
            $property = $myRoom->property;

            // Collect housemates from active tenants across all rooms in this property
            foreach ($property->rooms as $room) {
                foreach ($room->activeTenants as $tenant) {
                    if ($tenant->user_id !== $userId) {
                        $housemates->push($tenant);
                    }
                }
            }

            // Use total property room capacity as the share divisor for rent share reference
            $capacitySum = (int) $property->rooms->sum('capacity');
            $totalSharesPool = $capacitySum > 0
                ? $capacitySum
                : max(1, (int) (($property->room_count ?? 1) * 2));

            $rentPerShare = round(($property->monthly_rent ?? 0) / $totalSharesPool, 2);
            $accepted = $myApplications->first(fn ($app) =>
                ($applicationTenancyStatuses[$app->id] ?? null) === 'active');
            $myMonthlyRent = $accepted?->agreed_rent ?? round($myTenancy->share_count * $rentPerShare, 2);

            $financials = [
                'total_house_rent' => $property->monthly_rent,
                'total_shares' => $totalSharesPool,
                'rent_per_share' => $rentPerShare,
                'my_shares' => $myTenancy->share_count,
                'my_monthly_rent' => $myMonthlyRent,
                'is_agreed' => $accepted?->agreed_rent !== null,
                'is_private_room' => (bool) $myRoom->is_private,
            ];
        }

        return view('student.my-accommodation', compact(
            'myTenancy',
            'property',
            'myRoom',
            'housemates',
            'financials',
            'myApplications',
            'concludedTenancies',
            'applicationTenancyStatuses',
            'applicationPeriodLabels'
        ));
    }
}
