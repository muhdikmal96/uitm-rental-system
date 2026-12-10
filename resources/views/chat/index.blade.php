<x-app-layout>
    <div class="py-3 sm:py-6 min-h-[calc(100dvh-65px)] flex flex-col justify-center">
        <div class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8">

            <!-- Chat Main Container: Responsive Split-Pane (WhatsApp-style on mobile) -->
            <div class="card-clay animate-enter overflow-hidden grid grid-cols-1 md:grid-cols-12 h-[calc(100dvh-96px)] sm:h-[calc(100dvh-115px)] min-h-[380px] max-h-[850px]">

                <!-- Left Sidebar: Conversation List (Hidden on mobile when a conversation is active) -->
                <div class="{{ $activeConversation ? 'hidden md:flex' : 'flex' }} md:col-span-4 md:border-r border-[var(--to-border)] flex-col bg-[var(--to-surface-tint)] h-full min-h-0 overflow-hidden">
                    <!-- Left Sidebar Header -->
                    <div class="p-4 border-b border-[var(--to-border)] bg-white shrink-0">
                        <h1 class="text-base font-extrabold text-[var(--to-deepest)]">Messages &amp; Enquiries</h1>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Direct communication with landlords &amp; housemates</p>
                    </div>

                    <!-- Scrollable Conversation List -->
                    <div class="flex-1 overflow-y-auto divide-y divide-[var(--to-border)]/70 min-h-0">
                        @forelse($conversations as $convo)
                            @php
                                $otherUser = ($convo->sender_id === Auth::id()) ? $convo->receiver : $convo->sender;
                                $lastMsg = $convo->messages->last();
                                $isActive = $activeConversation && $activeConversation->id === $convo->id;
                                $oRole = strtolower($otherUser->role ?? 'user');
                            @endphp
                            @php
                                $convoUnread = \App\Models\Message::where('conversation_id', $convo->id)
                                    ->where('user_id', '!=', Auth::id())
                                    ->where('is_read', false)
                                    ->count();
                            @endphp
                            <a href="{{ route('chat.show', $convo->id) }}"
                                data-conv-id="{{ $convo->id }}"
                                class="flex items-center gap-3 p-3.5 transition-colors hover:bg-[var(--to-ice)]/45 {{ $isActive ? 'bg-[var(--to-ice)]/75 border-l-4 border-[var(--to-primary)]' : '' }}">
                                <div class="w-10 h-10 rounded-full text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-xs
                                    {{ $oRole === 'landlord' ? 'bg-amber-600' : '' }}
                                    {{ $oRole === 'student' ? 'bg-[var(--to-deep)]' : '' }}
                                    {{ $oRole === 'admin' ? 'bg-[var(--to-deepest)]' : '' }}
                                    {{ !in_array($oRole, ['landlord', 'student', 'admin']) ? 'bg-[var(--to-primary)]' : '' }}">
                                    {{ strtoupper(substr($otherUser->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-1">
                                        <p class="text-xs font-bold text-[var(--to-ink)] truncate">{{ $otherUser->name ?? 'User' }}</p>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span class="conv-unread-badge {{ $convoUnread > 0 ? '' : 'hidden' }} min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold inline-flex items-center justify-center tabular-nums">
                                                {{ $convoUnread > 99 ? '99+' : $convoUnread }}
                                            </span>
                                            <span class="conv-last-time text-[11px] text-[var(--to-ink-muted)] tabular-nums">
                                                {{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-[10px] font-bold capitalize px-2 py-0.5 rounded-md
                                            {{ $oRole === 'landlord' ? 'bg-amber-100 text-amber-900' : '' }}
                                            {{ $oRole === 'student' ? 'bg-[var(--to-ice)] text-[var(--to-deepest)]' : '' }}
                                            {{ $oRole === 'admin' ? 'bg-[var(--to-deepest)] text-[var(--to-aqua)]' : '' }}
                                            {{ !in_array($oRole, ['landlord', 'student', 'admin']) ? 'bg-[var(--to-well)] text-[var(--to-ink-secondary)]' : '' }}">
                                            {{ $otherUser->role ?? 'User' }}
                                        </span>
                                    </div>
                                    <p class="conv-last-msg text-xs text-[var(--to-ink-muted)] truncate mt-1">
                                        {{ $lastMsg ? ($lastMsg->body ? Str::limit($lastMsg->body, 35) : ($lastMsg->attachment_path ? '[Photo]' : '')) : 'Start conversation...' }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center text-[var(--to-ink-muted)] text-xs">
                                <p class="font-bold text-[var(--to-ink)]">No conversations yet.</p>
                                <p class="mt-1">Enquire about a house or connect with a housemate to start chatting.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Right Pane: Active Chat Room (Full-screen on mobile when active; hidden on mobile when none selected) -->
                <div class="{{ $activeConversation ? 'flex' : 'hidden md:flex' }} md:col-span-8 flex-col bg-white h-full min-h-0 overflow-hidden" x-data="{ hasInquiry: {{ $inquiryData ? 'true' : 'false' }} }">
                    @if ($activeConversation)
                        @php
                            $chatPartner = ($activeConversation->sender_id === Auth::id())
                                ? ($activeConversation->receiver ?? (object)['name' => 'User', 'role' => 'user'])
                                : ($activeConversation->sender ?? (object)['name' => 'User', 'role' => 'user']);
                            $partnerRole = strtolower($chatPartner->role ?? 'user');
                        @endphp

                        <!-- Active Chat Header -->
                        <div class="p-3 sm:p-4 border-b border-[var(--to-border)] flex items-center justify-between bg-white shrink-0 z-10">
                            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                <!-- Mobile Back Button to Conversation List -->
                                <a href="{{ route('chat.index') }}"
                                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] hover:border-[var(--to-primary)] shrink-0"
                                    aria-label="Back to conversations">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </a>
                                <div class="w-10 h-10 rounded-full text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-xs
                                    {{ $partnerRole === 'landlord' ? 'bg-amber-600' : '' }}
                                    {{ $partnerRole === 'student' ? 'bg-[var(--to-deep)]' : '' }}
                                    {{ $partnerRole === 'admin' ? 'bg-[var(--to-deepest)]' : '' }}
                                    {{ !in_array($partnerRole, ['landlord', 'student', 'admin']) ? 'bg-[var(--to-primary)]' : '' }}">
                                    {{ strtoupper(substr($chatPartner->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-sm font-extrabold text-[var(--to-ink)] truncate" title="{{ $chatPartner->name }}">
                                            {{ $chatPartner->name }}
                                        </h2>
                                        <span class="text-[10px] font-bold capitalize px-2 py-0.5 rounded-md border
                                            {{ $partnerRole === 'landlord' ? 'bg-amber-50 text-amber-900 border-amber-200' : '' }}
                                            {{ $partnerRole === 'student' ? 'bg-[var(--to-ice)] text-[var(--to-deepest)] border-[var(--to-border-strong)]' : '' }}
                                            {{ $partnerRole === 'admin' ? 'bg-[var(--to-deepest)] text-[var(--to-aqua)] border-[var(--to-deep)]' : '' }}
                                            {{ !in_array($partnerRole, ['landlord', 'student', 'admin']) ? 'bg-[var(--to-well)] text-[var(--to-ink-secondary)] border-[var(--to-border)]' : '' }}">
                                            {{ $chatPartner->role ?? 'User' }}
                                        </span>
                                        @php
                                            $partnerOnline = method_exists($chatPartner, 'isOnline') ? $chatPartner->isOnline() : false;
                                            $partnerStatusLabel = method_exists($chatPartner, 'lastSeenLabel') ? $chatPartner->lastSeenLabel() : 'Offline';
                                        @endphp
                                        <span id="chat-partner-status" class="inline-flex items-center gap-1.5 text-[11px] font-semibold {{ $partnerOnline ? 'text-emerald-700' : 'text-[var(--to-ink-muted)]' }}">
                                            <span id="chat-partner-dot" class="w-2 h-2 rounded-full {{ $partnerOnline ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                                            <span id="chat-partner-status-text">{{ $partnerStatusLabel }}</span>
                                        </span>
                                    </div>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 truncate">
                                        @if (!empty($chatPartner->phone_number))
                                            <span class="tabular-nums">{{ $chatPartner->phone_number }}</span>
                                        @elseif (!empty($chatPartner->student_id) && $partnerRole === 'student')
                                            <span>UiTM Student (ID: <span class="tabular-nums">{{ $chatPartner->student_id }}</span>)</span>
                                        @elseif ($partnerRole === 'landlord')
                                            <span>Verified House Provider, UiTM Jasin</span>
                                        @else
                                            <span>UiTM NR Accommodation Portal</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Pinned Context Banner: Partner Room & Housemate Offer -->
                        @if ($partnerRoomContext)
                            <div class="px-4 py-3 bg-[var(--to-ice)]/65 border-b border-[var(--to-border-strong)] shrink-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-[var(--to-deepest)] text-[var(--to-bright)] flex items-center justify-center shrink-0 shadow-xs">
                                        @if ($partnerRoomContext['type'] === 'searcher_profile')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-[10px] font-bold bg-white text-[var(--to-deepest)] px-2 py-0.5 rounded-md border border-[var(--to-border-strong)]">
                                                {{ $partnerRoomContext['badge'] }}
                                            </span>
                                            <h3 class="text-xs font-extrabold text-[var(--to-ink)] truncate">
                                                {{ $partnerRoomContext['property_title'] }} &mdash; {{ $partnerRoomContext['room_name'] }}
                                            </h3>
                                            @if ($partnerRoomContext['match_score'])
                                                <span class="text-[11px] font-bold bg-emerald-50 text-emerald-900 px-2 py-0.5 rounded-full border border-emerald-200 tabular-nums">
                                                    {{ $partnerRoomContext['match_score'] }}% Match
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-[var(--to-ink-secondary)] mt-0.5 truncate">
                                            @if ($partnerRoomContext['type'] === 'host_room')
                                                Offered by <strong>{{ $chatPartner->name }}</strong> ({{ $partnerRoomContext['course_code'] }} Part {{ $partnerRoomContext['part_number'] }}) &mdash; <span class="text-[var(--to-deep)] font-bold">{{ $partnerRoomContext['vacancies'] }} slot left</span>
                                            @elseif ($partnerRoomContext['type'] === 'searcher_profile')
                                                Looking for room allocation &mdash; <strong>{{ $chatPartner->name }}</strong> ({{ $partnerRoomContext['course_code'] }} Part {{ $partnerRoomContext['part_number'] }})
                                            @else
                                                Off-Campus Accommodation, UiTM Melaka Jasin Campus
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                                    <a href="{{ $partnerRoomContext['target_url'] }}"
                                        class="btn-clay-dark px-4 py-2 text-xs font-bold rounded-xl inline-flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                                        <span>{{ $partnerRoomContext['cta_label'] }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Messages Timeline -->
                        <div id="chat-messages-container" x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
                            class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3 bg-[var(--to-surface-tint)]/70 flex flex-col min-h-0">
                            @forelse($activeConversation->messages as $msg)
                                @php $isMe = ($msg->user_id === Auth::id()); @endphp
                                <div class="chat-bubble-enter flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}"
                                    data-msg-id="{{ $msg->id }}"
                                    data-is-me="{{ $isMe ? '1' : '0' }}"
                                    style="animation-delay: {{ min($loop->remaining, 6) * 25 }}ms;">
                                    <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-2.5 text-xs shadow-xs {{ $isMe ? 'bg-[var(--to-deepest)] text-white rounded-br-none' : 'bg-white text-[var(--to-ink)] border border-[var(--to-border)] rounded-bl-none' }}">
                                        @if ($msg->attachment_url)
                                            <img src="{{ $msg->attachment_url }}" alt="Chat attachment"
                                                onclick="window.openChatImageLightbox && window.openChatImageLightbox(this.src)"
                                                class="rounded-xl max-h-56 w-auto object-cover cursor-zoom-in {{ $msg->body ? 'mb-2' : '' }}">
                                        @endif
                                        @if ($msg->body)
                                            <div class="leading-relaxed whitespace-pre-line text-xs break-words">
                                                {{ $msg->body }}
                                            </div>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-[var(--to-ink-muted)] mt-1 px-1 tabular-nums inline-flex items-center gap-1">
                                        <span>{{ $msg->created_at->format('d M, H:i') }}</span>
                                        @if ($isMe)
                                            <span class="msg-status font-semibold {{ $msg->is_read ? 'text-[var(--to-primary)]' : 'text-[var(--to-ink-muted)]' }}">
                                                &middot; {{ $msg->is_read ? '✓✓ Read' : '✓ Delivered' }}
                                            </span>
                                        @endif
                                    </span>
                                </div>
                            @empty
                                <div id="chat-empty-state" class="m-auto text-center text-[var(--to-ink-muted)] text-xs space-y-1">
                                    <p class="font-bold text-[var(--to-ink)]">Say hello to {{ $chatPartner->name }}!</p>
                                    <p>Type your message below to start this conversation.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Floating Inquiry Context Preview -->
                        @if ($inquiryData)
                            <div x-show="hasInquiry"
                                class="px-4 py-2.5 bg-[var(--to-ice)]/70 border-t border-[var(--to-border-strong)] flex items-center justify-between gap-3 shrink-0">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-[var(--to-deep)] text-[var(--to-aqua)] flex items-center justify-center shrink-0">
                                        @if ($inquiryData['type'] === 'housemate')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-[10px] font-bold bg-white text-[var(--to-deepest)] px-2 py-0.5 rounded-md border border-[var(--to-border)]">
                                                {{ $inquiryData['badge'] }}
                                            </span>
                                            <p class="text-xs font-bold text-[var(--to-ink)] truncate">
                                                {{ $inquiryData['title'] }}
                                            </p>
                                        </div>
                                        <p class="text-[11px] text-[var(--to-ink-secondary)] truncate">{{ $inquiryData['subtitle'] }}</p>
                                    </div>
                                </div>
                                <button type="button" @click="hasInquiry = false" title="Remove reference" aria-label="Remove inquiry reference"
                                    class="btn-clay-soft w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm cursor-pointer shrink-0">
                                    &times;
                                </button>
                            </div>
                        @endif

                        <!-- Chat Input Box -->
                        <div class="p-3.5 border-t border-[var(--to-border)] bg-white shrink-0">
                            @error('body')
                                <p class="text-xs font-semibold text-rose-700 mb-1.5">{{ $message }}</p>
                            @enderror
                            @error('attachment')
                                <p class="text-xs font-semibold text-rose-700 mb-1.5">{{ $message }}</p>
                            @enderror
                            @error('inquiry_context')
                                <p class="text-xs font-semibold text-rose-700 mb-1.5">{{ $message }}</p>
                            @enderror
                            <p id="chat-ajax-error" class="hidden text-xs font-semibold text-rose-700 mb-1.5"></p>

                            <!-- Attachment Preview Bar -->
                            <div id="chat-attachment-preview" class="hidden mb-2.5 p-2 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img id="chat-attachment-thumb" src="" alt="Preview" class="w-11 h-11 rounded-lg object-cover border border-[var(--to-border)] shrink-0">
                                    <div class="min-w-0">
                                        <p id="chat-attachment-name" class="text-xs font-bold text-[var(--to-ink)] truncate"></p>
                                        <p class="text-[11px] text-[var(--to-ink-muted)]">Ready to send</p>
                                    </div>
                                </div>
                                <button type="button" id="chat-attachment-remove" title="Remove image" aria-label="Remove image"
                                    class="btn-clay-soft w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm cursor-pointer shrink-0">
                                    &times;
                                </button>
                            </div>

                            <form id="chat-send-form" data-no-loader enctype="multipart/form-data"
                                action="{{ route('chat.send', $activeConversation->id) }}" method="POST"
                                class="flex items-center gap-2.5">
                                @csrf

                                @if ($inquiryData)
                                    <input type="hidden" id="chat-inquiry-context" name="inquiry_context" :disabled="!hasInquiry"
                                        value="{{ $inquiryData['text_payload'] }}">
                                @endif

                                <input type="file" id="chat-attachment-input" name="attachment" accept="image/jpeg,image/png,image/webp" class="hidden">

                                <button type="button" id="chat-attach-btn" title="Attach photo (JPG, PNG, WEBP up to 5MB)" aria-label="Attach photo"
                                    class="btn-clay-soft p-3 rounded-xl flex items-center justify-center shrink-0 cursor-pointer text-[var(--to-deep)] hover:text-[var(--to-primary)]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </button>

                                <input type="text" id="chat-message-input" name="body" placeholder="Type your message here..." maxlength="2000"
                                    autofocus autocomplete="off"
                                    class="skeuo-well flex-1 text-xs sm:text-sm text-[var(--to-ink)] placeholder:text-[var(--to-ink-muted)]/80 rounded-xl px-4 py-3 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">

                                <button type="submit" id="chat-send-btn" data-no-loader
                                    class="btn-clay-primary px-5 py-3 font-bold text-xs rounded-xl flex items-center gap-1.5 shrink-0 cursor-pointer">
                                    <span>Send</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <!-- Chat Image Lightbox -->
                        <div id="chat-image-lightbox"
                            class="hidden fixed inset-0 z-50 bg-[#062C30]/85 backdrop-blur-sm flex items-center justify-center p-4"
                            onclick="if (event.target === this) window.closeChatImageLightbox()">
                            <button type="button" onclick="window.closeChatImageLightbox()" aria-label="Close image preview"
                                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-xl font-bold cursor-pointer">
                                &times;
                            </button>
                            <img id="chat-image-lightbox-img" src="" alt="Full size attachment"
                                class="max-w-full max-h-[88vh] rounded-2xl shadow-2xl object-contain">
                        </div>

                        <script>
                            window.openChatImageLightbox = (src) => {
                                const box = document.getElementById('chat-image-lightbox');
                                const img = document.getElementById('chat-image-lightbox-img');
                                if (box && img && src) {
                                    img.src = src;
                                    box.classList.remove('hidden');
                                }
                            };
                            window.closeChatImageLightbox = () => {
                                const box = document.getElementById('chat-image-lightbox');
                                const img = document.getElementById('chat-image-lightbox-img');
                                if (box) box.classList.add('hidden');
                                if (img) img.src = '';
                            };
                            document.addEventListener('keydown', (e) => {
                                if (e.key === 'Escape') window.closeChatImageLightbox();
                            });

                            document.addEventListener('DOMContentLoaded', () => {
                                const form = document.getElementById('chat-send-form');
                                const input = document.getElementById('chat-message-input');
                                const timeline = document.getElementById('chat-messages-container');
                                const errorEl = document.getElementById('chat-ajax-error');
                                const inquiryInput = document.getElementById('chat-inquiry-context');
                                const attachBtn = document.getElementById('chat-attach-btn');
                                const attachInput = document.getElementById('chat-attachment-input');
                                const attachPreview = document.getElementById('chat-attachment-preview');
                                const attachThumb = document.getElementById('chat-attachment-thumb');
                                const attachName = document.getElementById('chat-attachment-name');
                                const attachRemove = document.getElementById('chat-attachment-remove');
                                if (!form || !input || !timeline) return;

                                let selectedFile = null;
                                let previewObjectUrl = null;

                                const clearSelectedAttachment = () => {
                                    selectedFile = null;
                                    if (previewObjectUrl) {
                                        URL.revokeObjectURL(previewObjectUrl);
                                        previewObjectUrl = null;
                                    }
                                    if (attachInput) attachInput.value = '';
                                    if (attachPreview) attachPreview.classList.add('hidden');
                                    if (attachThumb) attachThumb.src = '';
                                    if (attachName) attachName.textContent = '';
                                };

                                if (attachBtn && attachInput) {
                                    attachBtn.addEventListener('click', () => attachInput.click());
                                    attachInput.addEventListener('change', () => {
                                        const file = attachInput.files && attachInput.files[0];
                                        if (!file) {
                                            clearSelectedAttachment();
                                            return;
                                        }
                                        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                                            if (errorEl) {
                                                errorEl.textContent = 'Unsupported image format. Only JPG, PNG, or WEBP allowed.';
                                                errorEl.classList.remove('hidden');
                                            }
                                            clearSelectedAttachment();
                                            return;
                                        }
                                        if (file.size > 5 * 1024 * 1024) {
                                            if (errorEl) {
                                                errorEl.textContent = 'Image exceeds 5MB maximum limit.';
                                                errorEl.classList.remove('hidden');
                                            }
                                            clearSelectedAttachment();
                                            return;
                                        }
                                        if (errorEl) errorEl.classList.add('hidden');
                                        if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
                                        selectedFile = file;
                                        previewObjectUrl = URL.createObjectURL(file);
                                        if (attachThumb) attachThumb.src = previewObjectUrl;
                                        if (attachName) attachName.textContent = file.name;
                                        if (attachPreview) attachPreview.classList.remove('hidden');
                                    });
                                }

                                if (attachRemove) {
                                    attachRemove.addEventListener('click', clearSelectedAttachment);
                                }

                                const escapeHtml = (str) => str
                                    .replace(/&/g, '&amp;')
                                    .replace(/</g, '&lt;')
                                    .replace(/>/g, '&gt;')
                                    .replace(/"/g, '&quot;')
                                    .replace(/'/g, '&#039;');

                                const formatNow = () => {
                                    const d = new Date();
                                    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                                    const day = String(d.getDate()).padStart(2, '0');
                                    const hrs = String(d.getHours()).padStart(2, '0');
                                    const mins = String(d.getMinutes()).padStart(2, '0');
                                    return `${day} ${months[d.getMonth()]}, ${hrs}:${mins}`;
                                };

                                const appendBubble = (text, timeStr, isMe = true, msgId = null, statusHtml = '', attachmentUrl = null) => {
                                    const emptyState = document.getElementById('chat-empty-state');
                                    if (emptyState) emptyState.remove();

                                    const wrap = document.createElement('div');
                                    wrap.className = `chat-bubble-enter flex flex-col ${isMe ? 'items-end' : 'items-start'}`;
                                    if (msgId) wrap.dataset.msgId = msgId;
                                    wrap.dataset.isMe = isMe ? '1' : '0';

                                    const bubbleCls = isMe
                                        ? 'bg-[var(--to-deepest)] text-white rounded-br-none'
                                        : 'bg-white text-[var(--to-ink)] border border-[var(--to-border)] rounded-bl-none';

                                    const imgHtml = attachmentUrl
                                        ? `<img src="${escapeHtml(attachmentUrl)}" alt="Chat attachment" onclick="window.openChatImageLightbox && window.openChatImageLightbox(this.src)" class="rounded-xl max-h-56 w-auto object-cover cursor-zoom-in ${text ? 'mb-2' : ''}">`
                                        : '';
                                    const textHtml = text
                                        ? `<div class="leading-relaxed whitespace-pre-line text-xs break-words">${escapeHtml(text)}</div>`
                                        : '';

                                    wrap.innerHTML = `
                                        <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-2.5 text-xs shadow-xs ${bubbleCls}">
                                            ${imgHtml}
                                            ${textHtml}
                                        </div>
                                        <span class="text-[10px] text-[var(--to-ink-muted)] mt-1 px-1 tabular-nums inline-flex items-center gap-1">
                                            <span>${escapeHtml(timeStr)}</span>
                                            ${isMe ? `<span class="msg-status font-semibold text-[var(--to-ink-muted)]">${statusHtml}</span>` : ''}
                                        </span>
                                    `;
                                    timeline.appendChild(wrap);
                                    timeline.scrollTop = timeline.scrollHeight;
                                    return wrap;
                                };

                                const sendingStatusHtml = `
                                    <span class="inline-flex items-center gap-1 text-[var(--to-ink-muted)]">
                                        <svg class="w-2.5 h-2.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        Sending...
                                    </span>
                                `;

                                const sendMessagePayload = async (bodyText, inquiryText, attachmentFile = null, existingBubbles = null) => {
                                    const payload = new FormData();
                                    payload.append('_token', form.querySelector('input[name="_token"]').value);
                                    if (bodyText) payload.append('body', bodyText);
                                    if (inquiryText) payload.append('inquiry_context', inquiryText);
                                    if (attachmentFile) payload.append('attachment', attachmentFile);

                                    const localImgUrl = attachmentFile ? URL.createObjectURL(attachmentFile) : null;
                                    const nowLabel = formatNow();
                                    const bubbles = existingBubbles || [];
                                    if (!existingBubbles) {
                                        if (inquiryText) bubbles.push(appendBubble(inquiryText, nowLabel, true, null, sendingStatusHtml));
                                        bubbles.push(appendBubble(bodyText, nowLabel, true, null, sendingStatusHtml, localImgUrl));
                                    } else {
                                        bubbles.forEach(b => {
                                            const st = b.querySelector('.msg-status');
                                            if (st) st.innerHTML = sendingStatusHtml;
                                        });
                                    }

                                    try {
                                        const res = await fetch(form.action, {
                                            method: 'POST',
                                            body: payload,
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-Requested-With': 'XMLHttpRequest',
                                            },
                                        });
                                        const data = await res.json();
                                        if (!res.ok || !data.success) {
                                            throw new Error(data.message || 'Failed to send message.');
                                        }
                                        bubbles.forEach((b, i) => {
                                            if (data.messages && data.messages[i]) {
                                                b.dataset.msgId = data.messages[i].id;
                                                if (data.messages[i].attachment_url) {
                                                    const imgEl = b.querySelector('img');
                                                    if (imgEl) imgEl.src = data.messages[i].attachment_url;
                                                }
                                            }
                                            const st = b.querySelector('.msg-status');
                                            if (st) {
                                                st.className = 'msg-status font-semibold text-[var(--to-ink-muted)]';
                                                st.textContent = '· ✓ Delivered';
                                            }
                                        });
                                        if (localImgUrl) URL.revokeObjectURL(localImgUrl);
                                    } catch (err) {
                                        bubbles.forEach(b => {
                                            const st = b.querySelector('.msg-status');
                                            if (st) {
                                                st.className = 'msg-status font-semibold text-rose-600';
                                                st.innerHTML = '· ! Failed <button type="button" class="underline ml-1 cursor-pointer">Retry</button>';
                                                const retryBtn = st.querySelector('button');
                                                if (retryBtn) {
                                                    retryBtn.onclick = () => sendMessagePayload(bodyText, inquiryText, attachmentFile, bubbles);
                                                }
                                            }
                                        });
                                        if (errorEl) {
                                            errorEl.textContent = err.message || 'Network error. Click Retry on the failed message.';
                                            errorEl.classList.remove('hidden');
                                        }
                                    }
                                };

                                form.addEventListener('submit', async (e) => {
                                    e.preventDefault();
                                    const bodyText = input.value.trim();
                                    const attachmentFile = selectedFile;
                                    if (!bodyText && !attachmentFile) return;

                                    if (errorEl) {
                                        errorEl.classList.add('hidden');
                                        errorEl.textContent = '';
                                    }

                                    let inquiryText = null;
                                    if (inquiryInput && !inquiryInput.disabled && inquiryInput.value) {
                                        inquiryText = inquiryInput.value;
                                        inquiryInput.disabled = true;
                                        const previewBanner = inquiryInput.closest('[x-data]')?.querySelector('[x-show="hasInquiry"]');
                                        if (previewBanner) previewBanner.style.display = 'none';
                                    }

                                    input.value = '';
                                    clearSelectedAttachment();
                                    input.focus();
                                    sendMessagePayload(bodyText, inquiryText, attachmentFile);
                                });

                                // Live poll every 4s for Read receipts & incoming messages
                                const pollUrl = "{{ route('chat.poll', $activeConversation->id) }}";
                                setInterval(async () => {
                                    if (document.hidden) return;
                                    try {
                                        const ids = Array.from(timeline.querySelectorAll('[data-msg-id]'))
                                            .map(el => parseInt(el.dataset.msgId, 10))
                                            .filter(n => !isNaN(n));
                                        const afterId = ids.length ? Math.max(...ids) : 0;

                                        const res = await fetch(`${pollUrl}?after_id=${afterId}`, {
                                            headers: { 'Accept': 'application/json' }
                                        });
                                        if (!res.ok) return;
                                        const data = await res.json();

                                        if (Array.isArray(data.read_ids)) {
                                            data.read_ids.forEach(id => {
                                                const el = timeline.querySelector(`[data-msg-id="${id}"][data-is-me="1"] .msg-status`);
                                                if (el && !el.textContent.includes('Read')) {
                                                    el.className = 'msg-status font-semibold text-[var(--to-primary)]';
                                                    el.textContent = '· ✓✓ Read';
                                                }
                                            });
                                        }

                                        if (Array.isArray(data.new_incoming)) {
                                            data.new_incoming.forEach(m => {
                                                if (!timeline.querySelector(`[data-msg-id="${m.id}"]`)) {
                                                    appendBubble(m.body || '', m.time, false, m.id, '', m.attachment_url || null);
                                                }
                                            });
                                        }

                                        if (typeof data.partner_status === 'string') {
                                            const statusWrap = document.getElementById('chat-partner-status');
                                            const statusDot = document.getElementById('chat-partner-dot');
                                            const statusText = document.getElementById('chat-partner-status-text');
                                            if (statusWrap && statusDot && statusText) {
                                                statusText.textContent = data.partner_status;
                                                statusWrap.className = `inline-flex items-center gap-1.5 text-[11px] font-semibold ${data.partner_online ? 'text-emerald-700' : 'text-[var(--to-ink-muted)]'}`;
                                                statusDot.className = `w-2 h-2 rounded-full ${data.partner_online ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400'}`;
                                            }
                                        }
                                    } catch (_) {}
                                }, 4000);
                            });
                        </script>
                    @else
                        <!-- No Conversation Selected State -->
                        <div class="flex-1 flex flex-col items-center justify-center text-[var(--to-ink-muted)] p-8 text-center space-y-3">
                            <div class="w-14 h-14 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-extrabold text-[var(--to-ink)]">Select a Conversation</h2>
                                <p class="text-xs text-[var(--to-ink-muted)] mt-1">Choose a landlord or housemate from the list on the left to begin messaging.</p>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebarUrl = "{{ route('chat.sidebarFeed') }}";
            const pollSidebar = async () => {
                if (document.hidden) return;
                try {
                    const res = await fetch(sidebarUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (!Array.isArray(data.conversations)) return;
                    data.conversations.forEach((c) => {
                        const row = document.querySelector(`[data-conv-id="${c.id}"]`);
                        if (!row) return;
                        const badge = row.querySelector('.conv-unread-badge');
                        const msg = row.querySelector('.conv-last-msg');
                        const time = row.querySelector('.conv-last-time');
                        if (badge) {
                            if (c.unread_count > 0) {
                                badge.textContent = c.unread_count > 99 ? '99+' : String(c.unread_count);
                                badge.classList.remove('hidden');
                            } else {
                                badge.classList.add('hidden');
                            }
                        }
                        if (msg && c.last_message) msg.textContent = c.last_message;
                        if (time && c.last_time) time.textContent = c.last_time;
                    });
                } catch (_) {}
            };
            setInterval(pollSidebar, 5000);
            document.addEventListener('visibilitychange', pollSidebar);
        });
    </script>
</x-app-layout>
