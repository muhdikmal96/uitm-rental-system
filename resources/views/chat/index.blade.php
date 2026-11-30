<x-app-layout>
    <div class="py-4 sm:py-6 bg-slate-100 min-h-[calc(100vh-65px)] flex flex-col justify-center">
        <div class="max-w-[1250px] w-full mx-auto px-4 sm:px-6">

            <!-- Chat Main Container: Fixed Height & Strict Viewport Containment -->
            <div
                class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 h-[calc(100vh-115px)] min-h-[580px] max-h-[850px]">

                <!-- Left Sidebar: Conversation List (4 Columns) -->
                <div class="md:col-span-4 border-r border-slate-200 flex flex-col bg-slate-50/50 h-full min-h-0 overflow-hidden">
                    <!-- Left Sidebar Header (Fixed at top) -->
                    <div class="p-4 border-b border-slate-200 bg-white flex-shrink-0">
                        <h2 class="text-base font-extrabold text-[#3b0764]">Messages & Enquiries</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">In-app direct communication with landlords & housemates</p>
                    </div>

                    <!-- Scrollable Conversation List -->
                    <div class="flex-1 overflow-y-auto divide-y divide-slate-100 min-h-0">
                        @forelse($conversations as $convo)
                            @php
                                $otherUser = ($convo->sender_id === Auth::id()) ? $convo->receiver : $convo->sender;
                                $lastMsg = $convo->messages->last();
                                $isActive = $activeConversation && $activeConversation->id === $convo->id;
                                $oRole = strtolower($otherUser->role ?? 'user');
                            @endphp
                            <a href="{{ route('chat.show', $convo->id) }}"
                                class="flex items-center gap-3 p-3.5 transition hover:bg-slate-100 {{ $isActive ? 'bg-purple-50/70 border-l-4 border-[#6b21a8]' : '' }}">
                                <div
                                    class="w-10 h-10 rounded-full text-white text-xs font-bold flex items-center justify-center flex-shrink-0 shadow-xs
                                    {{ $oRole === 'landlord' ? 'bg-amber-600' : '' }}
                                    {{ $oRole === 'student' ? 'bg-emerald-600' : '' }}
                                    {{ $oRole === 'admin' ? 'bg-purple-700' : '' }}
                                    {{ !in_array($oRole, ['landlord', 'student', 'admin']) ? 'bg-[#3b0764]' : '' }}">
                                    {{ strtoupper(substr($otherUser->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-1">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $otherUser->name ?? 'User' }}</p>
                                        <span class="text-[10px] text-slate-400 flex-shrink-0">
                                            {{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.2 rounded
                                            {{ $oRole === 'landlord' ? 'bg-amber-100 text-amber-800' : '' }}
                                            {{ $oRole === 'student' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                            {{ $oRole === 'admin' ? 'bg-purple-100 text-[#3b0764]' : '' }}
                                            {{ !in_array($oRole, ['landlord', 'student', 'admin']) ? 'bg-slate-100 text-slate-600' : '' }}">
                                            {{ $otherUser->role ?? 'User' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 truncate mt-1">
                                        {{ $lastMsg ? Str::limit($lastMsg->body, 35) : 'Start conversation...' }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center text-slate-400 text-xs">
                                <p>No conversations yet.</p>
                                <p class="mt-1 text-[11px]">Enquire a house or connect with a housemate to start chatting.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Right Pane: Active Chat Room (8 Columns) -->
                <div class="md:col-span-8 flex flex-col bg-white h-full min-h-0 overflow-hidden" x-data="{ hasInquiry: {{ $inquiryData ? 'true' : 'false' }} }">
                    @if ($activeConversation)
                        @php
                            $chatPartner = ($activeConversation->sender_id === Auth::id())
                                ? ($activeConversation->receiver ?? (object)['name' => 'User', 'role' => 'user'])
                                : ($activeConversation->sender ?? (object)['name' => 'User', 'role' => 'user']);
                            $partnerRole = strtolower($chatPartner->role ?? 'user');
                        @endphp

                        <!-- Active Chat Header (Always Fixed at Top) -->
                        <div class="p-3.5 sm:p-4 border-b border-slate-200 flex items-center justify-between bg-white flex-shrink-0 z-10 shadow-xs">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full text-white text-xs font-bold flex items-center justify-center flex-shrink-0 shadow-xs
                                    {{ $partnerRole === 'landlord' ? 'bg-amber-600' : '' }}
                                    {{ $partnerRole === 'student' ? 'bg-emerald-600' : '' }}
                                    {{ $partnerRole === 'admin' ? 'bg-purple-700' : '' }}
                                    {{ !in_array($partnerRole, ['landlord', 'student', 'admin']) ? 'bg-slate-600' : '' }}">
                                    {{ strtoupper(substr($chatPartner->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-slate-900 truncate" title="{{ $chatPartner->name }}">
                                            {{ $chatPartner->name }}
                                        </h3>
                                        <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded
                                            {{ $partnerRole === 'landlord' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                            {{ $partnerRole === 'student' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                            {{ $partnerRole === 'admin' ? 'bg-purple-100 text-[#3b0764] border border-purple-200' : '' }}
                                            {{ !in_array($partnerRole, ['landlord', 'student', 'admin']) ? 'bg-slate-100 text-slate-700' : '' }}">
                                            {{ $chatPartner->role ?? 'User' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                        @if (!empty($chatPartner->phone_number))
                                            <span>{{ $chatPartner->phone_number }}</span>
                                        @elseif (!empty($chatPartner->student_id) && $partnerRole === 'student')
                                            <span>UiTM Student &bull; ID: {{ $chatPartner->student_id }}</span>
                                        @elseif ($partnerRole === 'landlord')
                                            <span>Verified House Provider &bull; UiTM Jasin</span>
                                        @else
                                            <span>UiTM NR Accommodation Portal</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Pinned / Floating Context Banner: Partner Room & Housemate Offer -->
                        @if ($partnerRoomContext)
                            <div class="px-4 py-3 bg-gradient-to-r from-purple-50 via-indigo-50/60 to-purple-50 border-b border-purple-200/90 shadow-2xs flex-shrink-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-purple-700 text-white flex items-center justify-center font-bold text-base flex-shrink-0 shadow-xs">
                                        {{ $partnerRoomContext['type'] === 'host_room' ? '🏠' : ($partnerRoomContext['type'] === 'searcher_profile' ? '👥' : '🏡') }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-[9px] font-black uppercase tracking-wider bg-purple-200/80 text-purple-900 px-2 py-0.5 rounded border border-purple-300/60">
                                                {{ $partnerRoomContext['badge'] }}
                                            </span>
                                            <h4 class="text-xs font-black text-slate-900 truncate">
                                                {{ $partnerRoomContext['property_title'] }} &bull; {{ $partnerRoomContext['room_name'] }}
                                            </h4>
                                            @if ($partnerRoomContext['match_score'])
                                                <span class="text-[10px] font-black bg-emerald-100 text-emerald-800 px-2 py-0.2 rounded-full border border-emerald-200">
                                                    {{ $partnerRoomContext['match_score'] }}% Match
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-slate-600 mt-0.5 truncate">
                                            @if ($partnerRoomContext['type'] === 'host_room')
                                                Offered by <strong>{{ $chatPartner->name }}</strong> ({{ $partnerRoomContext['course_code'] }} Part {{ $partnerRoomContext['part_number'] }}) &bull; <span class="text-emerald-700 font-bold">{{ $partnerRoomContext['vacancies'] }} slot left</span>
                                            @elseif ($partnerRoomContext['type'] === 'searcher_profile')
                                                Looking for room allocation &bull; <strong>{{ $chatPartner->name }}</strong> ({{ $partnerRoomContext['course_code'] }} Part {{ $partnerRoomContext['part_number'] }})
                                            @else
                                                Off-Campus Accommodation &bull; UiTM Kampus Jasin
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0 self-end sm:self-center">
                                    <a href="{{ $partnerRoomContext['target_url'] }}"
                                        class="px-4 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-xs transition inline-flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                                        <span>{{ $partnerRoomContext['cta_label'] }}</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Messages Timeline (Scrolls smoothly inside this pane only) -->
                        <div x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
                            class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50/40 flex flex-col min-h-0">
                            @forelse($activeConversation->messages as $msg)
                                @php $isMe = ($msg->user_id === Auth::id()); @endphp
                                <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                                    <div
                                        class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-2.5 text-xs shadow-xs {{ $isMe ? 'bg-[#3b0764] text-white rounded-br-none' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-none' }}">
                                        <div class="leading-relaxed whitespace-pre-line text-xs break-words">
                                            {{ $msg->body }}
                                        </div>
                                    </div>
                                    <span class="text-[9px] text-slate-400 mt-1 px-1">
                                        {{ $msg->created_at->format('d M, H:i') }}
                                    </span>
                                </div>
                            @empty
                                <div class="m-auto text-center text-slate-400 text-xs">
                                    <p>Say hello to <b>{{ $chatPartner->name }}</b>!</p>
                                    <p class="text-[11px] mt-0.5">Type your message below to start this conversation.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Shopee-Style Floating Item Preview (Fixed right above input, not yet in database) -->
                        @if ($inquiryData)
                            <div x-show="hasInquiry"
                                class="px-4 py-2.5 bg-purple-50 border-t border-purple-100 flex items-center justify-between gap-3 shadow-inner flex-shrink-0">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-purple-700 text-white flex items-center justify-center text-sm flex-shrink-0">
                                        {{ $inquiryData['type'] === 'housemate' ? '👥' : '🏠' }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-[10px] uppercase tracking-wide font-extrabold bg-purple-200 text-purple-800 px-1.5 py-0.5 rounded">
                                                {{ $inquiryData['badge'] }}
                                            </span>
                                            <p class="text-xs font-bold text-slate-800 truncate">
                                                {{ $inquiryData['title'] }}</p>
                                        </div>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $inquiryData['subtitle'] }}</p>
                                    </div>
                                </div>
                                <button type="button" @click="hasInquiry = false" title="Remove reference"
                                    class="text-slate-400 hover:text-rose-600 font-bold text-sm px-2">
                                    &times;
                                </button>
                            </div>
                        @endif

                        <!-- Chat Input Box (Always Fixed at Bottom) -->
                        <div class="p-3 border-t border-slate-200 bg-white flex-shrink-0">
                            @error('body')
                                <p class="text-[11px] font-semibold text-rose-600 mb-1.5">{{ $message }}</p>
                            @enderror
                            @error('inquiry_context')
                                <p class="text-[11px] font-semibold text-rose-600 mb-1.5">{{ $message }}</p>
                            @enderror
                            <form action="{{ route('chat.send', $activeConversation->id) }}" method="POST"
                                class="flex items-center gap-2">
                                @csrf

                                <!-- Hidden payload passed only if floating card is still active -->
                                @if ($inquiryData)
                                    <input type="hidden" name="inquiry_context" :disabled="!hasInquiry"
                                        value="{{ $inquiryData['text_payload'] }}">
                                @endif

                                <input type="text" name="body" placeholder="Type your message here..." required maxlength="2000"
                                    autofocus
                                    class="flex-1 text-xs rounded-xl border border-slate-300 px-4 py-3 focus:ring-purple-600 focus:border-purple-600 shadow-sm">

                                <button type="submit"
                                    class="px-5 py-3 bg-[#6b21a8] hover:bg-[#581c87] text-white font-bold text-xs rounded-xl shadow transition flex items-center gap-1.5 flex-shrink-0">
                                    <span>Send</span> ➔
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- No Conversation Selected State -->
                        <div class="flex-1 flex flex-col items-center justify-center text-slate-400 p-8">
                            <div class="text-4xl mb-3">💬</div>
                            <h3 class="text-sm font-bold text-slate-700">Select a Conversation</h3>
                            <p class="text-xs text-slate-400 mt-1">Choose a user from the left list to begin messaging.</p>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
