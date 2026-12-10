<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\LifestyleProfile;
use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use App\Notifications\NewMessageReceivedNotification;
use App\Notifications\HousemateRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
        $partnerRoomContext = null;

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

            $chatPartner = ($activeConversation->sender_id === $userId)
                ? $activeConversation->receiver
                : $activeConversation->sender;

            // Resolve partner's active tenancy & lifestyle context for floating room invitation card
            if ($chatPartner && strtolower($chatPartner->role ?? '') === 'student') {
                $myProfile = LifestyleProfile::where('user_id', $userId)->first();
                $partnerProfile = LifestyleProfile::where('user_id', $chatPartner->id)->first();
                $matchScore = ($myProfile && $partnerProfile) ? $myProfile->calculateMatchWith($partnerProfile) : null;

                $partnerTenancy = $chatPartner->roomTenant?->load(['room.property.landlord', 'room.tenants.student']);
                $partnerRoom = $partnerTenancy?->room;
                $vacancies = $partnerRoom ? max(0, $partnerRoom->capacity - $partnerRoom->tenants->count()) : 0;

                if ($partnerRoom && !$partnerRoom->is_private && $vacancies > 0) {
                    // Chat partner is a host with an active shared room with vacancies
                    $partnerRoomContext = [
                        'type' => 'host_room',
                        'badge' => 'Room Vacancy Available',
                        'property_title' => $partnerRoom->property->title ?? 'Accommodation',
                        'room_name' => $partnerRoom->room_name,
                        'vacancies' => $vacancies,
                        'capacity' => $partnerRoom->capacity,
                        'distance' => (string) ($partnerRoom->property->distance_km ?? ''),
                        'match_score' => $matchScore,
                        'course_code' => $partnerProfile->course_code ?? '',
                        'part_number' => $partnerProfile->part_number ?? '',
                        'target_url' => route('housemates.index', ['highlight' => $chatPartner->id]),
                        'cta_label' => 'View Housemate & Room',
                    ];
                } elseif ($partnerProfile && !$partnerRoom) {
                    // Chat partner is a searcher looking for shared housing
                    $partnerRoomContext = [
                        'type' => 'searcher_profile',
                        'badge' => 'Housemate Searcher',
                        'property_title' => 'Seeking Shared Accommodation',
                        'room_name' => ($partnerProfile->course_code ? $partnerProfile->course_code . ' (Part ' . $partnerProfile->part_number . ')' : 'UiTM Student'),
                        'vacancies' => null,
                        'match_score' => $matchScore,
                        'course_code' => $partnerProfile->course_code ?? '',
                        'part_number' => $partnerProfile->part_number ?? '',
                        'target_url' => route('housemates.index', ['highlight' => $chatPartner->id]),
                        'cta_label' => 'View Searcher Profile',
                    ];
                }
            } elseif ($chatPartner && strtolower($chatPartner->role ?? '') === 'landlord') {
                $propertyId = $request->query('ref_id');
                $property = $propertyId
                    ? Property::where('status', 'verified')->whereNull('archived_at')->where('user_id', $chatPartner->id)->find($propertyId)
                    : Property::where('user_id', $chatPartner->id)->where('status', 'verified')->whereNull('archived_at')->latest()->first();

                if ($property) {
                    $partnerRoomContext = [
                        'type' => 'landlord_property',
                        'badge' => 'Verified Property Listing',
                        'property_title' => $property->title,
                        'room_name' => 'RM ' . number_format($property->monthly_rent, 0) . '/month • ' . $property->room_count . ' Rooms',
                        'vacancies' => null,
                        'match_score' => null,
                        'course_code' => '',
                        'part_number' => '',
                        'target_url' => route('properties.directory', ['search' => $property->title]),
                        'cta_label' => 'View House in Directory',
                    ];
                }
            }

            // Check if there is an uncommitted floating inquiry context from URL query params
            if ($request->filled('inquiry_type') && $request->filled('ref_id')) {
                if ($request->inquiry_type === 'housemate') {
                    $profile = LifestyleProfile::with('user')->find($request->ref_id);
                    if ($profile) {
                        $inquiryData = [
                            'type' => 'housemate',
                            'badge' => 'Housemate Inquiry',
                            'title' => $profile->user->name,
                            'subtitle' => "Course: {$profile->course_code} (Part {$profile->part_number}) • Lifestyle Match",
                            'text_payload' => "📌 [Housemate Matching Inquiry]\n"
                                . "Name: {$profile->user->name}\n"
                                . "Course: {$profile->course_code} (Part {$profile->part_number})\n"
                                . "Gender: " . ucfirst($profile->gender ?? 'Student'),
                        ];
                    }
                } elseif ($request->inquiry_type === 'property') {
                    $property = Property::where('status', 'verified')->whereNull('archived_at')->find($request->ref_id);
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
        }

        return view('chat.index', compact('conversations', 'activeConversation', 'inquiryData', 'partnerRoomContext'));
    }

    /**
     * Find or create conversation without creating any messages, then redirect with inquiry parameters.
     */
    public function startOrOpen(Request $request, $receiverId)
    {
        $userId = Auth::id();

        if ((int) $userId === (int) $receiverId) {
            return redirect()->back()->with('error', 'You cannot start a chat with yourself.');
        }

        $receiver = User::where('id', $receiverId)->where('status', 'active')->first();
        if (!$receiver) {
            return redirect()->back()->with('error', 'Cannot start a chat: Recipient account is unavailable.');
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
            'body' => 'nullable|string|max:2000|required_without:attachment',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'inquiry_context' => 'nullable|string|max:2000',
        ]);

        $userId = Auth::id();

        $conversation = Conversation::where('id', $conversationId)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })->firstOrFail();

        // Verify recipient exists and is explicitly active before persisting messages (UC024 4.1-4.2, E4.2)
        $recipientId = ((int) $conversation->sender_id === (int) $userId) ? $conversation->receiver_id : $conversation->sender_id;
        $recipient = User::find($recipientId);

        if (!$recipient || strtolower($recipient->status ?? '') !== 'active') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot send message: Recipient account is inactive.',
                ], 422);
            }
            return back()->withInput()->withErrors([
                'body' => 'Cannot send message: Recipient account is inactive.',
            ]);
        }

        $createdMessages = [];

        // 1. If floating inquiry context was attached, send it as the reference card message first
        if ($request->filled('inquiry_context')) {
            $ctxMsg = Message::create([
                'conversation_id' => $conversation->id,
                'user_id' => $userId,
                'body' => $request->inquiry_context,
            ]);
            $createdMessages[] = [
                'id' => $ctxMsg->id,
                'body' => $ctxMsg->body,
                'time' => $ctxMsg->created_at->format('d M, H:i'),
            ];
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store(
                "private/chat_attachments/{$conversation->id}",
                private_storage_disk()
            );
        }

        // 2. Send the actual user message right below it
        $sentMessage = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $userId,
            'body' => $request->filled('body') ? trim((string) $request->input('body')) : null,
            'attachment_path' => $attachmentPath,
        ]);
        $createdMessages[] = [
            'id' => $sentMessage->id,
            'body' => $sentMessage->body ?? '',
            'attachment_url' => $sentMessage->attachment_url,
            'time' => $sentMessage->created_at->format('d M, H:i'),
        ];

        $conversation->touch();

        // 3. Dispatch in-app and email notification AFTER HTTP response so chat feels instant
        $senderUser = Auth::user();
        $inquiryContext = $request->filled('inquiry_context') ? $request->inquiry_context : null;
        if ($recipient) {
            defer(function () use ($recipient, $senderUser, $sentMessage, $conversation, $inquiryContext) {
                try {
                    $isHousemateInquiry = $inquiryContext && str_contains($inquiryContext, 'Housemate');
                    if ($isHousemateInquiry) {
                        $recipient->notify(new HousemateRequestNotification($senderUser, $inquiryContext, $conversation->id));
                    } else {
                        $recipient->notify(new NewMessageReceivedNotification($senderUser, $sentMessage, $conversation));
                    }
                } catch (\Throwable $e) {
                    Log::warning('Chat notification dispatch failed (e.g. SMTP/network offline): ' . $e->getMessage());
                }
            });
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'messages' => $createdMessages,
            ]);
        }

        // Redirect back cleanly without floating params
        return redirect()->route('chat.show', $conversation->id);
    }

    /**
     * Poll latest message read receipts and incoming messages for live chat status.
     */
    public function poll(Request $request, $conversationId)
    {
        $userId = Auth::id();
        $conversation = Conversation::where('id', $conversationId)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })->firstOrFail();

        // Mark any newly arrived partner messages as read while user is viewing chat
        Message::where('conversation_id', $conversation->id)
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $afterId = (int) $request->query('after_id', 0);

        $newIncoming = Message::where('conversation_id', $conversation->id)
            ->where('user_id', '!=', $userId)
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'body' => $m->body ?? '',
                'attachment_url' => $m->attachment_url,
                'time' => $m->created_at->format('d M, H:i'),
            ]);

        $readIds = Message::where('conversation_id', $conversation->id)
            ->where('user_id', $userId)
            ->where('is_read', true)
            ->pluck('id');

        $partner = (int) $conversation->sender_id === (int) $userId
            ? $conversation->receiver
            : $conversation->sender;

        return response()->json([
            'new_incoming' => $newIncoming,
            'read_ids' => $readIds,
            'partner_online' => $partner?->isOnline() ?? false,
            'partner_status' => $partner?->lastSeenLabel() ?? 'Offline',
        ]);
    }

    /**
     * Return live unread counts and latest message snippets for the chat sidebar.
     */
    public function sidebarFeed()
    {
        $userId = Auth::id();
        $conversations = Conversation::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['messages' => fn ($q) => $q->latest('id')->limit(1)])
            ->get();

        $items = $conversations->map(function (Conversation $c) use ($userId) {
            $lastMsg = $c->messages->first();
            $unread = Message::where('conversation_id', $c->id)
                ->where('user_id', '!=', $userId)
                ->where('is_read', false)
                ->count();

            $snippet = 'Start conversation...';
            if ($lastMsg) {
                $snippet = $lastMsg->body
                    ? \Illuminate\Support\Str::limit($lastMsg->body, 35)
                    : ($lastMsg->attachment_path ? '[Photo]' : '');
            }

            return [
                'id' => $c->id,
                'unread_count' => $unread,
                'last_message' => $snippet,
                'last_time' => $lastMsg ? $lastMsg->created_at->format('H:i') : '',
            ];
        })->values();

        return response()->json(['conversations' => $items]);
    }

    /**
     * Stream a private chat attachment to authorized conversation participants only.
     */
    public function viewAttachment($conversationId, $messageId): \Symfony\Component\HttpFoundation\Response
    {
        $userId = Auth::id();
        $conversation = Conversation::where('id', $conversationId)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })->firstOrFail();

        $message = Message::where('id', $messageId)
            ->where('conversation_id', $conversation->id)
            ->firstOrFail();

        return stream_private_or_legacy_file($message->attachment_path);
    }
}
