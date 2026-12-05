<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display role-based dashboard overview.
     */
    public function index()
    {
        $user = Auth::user();

        // Redirect Landlords and Students directly to their primary workspaces
        if ($user->role === 'landlord') {
            return redirect()->route('landlord.properties');
        } elseif ($user->role === 'student') {
            if (empty($user->gender)) {
                return redirect()->route('student.gender.select');
            }
            return redirect()->route('properties.directory');
        }

        // Strictly verify admin role before rendering administrative aggregates
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        // URHP Admin Analytical Aggregates
        $pendingCount = Property::where('status', 'pending')->count();
        $verifiedCount = Property::where('status', 'verified')->count();
        $rejectedCount = Property::where('status', 'rejected')->count();
        $landlordCount = User::where('role', 'landlord')->count();
        $studentCount = User::where('role', 'student')->count();

        // Latest pending submissions awaiting verification (max 5)
        $recentPending = Property::with('landlord')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Latest registered landlords with property count
        $recentLandlords = User::where('role', 'landlord')
            ->withCount('properties')
            ->latest()
            ->take(4)
            ->get();

        $pendingManualKyc = User::where('role', 'landlord')
            ->where('verification_status', 'pending_manual_review')
            ->count();

        return view('admin.dashboard', compact(
            'pendingCount',
            'verifiedCount',
            'rejectedCount',
            'landlordCount',
            'studentCount',
            'recentPending',
            'recentLandlords',
            'pendingManualKyc'
        ));
    }
}
