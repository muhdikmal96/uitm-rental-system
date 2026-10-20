<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\RoomTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalApplicationController extends Controller
{
    /**
     * Submit room tenancy application from student.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'is_private' => 'nullable|boolean',
            'message' => 'nullable|string|max:500',
        ]);

        $room = Room::with('property')->findOrFail($request->room_id);
        $studentId = Auth::id();
        $landlordId = $room->property->user_id;

        // Check if student already has a pending application for this room
        $existing = RentalApplication::where('room_id', $room->id)
            ->where('student_id', $studentId)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have a pending application for this room.');
        }

        $application = RentalApplication::create([
            'property_id' => $room->property_id,
            'room_id' => $room->id,
            'student_id' => $studentId,
            'landlord_id' => $landlordId,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'is_private' => $request->boolean('is_private'),
            'message' => $request->message,
            'status' => 'pending',
            'deposit_status' => 'pending',
        ]);

        // Auto-send structured context message into the chat system
        $roomType = $application->is_private ? 'Private Room' : 'Shared Room';
        $chatContent = "Hello! I have submitted an official tenancy application for **{$room->room_name}** ({$roomType}) at **{$room->property->title}**. Check-in: {$application->check_in_date->format('d M Y')} until {$application->check_out_date->format('d M Y')}.";

        Message::create([
            'sender_id' => $studentId,
            'receiver_id' => $landlordId,
            'message' => $chatContent,
            'type' => 'property',
            'ref_id' => $room->property_id,
            'is_read' => false,
        ]);

        return back()->with('success', 'Your tenancy application has been submitted to the landlord successfully!');
    }

    /**
     * Landlord action: Approve application and auto-assign tenant.
     */
    public function approve($id)
    {
        $application = RentalApplication::with(['room.property', 'student'])->findOrFail($id);

        if ($application->landlord_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if student is already assigned to a room
        $alreadyAssigned = RoomTenant::where('user_id', $application->student_id)->exists();
        if ($alreadyAssigned) {
            return back()->with('error', 'This student is already actively assigned to an accommodation.');
        }

        // Auto-assign student into room_tenants table
        RoomTenant::create([
            'room_id' => $application->room_id,
            'user_id' => $application->student_id,
            'is_private' => $application->is_private,
            'share_count' => $application->is_private ? 2 : 1,
        ]);

        // Update application status
        $application->update([
            'status' => 'approved',
        ]);

        // Notify student via Chat
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $application->student_id,
            'message' => "Congratulations! Your tenancy application for **{$application->room->room_name}** at **{$application->room->property->title}** has been approved.",
            'type' => 'property',
            'ref_id' => $application->property_id,
            'is_read' => false,
        ]);

        return back()->with('success', 'Application approved! Student has been assigned to the room.');
    }

    /**
     * Landlord action: Reject application.
     */
    public function reject(Request $request, $id)
    {
        $application = RentalApplication::with(['room.property'])->findOrFail($id);

        if ($application->landlord_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $reason = $request->input('landlord_notes', 'Room slot is no longer available.');

        $application->update([
            'status' => 'rejected',
            'landlord_notes' => $reason,
        ]);

        // Notify student via Chat
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $application->student_id,
            'message' => "Your tenancy application for **{$application->room->room_name}** was declined. Reason: {$reason}",
            'type' => 'property',
            'ref_id' => $application->property_id,
            'is_read' => false,
        ]);

        return back()->with('success', 'Application rejected.');
    }
}
