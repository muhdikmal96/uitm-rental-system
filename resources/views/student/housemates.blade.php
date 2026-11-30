<x-app-layout>
    <!-- Alpine.js State: Preferences modal & House Details Modal -->
    <div x-data="{
        modalOpen: false,
        detailsModalOpen: false,
        applyModalOpen: false,
        selectedRoom: null,
        activeProp: { images: [], room_list: [], latitude: null, longitude: null },
        activeImageIndex: 0,
        appCheckIn: '',
        appTermMonths: 6,
        get todayDate() {
            const now = new Date();
            return now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
        },
        get computedEndDate() {
            if (!this.appCheckIn) return 'Select start date';
            const parts = this.appCheckIn.split('-');
            const d = new Date(parts[0], parts[1] - 1, parts[2]);
            d.setMonth(d.getMonth() + parseInt(this.appTermMonths));
            d.setDate(d.getDate() - 1);
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        },
        onCheckInChange() {},
        next() {
            if (this.activeProp && this.activeProp.images && this.activeProp.images.length > 0) {
                this.activeImageIndex = (this.activeImageIndex + 1) % this.activeProp.images.length;
            }
        },
        prev() {
            if (this.activeProp && this.activeProp.images && this.activeProp.images.length > 0) {
                this.activeImageIndex = (this.activeImageIndex - 1 + this.activeProp.images.length) % this.activeProp.images.length;
            }
        },
        openHouseDetails(prop) {
            if (!prop) return;
            this.activeProp = prop;
            this.activeImageIndex = 0;
            this.detailsModalOpen = true;
        },
        init() {
            this.$watch('detailsModalOpen', (isOpen) => {
                if (isOpen) {
                    this.$nextTick(() => {
                        setTimeout(() => {
                            if (window.renderPropertyModalMap) {
                                window.renderPropertyModalMap(this.activeProp.latitude, this.activeProp.longitude, this.activeProp.title);
                            }
                        }, 150);
                    });
                }
            });
        }
    }"
        @keydown.escape.window="if(applyModalOpen) { applyModalOpen = false; } else if(detailsModalOpen) { detailsModalOpen = false; } else if(modalOpen) { modalOpen = false; }"
        @keydown.arrow-right.window="if(detailsModalOpen) next()" @keydown.arrow-left.window="if(detailsModalOpen) prev()"
        class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>👥</span>
                        <span class="tracking-wide uppercase">{{ !empty($isFull) ? 'Room Quota Filled' : (!empty($isHost) ? 'Room Vacancy Available' : 'Housemate Matching Portal') }}</span>
                        <span class="text-purple-300 font-normal">&bull; UiTM Kampus Jasin</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        @if (!empty($isFull))
                            Room Full Capacity
                        @elseif (!empty($isHost))
                            Find Roommates for Your Vacant Room Slot
                        @else
                            Find Compatible Housemates
                        @endif
                    </h1>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <button type="button" @click="modalOpen = true"
                        class="px-4 py-2.5 bg-white hover:bg-purple-50 text-[#3b0764] text-xs font-bold rounded-xl shadow-sm transition inline-flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>{{ $myProfile ? 'My Habits & Preferences' : 'Set Up Preferences' }}</span>
                    </button>
                </div>
            </div>

            <!-- Flash Status Alert (Disappears after 3 seconds) -->
            @if (session('success'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold text-rose-800">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Setup Reminder if Profile not configured yet -->
            @if (!$myProfile)
                <div
                    class="bg-purple-50 border border-purple-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-purple-950">Complete Your Lifestyle Profile</h3>
                            <p class="text-xs text-purple-800 mt-0.5">
                                Answer a few quick questions about your living habits to find compatible roommates.
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="modalOpen = true"
                        class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-xl shadow-sm transition whitespace-nowrap self-start sm:self-center cursor-pointer">
                        Set Up Now
                    </button>
                </div>
            @endif

            <!-- Candidate Matching Cards Grid -->
            @if (!empty($isFull))
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-sm space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto space-y-1">
                        <h3 class="text-sm font-extrabold text-slate-900">Your Room is Fully Occupied</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            All {{ $myActiveRoom?->capacity ?? 2 }} slots in {{ $myActiveRoom?->room_name ?? 'your room' }} at {{ $myActiveRoom?->property?->title ?? 'your residence' }} are actively filled ({{ $myActiveRoom?->tenants->count() ?? 2 }}/{{ $myActiveRoom?->capacity ?? 2 }} occupants). You do not have any vacant slots to fill.
                        </p>
                    </div>
                    <a href="{{ route('student.accommodation') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-sm transition">
                        <span>View My Accommodation</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @elseif ($candidates->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                    <div
                        class="w-12 h-12 rounded-full bg-purple-50 text-[#3b0764] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">No housemate profiles found yet</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        @if (!empty($isHost))
                            No other students are currently looking for shared accommodation matching your criteria. Check back soon.
                        @else
                            {{ $myProfile ? 'No active rooms with vacancies match your criteria right now. Check back soon.' : 'Set up your living habits above to discover compatible housemates.' }}
                        @endif
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($candidates as $candidate)
                        @php $isHighlighted = (request('highlight') == $candidate->user_id); @endphp
                        <div id="candidate-{{ $candidate->user_id }}"
                            class="bg-white rounded-2xl border p-5 sm:p-6 shadow-sm hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between space-y-4 {{ $isHighlighted ? 'border-purple-600 ring-4 ring-purple-600/20 shadow-lg' : 'border-slate-200/90' }}">

                            <!-- Candidate Header -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($candidate->user->avatar)
                                        <img src="{{ $candidate->user->avatar }}" alt="{{ $candidate->user->name }}"
                                            class="w-12 h-12 rounded-xl object-cover flex-shrink-0 shadow-sm border border-slate-200">
                                    @else
                                        <div
                                            class="w-12 h-12 rounded-xl bg-purple-700 text-white font-extrabold text-sm flex items-center justify-center flex-shrink-0 shadow-sm">
                                            {{ strtoupper(substr($candidate->user->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="text-sm font-extrabold text-slate-900 truncate">{{ $candidate->user->name }}</h3>
                                            @if($isHighlighted)
                                                <span class="text-[9px] font-black bg-purple-700 text-white px-2 py-0.5 rounded-md uppercase tracking-wider flex-shrink-0">
                                                    ★ Selected From Chat
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span
                                                class="text-[10px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                                                {{ $candidate->course_code }}
                                            </span>
                                            <span
                                                class="text-[10px] font-bold bg-purple-50 text-purple-700 px-2 py-0.5 rounded">
                                                Part {{ $candidate->part_number }}
                                            </span>
                                            <span
                                                class="text-[10px] font-bold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded flex items-center gap-1">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Student
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Compatibility Pill -->
                                <div class="flex-shrink-0">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-black tracking-wide border
                                        {{ $candidate->compatibility_score >= 80 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                        {{ $candidate->compatibility_score >= 60 && $candidate->compatibility_score < 80 ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : '' }}
                                        {{ $candidate->compatibility_score < 60 ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}">
                                        {{ $candidate->compatibility_score }}% Match
                                    </span>
                                </div>
                            </div>

                            <!-- Accommodation & Room Info -->
                            @if (!empty($candidate->is_searcher))
                                <div class="p-3.5 bg-gradient-to-r from-purple-50/80 to-indigo-50/80 border border-purple-200/90 rounded-xl flex items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center flex-shrink-0 shadow-2xs">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="font-extrabold text-purple-950 block truncate">Looking for Accommodation</span>
                                            <span class="text-[11px] text-purple-800/80 block truncate">Seeking a shared room slot near UiTM campus</span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 bg-white border border-purple-200 text-purple-900 text-[10px] font-black rounded-lg shadow-2xs whitespace-nowrap">
                                        Active Searcher
                                    </span>
                                </div>
                            @else
                                <div
                                    class="p-3.5 bg-slate-50 border border-slate-150 rounded-xl space-y-2.5 text-xs text-slate-600">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="font-extrabold text-slate-800 block truncate">
                                                    {{ $candidate->property_payload['title'] ?? 'Verified Accommodation' }}
                                                </span>
                                                @if(!empty($candidate->property_payload['distance']))
                                                    <span class="text-[11px] text-slate-500 block">
                                                        {{ $candidate->property_payload['distance'] }} KM from UiTM Campus
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        @if(!empty($candidate->property_payload))
                                            <button type="button"
                                                @click="openHouseDetails({{ json_encode($candidate->property_payload) }})"
                                                class="px-3 py-1.5 bg-white border border-purple-200 hover:border-purple-400 hover:bg-purple-50 text-purple-800 rounded-lg text-xs font-bold shadow-2xs transition whitespace-nowrap self-start sm:self-center flex items-center gap-1.5 cursor-pointer">
                                                <span>View House</span>
                                                <span aria-hidden="true">&rarr;</span>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Current Room Information for this Student Candidate -->
                                    <div class="pt-2 border-t border-slate-200/60 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Occupied Room:</span>
                                            @if($candidate->current_room)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    <svg class="w-3 h-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                                    </svg>
                                                    {{ $candidate->current_room->room_name }}
                                                </span>
                                                <span class="text-[10px] font-semibold text-slate-500">
                                                    ({{ $candidate->current_room->tenants->count() }}/{{ $candidate->current_room->capacity }}
                                                    @php $vacant = max(0, $candidate->current_room->capacity - $candidate->current_room->tenants->count()); @endphp
                                                    @if($vacant > 0)
                                                        &bull; <span class="text-emerald-600 font-bold">{{ $vacant }} slot{{ $vacant > 1 ? 's' : '' }} left</span>
                                                    @else
                                                        &bull; <span class="text-amber-600 font-bold">Full</span>
                                                    @endif
                                                    )
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">
                                                    Open to any room
                                                </span>
                                            @endif
                                        </div>

                                        @if($candidate->current_room && ($candidate->current_room->capacity - $candidate->current_room->tenants->count()) > 0 && !empty($candidate->property_payload))
                                            @php
                                                $roomData = collect($candidate->property_payload['room_list'])->firstWhere('id', $candidate->current_room->id);
                                            @endphp
                                            @if($roomData)
                                                <button type="button"
                                                    @click="activeProp = {{ json_encode($candidate->property_payload) }}; selectedRoom = {{ json_encode($roomData) }}; appCheckIn = ''; appTermMonths = 6; applyModalOpen = true"
                                                    class="text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg transition inline-flex items-center gap-1 cursor-pointer">
                                                    <span>Apply This Room</span>
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Living Habits Breakdown -->
                            <div class="space-y-2 pt-1 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Living Habits
                                    </span>
                                    @php
                                        $matchCount = collect($candidate->match_details)->filter(fn($d) => ($d['status'] ?? '') === 'Match')->count();
                                    @endphp
                                    <span class="text-[11px] text-slate-400">
                                        <span class="font-bold text-emerald-600">{{ $matchCount }}/8</span> habits in common
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    @php
                                        $habitConfigs = [
                                            'sleeping' => ['icon' => '🌙', 'name' => 'Sleep'],
                                            'cleanliness' => ['icon' => '✨', 'name' => 'Cleanliness'],
                                            'smoking' => ['icon' => '🚭', 'name' => 'Smoking'],
                                            'study' => ['icon' => '📚', 'name' => 'Study'],
                                            'ac' => ['icon' => '❄️', 'name' => 'Air-Cond'],
                                            'guest' => ['icon' => '👥', 'name' => 'Guests'],
                                            'cooking' => ['icon' => '🍳', 'name' => 'Cooking'],
                                            'transport' => ['icon' => '🛵', 'name' => 'Commute'],
                                        ];
                                    @endphp

                                    @foreach ($habitConfigs as $key => $meta)
                                        @php
                                            $item = $candidate->match_details[$key] ?? null;
                                            $isMatch = ($item['status'] ?? '') === 'Match';
                                        @endphp
                                        <div class="flex items-center gap-2 p-2 rounded-xl border text-xs transition {{ $isMatch ? 'bg-emerald-50/60 border-emerald-200/80 text-emerald-950' : 'bg-slate-50 border-slate-200/70 text-slate-700' }}">
                                            <span class="text-sm select-none">{{ $meta['icon'] }}</span>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[10px] font-semibold {{ $isMatch ? 'text-emerald-700' : 'text-slate-400' }} block truncate">
                                                        {{ $meta['name'] }}
                                                    </span>
                                                    @if($isMatch)
                                                        <span class="text-[10px] font-bold text-emerald-600 flex items-center ml-1">✓</span>
                                                    @endif
                                                </div>
                                                <p class="font-semibold text-[11px] truncate {{ $isMatch ? 'text-emerald-900' : 'text-slate-700' }}" title="{{ $item['label'] ?? '' }}">
                                                    {{ $item['label'] ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Connect via Chat Button -->
                            <div class="pt-1">
                                <a href="{{ route('chat.start', ['receiverId' => $candidate->user_id, 'type' => 'housemate', 'ref_id' => $candidate->id]) }}"
                                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 bg-purple-700 hover:bg-purple-800 text-white rounded-xl text-xs font-bold shadow-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>{{ !empty($isHost) ? 'Chat & Invite to Room →' : 'Chat with ' . explode(' ', $candidate->user->name)[0] }}</span>
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

        </div>

        <!-- House Details Modal Popup (Modern 2-Column Spacious Experience) -->
        <div x-show="detailsModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-md p-3 sm:p-5"
            @click.self="detailsModalOpen = false">
            <div class="bg-white rounded-3xl max-w-5xl w-full shadow-2xl overflow-hidden border border-slate-200/80 flex flex-col max-h-[92vh]">

                <!-- Modal Sticky Header Bar -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white z-10 flex-shrink-0">
                    <div class="space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[10px] font-black px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                UPNR Verified Accommodation
                            </span>
                        </div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight" x-text="activeProp.title"></h3>
                        <p class="text-xs text-slate-500 flex items-center gap-1 truncate max-w-xl">
                            <svg class="w-3.5 h-3.5 text-purple-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span x-text="activeProp.address"></span>
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Monthly Rent</span>
                            <span class="text-lg font-black text-[#3b0764]">RM <span x-text="activeProp.rent"></span></span>
                        </div>
                        <button type="button" @click="detailsModalOpen = false"
                            class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition font-bold text-base cursor-pointer">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- Modal Body: 2-Column Responsive Layout -->
                <div class="p-6 overflow-y-auto space-y-6 lg:space-y-0 lg:grid lg:grid-cols-12 lg:gap-6 flex-1">

                    <!-- Left Column: Media & Map (7 cols) -->
                    <div class="lg:col-span-7 space-y-5">

                        <!-- Main Photo Gallery Slider -->
                        <div class="space-y-2.5">
                            <div class="aspect-[16/10] bg-slate-100 rounded-2xl overflow-hidden relative border border-slate-200/80 shadow-inner group flex items-center justify-center">

                                <!-- Active Main Image -->
                                <template x-if="activeProp.images && activeProp.images.length > 0">
                                    <img :src="activeProp.images[activeImageIndex]" :alt="activeProp.title"
                                        class="w-full h-full object-cover transition-opacity duration-300">
                                </template>

                                <!-- Empty State -->
                                <template x-if="!activeProp.images || activeProp.images.length === 0">
                                    <div class="text-center p-6 text-slate-400">
                                        <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-xs font-semibold">No listing photos uploaded</p>
                                    </div>
                                </template>

                                <!-- Navigation Arrow: Previous (Left) -->
                                <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                                    @click.stop="prev()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg backdrop-blur-md transition-all duration-200 hover:scale-105 z-20 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <!-- Navigation Arrow: Next (Right) -->
                                <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                                    @click.stop="next()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg backdrop-blur-md transition-all duration-200 hover:scale-105 z-20 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <!-- Modern Glassmorphic Counter Badge -->
                                <template x-if="activeProp.images && activeProp.images.length > 1">
                                    <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-md z-20 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span x-text="'Photo ' + (activeImageIndex + 1) + ' of ' + activeProp.images.length"></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Clickable Thumbnails Row -->
                            <template x-if="activeProp.images && activeProp.images.length > 1">
                                <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-thin">
                                    <template x-for="(imgUrl, idx) in activeProp.images" :key="idx">
                                        <button type="button" @click="activeImageIndex = idx"
                                            :class="activeImageIndex === idx ? 'ring-2 ring-purple-600 opacity-100 scale-102 shadow-sm' : 'opacity-60 hover:opacity-100'"
                                            class="w-16 h-12 rounded-xl overflow-hidden border border-slate-200 flex-shrink-0 transition-all cursor-pointer">
                                            <img :src="imgUrl" class="w-full h-full object-cover">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Video Tour Section (If Available) -->
                        <template x-if="activeProp.video">
                            <div class="space-y-1.5 p-3 bg-slate-50 border border-slate-200/80 rounded-2xl">
                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 uppercase tracking-wide">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Video Walkthrough / Tour</span>
                                </div>
                                <div class="rounded-xl overflow-hidden border border-slate-200 bg-black">
                                    <video :src="activeProp.video" controls class="w-full max-h-52 object-contain"></video>
                                </div>
                            </div>
                        </template>

                        <!-- Pinned Location & Campus Commute Route Map -->
                        <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Location & Campus Commute</span>
                                    <span id="modalRouteDistanceBadge" class="text-xs font-bold text-[#3b0764] mt-0.5 inline-block">
                                        Calculating road route to UiTM Jasin...
                                    </span>
                                </div>
                                <a :href="(activeProp.latitude && activeProp.longitude) ? ('https://www.google.com/maps/dir/?api=1&origin=2.2227,102.4514&destination=' + activeProp.latitude + ',' + activeProp.longitude + '&travelmode=driving') : ('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(activeProp.address || 'UiTM Kampus Jasin'))"
                                    target="_blank" rel="noopener noreferrer"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl flex items-center gap-1.5 shadow-sm transition whitespace-nowrap self-start sm:self-auto cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    <span>Open in Google Maps &nearr;</span>
                                </a>
                            </div>

                            <!-- Map Canvas Container -->
                            <div class="relative w-full h-48 sm:h-56 rounded-xl border border-slate-200 overflow-hidden shadow-inner bg-slate-100">
                                <div id="modalPropertyMap" class="w-full h-full"></div>
                                <div class="absolute bottom-2 left-2 bg-slate-900/80 backdrop-blur-sm text-white text-[10px] font-semibold px-2.5 py-1 rounded-md shadow pointer-events-none z-10 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <span>Destination: UiTM Cawangan Melaka Kampus Jasin</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: Specs, Rooms & Actions (5 cols) -->
                    <div class="lg:col-span-5 space-y-4 flex flex-col justify-between">

                        <div class="space-y-4">
                            <!-- Quick Price & Financial Card -->
                            <div class="bg-gradient-to-br from-purple-50/80 via-indigo-50/40 to-slate-50 border border-purple-100 rounded-2xl p-4 space-y-3 shadow-xs">
                                <div class="flex items-baseline justify-between">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Whole Unit Rental</span>
                                        <div class="flex items-baseline gap-1 mt-0.5">
                                            <span class="text-2xl font-black text-[#3b0764]">RM <span x-text="activeProp.rent"></span></span>
                                            <span class="text-xs font-semibold text-slate-500">/ month</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Est. Share</span>
                                        <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100/60 px-2 py-0.5 rounded-md mt-0.5 inline-block">
                                            ~RM <span x-text="activeProp.est_share || Math.round((parseInt(activeProp.rent ? activeProp.rent.replace(/,/g, '') : 1000) || 1000) / ((parseInt(activeProp.rooms_count) || 3) * 2))"></span> / pax
                                        </span>
                                    </div>
                                </div>

                                <!-- 3 Key Highlights Grid -->
                                <div class="grid grid-cols-3 gap-2 pt-2 border-t border-purple-100/70 text-center">
                                    <div class="p-2 bg-white/80 rounded-xl border border-purple-100/50 shadow-2xs">
                                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Campus</span>
                                        <p class="font-bold text-slate-800 text-xs mt-0.5"><span x-text="activeProp.distance"></span> KM</p>
                                    </div>
                                    <div class="p-2 bg-white/80 rounded-xl border border-purple-100/50 shadow-2xs">
                                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Bedrooms</span>
                                        <p class="font-bold text-slate-800 text-xs mt-0.5"><span x-text="activeProp.rooms_count"></span> Rooms</p>
                                    </div>
                                    <div class="p-2 bg-white/80 rounded-xl border border-purple-100/50 shadow-2xs">
                                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Furnishing</span>
                                        <p class="font-bold text-slate-800 text-xs mt-0.5 truncate" x-text="activeProp.furnishing"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Available Rooms in This House -->
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[#3b0764]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                        </svg>
                                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">Available Rooms</h4>
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Instant Application</span>
                                </div>

                                <!-- Empty State for Rooms -->
                                <template x-if="!activeProp.room_list || activeProp.room_list.length === 0">
                                    <div class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-2xl text-center">
                                        <p class="text-xs text-slate-500 font-medium">
                                            Individual room slots are not yet configured. Please chat with the landlord for room inquiries.
                                        </p>
                                    </div>
                                </template>

                                <!-- Populated Rooms List -->
                                <template x-if="activeProp.room_list && activeProp.room_list.length > 0">
                                    <div class="space-y-2 max-h-56 overflow-y-auto pr-0.5 scrollbar-thin">
                                        <template x-for="room in activeProp.room_list" :key="room.id">
                                            <div class="p-3 bg-white border border-slate-200 hover:border-purple-200 rounded-2xl flex items-center justify-between gap-3 shadow-2xs transition">
                                                <div class="space-y-0.5 min-w-0">
                                                    <div class="flex items-center gap-1.5">
                                                        <p class="font-extrabold text-slate-800 text-xs truncate" x-text="room.room_name"></p>
                                                        <template x-if="room.is_candidate_room">
                                                            <span class="bg-purple-100 text-[#3b0764] text-[9px] font-black px-1.5 py-0.5 rounded-full border border-purple-200">
                                                                Occupied by <span x-text="activeProp.candidate_name"></span>
                                                            </span>
                                                        </template>
                                                    </div>
                                                    <p class="text-[10px] text-slate-400 flex items-center gap-1">
                                                        <span>Capacity:</span>
                                                        <strong class="text-slate-700" x-text="(room.tenants ? room.tenants.length : 0) + ' / ' + room.capacity + ' Occupants'"></strong>
                                                        <template x-if="room.vacancies_count > 0">
                                                            <span class="text-emerald-700 font-bold ml-1" x-text="'(' + room.vacancies_count + ' left)'"></span>
                                                        </template>
                                                    </p>
                                                </div>

                                                <button type="button"
                                                    @click="selectedRoom = room; appCheckIn = ''; appTermMonths = 6; applyModalOpen = true"
                                                    class="px-3.5 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-xl shadow-xs transition flex-shrink-0 cursor-pointer">
                                                    Apply Room
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Sticky Action Footer: Chat with Housemate & Landlord -->
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a :href="'{{ url('chat/start') }}/' + activeProp.candidate_user_id + '?type=housemate&ref_id=' + (activeProp.id || '')"
                                    class="w-full py-2.5 px-3 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-2xl shadow-md transition flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span class="truncate">Chat with <span x-text="activeProp.candidate_name || 'Housemate'"></span></span>
                                </a>

                                <a :href="'{{ url('chat/start') }}/' + activeProp.landlord_id + '?type=property&ref_id=' + activeProp.id"
                                    class="w-full py-2.5 px-3 bg-white border border-purple-200 hover:border-purple-400 text-[#3b0764] hover:bg-purple-50 text-xs font-bold rounded-2xl shadow-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4 text-[#3b0764] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span>Chat Landlord</span>
                                </a>
                            </div>
                            <p class="text-[10px] text-center text-slate-400">
                                Connect directly with verified student housemate or unit landlord
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Room Tenancy Application Modal -->
        <div x-show="applyModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4"
            @click.self="applyModalOpen = false">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                
                <!-- Modal Header with Back Arrow Navigation -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <button type="button" 
                            @click.stop="applyModalOpen = false"
                            class="w-8 h-8 flex items-center justify-center text-slate-500 hover:text-[#3b0764] hover:bg-purple-100/70 rounded-full transition cursor-pointer"
                            title="Back">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </button>
                        <span class="text-[10px] font-bold uppercase text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                            Room Tenancy Application
                        </span>
                    </div>
                    <button type="button" 
                        @click.stop="applyModalOpen = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer"
                        title="Close">&times;</button>
                </div>

                <!-- House & Selected Room Context Summary -->
                <div class="p-3.5 bg-gradient-to-r from-purple-50/80 to-slate-50 border border-purple-100 rounded-xl space-y-1.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h4 class="font-extrabold text-slate-900 text-xs truncate" x-text="activeProp.title || 'Verified Accommodation'"></h4>
                            <p class="text-[11px] text-slate-500 truncate" x-text="activeProp.address || 'UiTM Off-Campus'"></p>
                        </div>
                        <span class="text-[11px] font-black text-[#3b0764] bg-white px-2.5 py-1 rounded-lg border border-purple-200 shadow-2xs whitespace-nowrap"
                            x-text="selectedRoom ? selectedRoom.room_name : 'Selected Room'"></span>
                    </div>
                    <div class="flex items-center justify-between text-[11px] pt-1.5 border-t border-purple-100/80 text-slate-600">
                        <span class="flex items-center gap-1">
                            <span class="text-slate-400">Landlord:</span>
                            <strong class="text-slate-800" x-text="activeProp.landlord_name || 'Verified Landlord'"></strong>
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="text-slate-400">Monthly Rent:</span>
                            <strong class="text-[#3b0764] font-black" x-text="'RM ' + (activeProp.rent || activeProp.price || 0) + ' / mo'"></strong>
                        </span>
                    </div>
                </div>

                <form action="{{ route('rental.applications.store') }}" method="POST"
                    @submit="if(appCheckIn && appCheckIn < todayDate) { $event.preventDefault(); alert('Start date cannot be in the past.'); }"
                    class="space-y-3.5 text-xs">
                    @csrf
                    <input type="hidden" name="room_id" :value="selectedRoom ? selectedRoom.id : ''">

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Tenancy Start Date *</label>
                            <input type="date" name="check_in_date" required 
                                :min="todayDate"
                                x-model="appCheckIn"
                                @change="onCheckInChange()"
                                @input="onCheckInChange()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Tenancy Duration *</label>
                            <select name="term_months" x-model="appTermMonths" @change="onCheckInChange()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                <option value="6">6 Months (1 Semester)</option>
                                <option value="12">12 Months (1 Academic Year)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Computed Lease Schedule & Continuous Holiday Rent Policy -->
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 font-medium">Computed Lease End Date:</span>
                            <strong class="text-purple-950 font-bold" x-text="computedEndDate"></strong>
                        </div>
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 font-medium">Monthly Billing Schedule:</span>
                            <span class="font-bold text-slate-700" x-text="appTermMonths + ' monthly payments'"></span>
                        </div>
                        <div class="pt-1.5 border-t border-slate-200/60 text-[10px] text-amber-900 bg-amber-50/80 p-2 rounded-lg border border-amber-200">
                            <strong>Continuous Rent Policy:</strong> Rent is payable every month throughout the agreed tenancy, including semester breaks and holidays, even when you are away.
                        </div>
                    </div>

                    <div class="p-3 bg-purple-50/50 border border-purple-200 rounded-xl">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_private" value="1"
                                class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                            <div>
                                <span class="font-bold text-slate-800 block">Conquer Private Room</span>
                                <span class="text-[10px] text-slate-500 block">Take the entire room individually (pays double share).</span>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Message to Landlord (Optional)</label>
                        <textarea name="message" rows="2" placeholder="Introduce yourself (e.g., semester, faculty, habits)..."
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600"></textarea>
                    </div>

                    <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                        <button type="submit"
                            class="px-6 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white font-bold rounded-xl shadow transition cursor-pointer text-xs">
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lifestyle Preference Modal -->
        <div x-show="modalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false"
                class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">

                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-sm font-black text-[#3b0764] uppercase tracking-wide">
                            My Living Habits & Preferences
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Tell potential housemates about your daily lifestyle and habits.</p>
                    </div>
                    <button type="button" @click="modalOpen = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('housemates.store') }}" class="space-y-5 text-xs">
                    @csrf

                    <!-- Section A: Student Academic Profile -->
                    <div>
                        <h4 class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-2.5">
                            Your Academic Profile
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <!-- Institutional Gender Field -->
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Gender *</label>
                                <input type="text"
                                    value="{{ ucfirst(Auth::user()->gender ?? $myProfile?->gender ?? 'Male') }}"
                                    readonly
                                    class="w-full text-xs rounded-xl border-slate-300 bg-slate-50 text-slate-700 font-medium cursor-not-allowed py-2.5 px-3">
                                <input type="hidden" name="gender"
                                    value="{{ strtolower(Auth::user()->gender ?? $myProfile?->gender ?? 'male') }}">
                            </div>

                            <!-- Course Code -->
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Course Code *</label>
                                <input type="text" name="course_code" required
                                    value="{{ old('course_code', $myProfile?->course_code ?? 'CS266') }}"
                                    placeholder="e.g. CS266, CDCS240"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 py-2.5 px-3">
                            </div>

                            <!-- Current Part / Semester -->
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Current Part / Semester *</label>
                                <input type="number" name="part_number" min="1" max="10" required
                                    value="{{ old('part_number', $myProfile?->part_number ?? 5) }}"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 py-2.5 px-3">
                            </div>

                            <!-- Hidden default fallbacks for profile integrity -->
                            <input type="hidden" name="roommates_needed" value="{{ $myProfile?->roommates_needed ?? 1 }}">
                            <input type="hidden" name="target_unit" value="{{ $myProfile?->target_unit ?? '' }}">
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Section B: Living Habits & Preferences -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="text-[11px] font-black uppercase tracking-wider text-slate-400">
                                Living Habits & Preferences
                            </h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Set your habits and select importance (Low, Medium, High) to help find compatible roommates.
                            </p>
                        </div>

                        <!-- 1. Sleeping Routine -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">1. Sleeping Routine / Rest Schedule</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_sleeping" value="1" class="peer sr-only"
                                                {{ old('weight_sleeping', $myProfile?->weight_sleeping ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_sleeping" value="2" class="peer sr-only"
                                                {{ old('weight_sleeping', $myProfile?->weight_sleeping ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_sleeping" value="3" class="peer sr-only"
                                                {{ old('weight_sleeping', $myProfile?->weight_sleeping ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="sleeping_routine" value="early_bird" required
                                        {{ old('sleeping_routine', $myProfile?->sleeping_routine ?? 'early_bird') === 'early_bird' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Early Bird (Before 12 AM)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="sleeping_routine" value="night_owl"
                                        {{ old('sleeping_routine', $myProfile?->sleeping_routine) === 'night_owl' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Night Owl (After 12 AM)</span>
                                </label>
                            </div>
                        </div>

                        <!-- 2. Cleanliness -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">2. Cleanliness Tolerance & Shared Spaces</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_cleanliness" value="1" class="peer sr-only"
                                                {{ old('weight_cleanliness', $myProfile?->weight_cleanliness ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_cleanliness" value="2" class="peer sr-only"
                                                {{ old('weight_cleanliness', $myProfile?->weight_cleanliness ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_cleanliness" value="3" class="peer sr-only"
                                                {{ old('weight_cleanliness', $myProfile?->weight_cleanliness ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cleanliness_level" value="strict" required
                                        {{ old('cleanliness_level', $myProfile?->cleanliness_level ?? 'strict') === 'strict' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Strict (Organised & Daily Clean)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cleanliness_level" value="moderate"
                                        {{ old('cleanliness_level', $myProfile?->cleanliness_level) === 'moderate' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Moderate (Relaxed Schedule)</span>
                                </label>
                            </div>
                        </div>

                        <!-- 3. Smoking/Vaping -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">3. Smoking or Vaping Habits</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_smoking" value="1" class="peer sr-only"
                                                {{ old('weight_smoking', $myProfile?->weight_smoking ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_smoking" value="2" class="peer sr-only"
                                                {{ old('weight_smoking', $myProfile?->weight_smoking ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_smoking" value="3" class="peer sr-only"
                                                {{ old('weight_smoking', $myProfile?->weight_smoking ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="smoking_vaping" value="strictly_no" required
                                        {{ old('smoking_vaping', $myProfile?->smoking_vaping ?? 'strictly_no') === 'strictly_no' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Strictly Non-Smoker</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="smoking_vaping" value="yes"
                                        {{ old('smoking_vaping', $myProfile?->smoking_vaping) === 'yes' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Smoker / Vaper</span>
                                </label>
                            </div>
                        </div>

                        <!-- 4. Study Environment -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">4. Study Environment & Noise Tolerance</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_study" value="1" class="peer sr-only"
                                                {{ old('weight_study', $myProfile?->weight_study ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_study" value="2" class="peer sr-only"
                                                {{ old('weight_study', $myProfile?->weight_study ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_study" value="3" class="peer sr-only"
                                                {{ old('weight_study', $myProfile?->weight_study ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="study_environment" value="silent" required
                                        {{ old('study_environment', $myProfile?->study_environment ?? 'silent') === 'silent' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Silent / Strict Focus</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="study_environment" value="moderate"
                                        {{ old('study_environment', $myProfile?->study_environment) === 'moderate' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Ambient / Music OK</span>
                                </label>
                            </div>
                        </div>

                        <!-- 5. Air-Cond / Electricity -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">5. Air Conditioner & TNB Bill Sharing</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_ac" value="1" class="peer sr-only"
                                                {{ old('weight_ac', $myProfile?->weight_ac ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_ac" value="2" class="peer sr-only"
                                                {{ old('weight_ac', $myProfile?->weight_ac ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_ac" value="3" class="peer sr-only"
                                                {{ old('weight_ac', $myProfile?->weight_ac ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="ac_usage" value="aircond_shared" required
                                        {{ old('ac_usage', $myProfile?->ac_usage ?? 'fan_minimal') === 'aircond_shared' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Air-Cond (Split High Bill)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="ac_usage" value="fan_minimal"
                                        {{ old('ac_usage', $myProfile?->ac_usage ?? 'fan_minimal') === 'fan_minimal' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Fan Only (Energy Saver)</span>
                                </label>
                            </div>
                        </div>

                        <!-- 6. Guest Policy -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">6. Room Guest Policy Preference</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_guest" value="1" class="peer sr-only"
                                                {{ old('weight_guest', $myProfile?->weight_guest ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_guest" value="2" class="peer sr-only"
                                                {{ old('weight_guest', $myProfile?->weight_guest ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_guest" value="3" class="peer sr-only"
                                                {{ old('weight_guest', $myProfile?->weight_guest ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="guest_policy" value="same_gender" required
                                        {{ old('guest_policy', $myProfile?->guest_policy ?? 'same_gender') === 'same_gender' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Same-Gender Guests Allowed</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="guest_policy" value="no_guests"
                                        {{ old('guest_policy', $myProfile?->guest_policy) === 'no_guests' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">No Guests Policy</span>
                                </label>
                            </div>
                        </div>

                        <!-- 7. Cooking Habits -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">7. Cooking & Kitchen Sharing</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_cooking" value="1" class="peer sr-only"
                                                {{ old('weight_cooking', $myProfile?->weight_cooking ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_cooking" value="2" class="peer sr-only"
                                                {{ old('weight_cooking', $myProfile?->weight_cooking ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_cooking" value="3" class="peer sr-only"
                                                {{ old('weight_cooking', $myProfile?->weight_cooking ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cooking_habit" value="frequent" required
                                        {{ old('cooking_habit', $myProfile?->cooking_habit ?? 'light_dining_out') === 'frequent' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Cooks Regularly (Shared Kitchen)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cooking_habit" value="light_dining_out"
                                        {{ old('cooking_habit', $myProfile?->cooking_habit ?? 'light_dining_out') === 'light_dining_out' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Light / Dines Outside</span>
                                </label>
                            </div>
                        </div>

                        <!-- 8. Transportation -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="font-bold text-slate-800 text-xs sm:text-sm">8. Daily Campus Transportation</label>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase hidden sm:inline">Priority:</span>
                                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/90 shadow-2xs">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_transport" value="1" class="peer sr-only"
                                                {{ old('weight_transport', $myProfile?->weight_transport ?? 2) == 1 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Low</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_transport" value="2" class="peer sr-only"
                                                {{ old('weight_transport', $myProfile?->weight_transport ?? 2) == 2 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">Med</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="weight_transport" value="3" class="peer sr-only"
                                                {{ old('weight_transport', $myProfile?->weight_transport ?? 2) == 3 ? 'checked' : '' }}>
                                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-slate-500 transition-all peer-checked:bg-[#581c87] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-slate-800">High</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="transport_mode" value="own_transport" required
                                        {{ old('transport_mode', $myProfile?->transport_mode ?? 'own_transport') === 'own_transport' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Own Vehicle (Car / Motorbike)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="transport_mode" value="need_carpool"
                                        {{ old('transport_mode', $myProfile?->transport_mode) === 'need_carpool' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Needs Carpooling / Tumpang</span>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-4 border-t border-slate-100">
                        <button type="button"
                            @click="$el.closest('form').querySelectorAll('input[name^=weight_][value=\'1\']').forEach(r => r.checked = true)"
                            class="px-3.5 py-2 bg-purple-50 hover:bg-purple-100 text-[#3b0764] border border-purple-200 rounded-xl font-bold text-xs transition cursor-pointer">
                            Reset to Equal Weights
                        </button>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="modalOpen = false"
                                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl font-bold shadow-sm transition cursor-pointer">
                                Save Preferences
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        let modalMap = null;
        let modalPropMarker = null;
        let modalUitmMarker = null;
        let modalDirectionsService = null;
        let modalDirectionsRenderer = null;
        let modalMapInitAttempts = 0;
        const uitmJasinCoords = { lat: 2.2227, lng: 102.4514 };

        function calculateHaversineKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return (R * c * 1.15).toFixed(1);
        }

        function renderModalFallbackCard(mapContainer, badge, propertyLat, propertyLng, title) {
            const directDist = calculateHaversineKm(propertyLat, propertyLng, uitmJasinCoords.lat, uitmJasinCoords.lng);
            if (badge) {
                badge.innerText = `~${directDist} KM to UiTM Kampus Jasin`;
            }

            if (!mapContainer) return;
            mapContainer.innerHTML = `
                <div class="h-full w-full bg-gradient-to-br from-slate-50 to-purple-50 p-4 flex flex-col justify-center items-center text-center space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold shadow-sm">
                        <svg class="w-6 h-6 text-[#3b0764]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-800">${title || 'Pinned Property Location'}</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Coordinates: ${propertyLat.toFixed(4)}, ${propertyLng.toFixed(4)} &bull; ~${directDist} KM from UiTM Kampus Jasin</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <a href="https://www.google.com/maps/dir/?api=1&origin=${propertyLat},${propertyLng}&destination=${uitmJasinCoords.lat},${uitmJasinCoords.lng}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-lg shadow-sm transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Open in Google Maps</span>
                        </a>
                        <a href="https://waze.com/ul?ll=${propertyLat},${propertyLng}&navigate=yes"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-500 hover:bg-sky-600 text-white text-[11px] font-bold rounded-lg shadow-sm transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Open in Waze</span>
                        </a>
                    </div>
                </div>
            `;
        }

        window.renderPropertyModalMap = function(lat, lng, title) {
            const propertyLat = (lat && !isNaN(lat)) ? parseFloat(lat) : 2.2280;
            const propertyLng = (lng && !isNaN(lng)) ? parseFloat(lng) : 102.4480;
            const propCoords = { lat: propertyLat, lng: propertyLng };

            const mapContainer = document.getElementById('modalPropertyMap');
            const badge = document.getElementById('modalRouteDistanceBadge');

            if (window.googleMapsAuthFailed) {
                renderModalFallbackCard(mapContainer, badge, propertyLat, propertyLng, title);
                return;
            }

            if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                modalMapInitAttempts++;
                if (modalMapInitAttempts > 6) {
                    renderModalFallbackCard(mapContainer, badge, propertyLat, propertyLng, title);
                    return;
                }
                setTimeout(() => window.renderPropertyModalMap(lat, lng, title), 250);
                return;
            }

            if (!mapContainer) return;
            if (badge) badge.innerText = 'Calculating driving route...';

            try {
                if (!modalMap) {
                    modalMap = new google.maps.Map(mapContainer, {
                        center: propCoords,
                        zoom: 14.5,
                        mapTypeControl: false,
                        streetViewControl: false,
                        fullscreenControl: false,
                        styles: [
                            { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] }
                        ]
                    });

                    modalDirectionsService = new google.maps.DirectionsService();
                    modalDirectionsRenderer = new google.maps.DirectionsRenderer({
                        map: modalMap,
                        suppressMarkers: true,
                        polylineOptions: {
                            strokeColor: '#7e22ce',
                            strokeWeight: 4.5,
                            strokeOpacity: 0.85
                        }
                    });

                    // UiTM Jasin Campus Marker
                    modalUitmMarker = new google.maps.Marker({
                        position: uitmJasinCoords,
                        map: modalMap,
                        title: 'UiTM Cawangan Melaka Kampus Jasin',
                        icon: {
                            url: 'https://maps.google.com/mapfiles/ms/icons/purple-dot.png'
                        }
                    });

                    const uitmInfo = new google.maps.InfoWindow({
                        content: '<div style="font-weight: 800; font-size: 11px; padding: 2px;">UiTM Cawangan Melaka Kampus Jasin</div>'
                    });
                    modalUitmMarker.addListener('click', () => uitmInfo.open(modalMap, modalUitmMarker));

                    // Property Pin Marker
                    modalPropMarker = new google.maps.Marker({
                        position: propCoords,
                        map: modalMap,
                        title: title || 'Property Location',
                        animation: google.maps.Animation.DROP,
                        icon: {
                            url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png'
                        }
                    });
                } else {
                    modalPropMarker.setPosition(propCoords);
                    modalPropMarker.setTitle(title || 'Property Location');
                    modalMap.setCenter(propCoords);
                }

                // Calculate driving route from property to UiTM Jasin
                modalDirectionsService.route({
                    origin: propCoords,
                    destination: uitmJasinCoords,
                    travelMode: google.maps.TravelMode.DRIVING
                }, function(result, status) {
                    if (status === google.maps.DirectionsStatus.OK) {
                        modalDirectionsRenderer.setDirections(result);
                        const leg = result.routes[0]?.legs[0];
                        if (leg && badge) {
                            badge.innerText = `${(leg.distance.value / 1000).toFixed(1)} KM to UiTM Jasin (${leg.duration.text})`;
                        }

                        // Auto fit bounds to show both property and campus
                        const bounds = new google.maps.LatLngBounds();
                        bounds.extend(propCoords);
                        bounds.extend(uitmJasinCoords);
                        modalMap.fitBounds(bounds, { top: 35, bottom: 35, left: 35, right: 35 });
                    } else {
                        // Straight line distance fallback
                        const straightKm = calculateHaversineKm(propertyLat, propertyLng, uitmJasinCoords.lat, uitmJasinCoords.lng);
                        if (badge) {
                            badge.innerText = `~${straightKm} KM to UiTM Jasin (Direct)`;
                        }
                        modalMap.setCenter(propCoords);
                        modalMap.setZoom(15);
                    }
                });

                setTimeout(() => {
                    if (modalMap) {
                        google.maps.event.trigger(modalMap, 'resize');
                    }
                }, 300);
            } catch (e) {
                console.warn('Failed initializing modal Google Map, falling back:', e);
                renderModalFallbackCard(mapContainer, badge, propertyLat, propertyLng, title);
            }
        };

        @if(request('highlight'))
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    const el = document.getElementById('candidate-{{ request('highlight') }}');
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 250);
            });
        @endif
    </script>
</x-app-layout>
