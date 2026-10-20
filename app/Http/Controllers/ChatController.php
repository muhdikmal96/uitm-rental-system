<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\LifestyleProfile;
use App\Models\Message;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Display chat inbox and messages for an active conversation.
     */
    public function index(Request $request, $conversationId = null)
    {
        $userId = Auth::id();

        // Retrieve all conversations involving the logged in user
        $conversations = Conversation::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver', 'messages'])
            ->latest('updated_at')
            ->get();

        $activeConversation = null;
        $inquiryData = null;

        if ($conversationId) {
            $activeConversation = Conversation::with(['messages.user', 'sender', 'receiver'])
                ->where('id', $conversationId)
                ->where(function ($query) use ($userId) {
                    $query->where('sender_id', $userId)->orWhere('receiver_id', $userId);
                })
                ->firstOrFail();

            // Mark unread messages sent by the other party as read
            Message::where('conversation_id', $activeConversation->id)
                ->where('user_id', '!=', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            // Check if there is an uncommitted floating inquiry context from URL query params
            if ($request->filled('inquiry_type') && $request->filled('ref_id')) {
                if ($request->inquiry_type === 'housemate') {
                    $profile = LifestyleProfile::with('user')->find($request->ref_id);
                    if ($profile) {
                        $inquiryData = [
                            'type' => 'housemate',
                            'badge' => 'Housemate Inquiry',
                            'title' => $profile->user->name,
                            'subtitle' => "Target: {$profile->target_unit} • Course: {$profile->course_code} (Part {$profile->part_number})",
                            'text_payload' => "📌 [Housemate Matching Inquiry]\n"
                                . "Name: {$profile->user->name}\n"
                                . "Target Unit: {$profile->target_unit}\n"
                                . "Course: {$profile->course_code} (Part {$profile->part_number})\n"
                                . "Looking for: {$profile->roommates_needed} Roommate(s)",
                        ];
                    }
                } elseif ($request->inquiry_type === 'property') {
                    $property = Property::find($request->ref_id);
                    if ($property) {
                        $inquiryData = [
                            'type' => 'property',
                            'badge' => 'Rental Listing Inquiry',
                            'title' => $property->title,
                            'subtitle' => "RM " . number_format($property->monthly_rent, 0) . "/month • {$property->room_count} Rooms ({$property->furnishing})",
                            'text_payload' => "🏠 [Property Rental Inquiry]\n"
                                . "Unit: {$property->title}\n"
                                . "Monthly Rent: RM " . number_format($property->monthly_rent, 0) . "/month\n"
                                . "Rooms: {$property->room_count} Bedrooms ({$property->furnishing})\n"
                                . "Address: {$property->address}",
                        ];
                    }
                }
            }
        } elseif ($conversations->isNotEmpty()) {
            return redirect()->route('chat.show', $conversations->first()->id);
        }

        return view('chat.index', compact('conversations', 'activeConversation', 'inquiryData'));
    }

    /**
     * Find or create conversation without creating any messages, then redirect with inquiry parameters.
     */
    public function startOrOpen(Request $request, $receiverId)
    {
        $userId = Auth::id();

        if ($userId == $receiverId) {
            return redirect()->back()->with('error', 'You cannot start a chat with yourself.');
        }

        // Find existing conversation between both parties or create new
        $conversation = Conversation::where(function ($q) use ($userId, $receiverId) {
            $q->where('sender_id', $userId)->where('receiver_id', $receiverId);
        })->orWhere(function ($q) use ($userId, $receiverId) {
            $q->where('sender_id', $receiverId)->where('receiver_id', $userId);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'sender_id' => $userId,
                'receiver_id' => $receiverId,
            ]);
        }

        // Redirect to chat room carrying query parameters (does NOT insert message into DB yet)
        return redirect()->route('chat.show', [
            'conversationId' => $conversation->id,
            'inquiry_type' => $request->query('type'),
            'ref_id' => $request->query('ref_id'),
        ]);
    }

    /**
     * Store messages: commit floating inquiry card first if present, then save the user's custom message.
     */
    public function sendMessage(Request $request, $conversationId)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
            'inquiry_context' => 'nullable|string',
        ]);

        $userId = Auth::id();

        $conversation = Conversation::where('id', $conversationId)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })->firstOrFail();

        // 1. If floating inquiry context was attached, send it as the reference card message first
        if ($request->filled('inquiry_context')) {
            Message::create([
                'conversation_id' => $conversation->id,
                'user_id' => $userId,
                'body' => $request->inquiry_context,
            ]);
        }

        // 2. Send the actual user message right below it
        Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $userId,
            'body' => $request->body,
        ]);

        $conversation->touch();

        // Redirect back cleanly without floating params
        return redirect()->route('chat.show', $conversation->id);
    }
}
