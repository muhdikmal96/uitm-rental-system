<x-app-layout>
    <div class="py-6 bg-slate-100 min-h-[calc(100vh-65px)]">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6">

            <!-- Chat Main Container -->
            <div
                class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[620px] max-h-[750px]">

                <!-- Left Sidebar: Conversation List (4 Columns) -->
                <div class="md:col-span-4 border-r border-slate-200 flex flex-col bg-slate-50/50">
                    <div class="p-4 border-b border-slate-200 bg-white">
                        <h2 class="text-base font-extrabold text-[#3b0764]">Messages & Enquiries</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">In-app direct communication with landlords &
                            housemates</p>
                    </div>

                    <div class="flex-1 overflow-y-auto divide-y divide-slate-100">
                        @forelse($conversations as $convo)
                            @php
                                $otherUser = $convo->sender_id === Auth::id() ? $convo->receiver : $convo->sender;
                                $lastMsg = $convo->messages->last();
                                $isActive = $activeConversation && $activeConversation->id === $convo->id;
                            @endphp
                            <a href="{{ route('chat.show', $convo->id) }}"
                                class="flex items-center gap-3 p-4 transition hover:bg-slate-100 {{ $isActive ? 'bg-purple-50/70 border-l-4 border-[#6b21a8]' : '' }}">
                                <div
                                    class="w-10 h-10 rounded-full bg-[#3b0764] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($otherUser->name, 0, 2)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $otherUser->name }}</p>
                                        <span class="text-[10px] text-slate-400">
                                            {{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}
                                        </span>
                                    </div>
                                    <p class="text-[10px] text-slate-500 capitalize">{{ $otherUser->role }}</p>
                                    <p class="text-xs text-slate-500 truncate mt-1">
                                        {{ $lastMsg ? Str::limit($lastMsg->body, 35) : 'Start conversation...' }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center text-slate-400 text-xs">
                                <p>No conversations yet.</p>
                                <p class="mt-1 text-[11px]">Enquire a house or connect with a housemate to start
                                    chatting.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Right Pane: Active Chat Room (8 Columns) -->
                <div class="md:col-span-8 flex flex-col bg-white" x-data="{ hasInquiry: {{ $inquiryData ? 'true' : 'false' }} }">
                    @if ($activeConversation)
                        @php
                            $chatPartner =
                                $activeConversation->sender_id === Auth::id()
                                    ? $activeConversation->receiver
                                    : $activeConversation->sender;
                        @endphp

                        <!-- Active Chat Header -->
                        <div class="p-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/50">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($chatPartner->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800">{{ $chatPartner->name }}</h3>
                                    <span
                                        class="text-[10px] font-semibold text-slate-500 capitalize bg-slate-200/80 px-2 py-0.5 rounded">
                                        {{ $chatPartner->role }} &bull;
                                        {{ $chatPartner->phone_number ?? 'UiTM Student' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Messages Timeline -->
                        <div x-init="$el.scrollTop = $el.scrollHeight"
                            class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50/30 flex flex-col">
                            @forelse($activeConversation->messages as $msg)
                                @php $isMe = ($msg->user_id === Auth::id()); @endphp
                                <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                                    <div
                                        class="max-w-[80%] rounded-2xl px-4 py-2.5 text-xs shadow-sm {{ $isMe ? 'bg-[#3b0764] text-white rounded-br-none' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-none' }}">
                                        <div class="leading-relaxed whitespace-pre-line text-xs">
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
                                    <p class="text-[11px] mt-0.5">Type your message below to start this conversation.
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Shopee-Style Floating Item Preview (Shows above input, not yet in database) -->
                        @if ($inquiryData)
                            <div x-show="hasInquiry"
                                class="px-4 py-2.5 bg-purple-50 border-t border-purple-100 flex items-center justify-between gap-3 shadow-inner">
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
                                        <p class="text-[11px] text-slate-500 truncate">{{ $inquiryData['subtitle'] }}
                                        </p>
                                    </div>
                                </div>
                                <button type="button" @click="hasInquiry = false" title="Remove reference"
                                    class="text-slate-400 hover:text-rose-600 font-bold text-sm px-2">
                                    &times;
                                </button>
                            </div>
                        @endif

                        <!-- Chat Input Box -->
                        <div class="p-3 border-t border-slate-200 bg-white">
                            <form action="{{ route('chat.send', $activeConversation->id) }}" method="POST"
                                class="flex items-center gap-2">
                                @csrf

                                <!-- Hidden payload passed only if floating card is still active -->
                                @if ($inquiryData)
                                    <input type="hidden" name="inquiry_context" :disabled="!hasInquiry"
                                        value="{{ $inquiryData['text_payload'] }}">
                                @endif

                                <input type="text" name="body" placeholder="Type your message here..." required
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
                            <p class="text-xs text-slate-400 mt-1">Choose a user from the left list to begin messaging.
                            </p>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
