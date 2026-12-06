<?php

namespace App\Http\Controllers;

use App\Models\RentalApplication;
use App\Models\RoomTenant;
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
            'room.property.rooms.activeTenants.student'
        ])->where('user_id', $userId)->active()->first();

        // Retrieve student's rental applications (pending, offered, awaiting deposit, verified)
        $myApplications = RentalApplication::with([
            'room.property.landlord'
        ])->where('student_id', $userId)->latest()->get();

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

            // Use total property room capacity as the share divisor (matching MonthlyRentRecord generation)
            $capacitySum = (int) $property->rooms->sum('capacity');
            $totalSharesPool = $capacitySum > 0
                ? $capacitySum
                : max(1, (int) (($property->room_count ?? 1) * 2));

            $rentPerShare = round(($property->monthly_rent ?? 0) / $totalSharesPool, 2);
            $myMonthlyRent = round($myTenancy->share_count * $rentPerShare, 2);

            $financials = [
                'total_house_rent' => $property->monthly_rent,
                'total_shares' => $totalSharesPool,
                'rent_per_share' => $rentPerShare,
                'my_shares' => $myTenancy->share_count,
                'my_monthly_rent' => $myMonthlyRent,
                'is_private_room' => (bool)$myTenancy->is_private,
            ];
        }

        $currentMonth = now()->format('Y-m');
        $currentRentRecord = $myTenancy ? $myTenancy->rentRecords()->where('billing_month', $currentMonth)->first() : null;
        $rentHistory = $myTenancy ? $myTenancy->rentRecords()->latest('billing_month')->get() : collect();

        return view('student.my-accommodation', compact(
            'myTenancy',
            'property',
            'myRoom',
            'housemates',
            'financials',
            'myApplications',
            'currentMonth',
            'currentRentRecord',
            'rentHistory'
        ));
    }
}
