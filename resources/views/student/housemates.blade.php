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
            const month = Number(parts[1]) - 1 + Number(this.appTermMonths);
            const lastDay = new Date(parts[0], month + 1, 0).getDate();
            const d = new Date(parts[0], month, Math.min(Number(parts[2]), lastDay) - 1);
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
        class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white [overflow-wrap:break-word]">
                        @if (!empty($isFull))
                            Room Full Capacity
                        @elseif (!empty($isHost))
                            Find Roommates for Your Vacant Room Slot
                        @else
                            Find Compatible Housemates
                        @endif
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        @if (!empty($isFull))
                            Your assigned room is currently at full capacity. You can still update your lifestyle preferences anytime.
                        @elseif (!empty($isHost))
                            Browse compatible students to fill the remaining vacancy in your assigned room.
                        @else
                            Match with compatible UiTM students based on study habits, cleanliness, sleep schedule, and lifestyle preferences.
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap shrink-0">
                    <button type="button" @click="modalOpen = true"
                        class="btn-clay-soft px-4 py-2.5 text-xs font-bold rounded-xl inline-flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>{{ $myProfile ? 'Habits & Preferences' : 'Set Up Preferences' }}</span>
                    </button>
                </div>
            </section>

            <!-- Setup Reminder if Profile not configured yet -->
            @if (!$myProfile)
                <div class="animate-enter bg-gradient-to-r from-teal-50 via-[#E3F4F2] to-emerald-50/90 border border-[var(--to-primary)]/35 border-l-4 border-l-[var(--to-primary)] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[var(--to-primary)]/15 text-[var(--to-deep)] border border-[var(--to-primary)]/25 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-xs font-extrabold text-[var(--to-deepest)]">Complete Your Lifestyle Profile</h2>
                            <p class="text-xs text-[var(--to-ink-secondary)] mt-0.5">
                                Answer a few quick questions about your living habits to unlock compatibility scores.
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="modalOpen = true"
                        class="btn-clay-primary px-4 py-2 text-xs font-bold rounded-xl whitespace-nowrap self-start sm:self-center cursor-pointer">
                        Set Up Now
                    </button>
                </div>
            @endif

            <!-- Candidate Matching Cards Grid -->
            @if (!empty($isFull))
                <div class="card-clay p-10 text-center space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto space-y-1">
                        <h2 class="text-base font-extrabold text-[var(--to-ink)]">Your Room is Fully Occupied</h2>
                        <p class="text-xs text-[var(--to-ink-muted)] leading-relaxed">
                            All {{ $myActiveRoom?->capacity ?? 2 }} slots in {{ $myActiveRoom?->room_name ?? 'your room' }} at {{ $myActiveRoom?->property?->title ?? 'your residence' }} are actively filled ({{ $myActiveRoom?->activeTenants->count() ?? 2 }}/{{ $myActiveRoom?->capacity ?? 2 }} occupants). You do not have any vacant slots to fill.
                        </p>
                    </div>
                    <a href="{{ route('student.accommodation') }}"
                        class="btn-clay-primary inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold rounded-xl">
                        <span>View Accommodation</span>
                    </a>
                </div>
            @elseif ($candidates->isEmpty())
                <div class="card-clay p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h2 class="text-base font-extrabold text-[var(--to-ink)]">No housemate profiles found yet</h2>
                    <p class="text-xs text-[var(--to-ink-muted)] max-w-md mx-auto">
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
                        <article id="candidate-{{ $candidate->user_id }}"
                            style="--stagger-index: {{ $loop->index }};"
                            class="stagger-item card-clay card-clay-interactive p-5 sm:p-6 flex flex-col justify-between space-y-4 min-w-0 {{ $isHighlighted ? 'ring-4 ring-[var(--to-primary)]/30 border-[var(--to-primary)]' : '' }}">

                            <!-- Candidate Header -->
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        @if($candidate->user->avatar)
                                            <img src="{{ $candidate->user->avatar }}" alt="{{ $candidate->user->name }}"
                                                class="w-12 h-12 rounded-xl object-cover shrink-0 shadow-xs border border-[var(--to-border)]">
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-[var(--to-deep)] text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-xs">
                                                {{ strtoupper(substr($candidate->user->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h3 class="text-sm font-extrabold text-[var(--to-ink)] truncate">{{ $candidate->user->name }}</h3>
                                                @if($isHighlighted)
                                                    <span class="text-[10px] font-bold bg-[var(--to-deepest)] text-[var(--to-bright)] px-2 py-0.5 rounded-md shrink-0">
                                                        Selected From Chat
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                                <span class="text-[11px] font-bold bg-[var(--to-well)] text-[var(--to-ink)] px-2 py-0.5 rounded-md">
                                                    {{ $candidate->course_code }}
                                                </span>
                                                <span class="text-[11px] font-bold bg-[var(--to-ice)] text-[var(--to-deepest)] px-2 py-0.5 rounded-md">
                                                    Part {{ $candidate->part_number }}
                                                </span>
                                                <span class="text-[11px] font-bold bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded-md flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Student
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Compatibility Pill -->
                                    <div class="shrink-0">
                                        @if ($candidate->compatibility_score !== null)
                                            <span class="px-3 py-1 rounded-full text-xs font-extrabold border tabular-nums
                                                {{ $candidate->compatibility_score >= 80 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : '' }}
                                                {{ $candidate->compatibility_score >= 60 && $candidate->compatibility_score < 80 ? 'bg-[var(--to-ice)] text-[var(--to-deepest)] border-[var(--to-border-strong)]' : '' }}
                                                {{ $candidate->compatibility_score < 60 ? 'bg-amber-50 text-amber-800 border-amber-200' : '' }}"
                                                data-count-up="{{ $candidate->compatibility_score }}" data-suffix="% Match">
                                                {{ $candidate->compatibility_score }}% Match
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-[11px] font-bold border bg-[var(--to-ice)] text-[var(--to-deep)] border-[var(--to-border-strong)]">
                                                Set Profile to Match
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Animated Compatibility Meter -->
                                @if ($candidate->compatibility_score !== null)
                                    <div class="skeuo-track h-1.5 rounded-full w-full overflow-hidden">
                                        <div class="bar-animate-fill h-full rounded-full {{ $candidate->compatibility_score >= 80 ? 'bg-gradient-to-r from-emerald-500 to-teal-400' : ($candidate->compatibility_score >= 60 ? 'skeuo-fill' : 'bg-gradient-to-r from-amber-500 to-amber-400') }}"
                                            data-animate-width="{{ $candidate->compatibility_score }}%"
                                            style="width: 0%;"></div>
                                    </div>
                                @endif
                            </div>

                            <!-- Accommodation & Room Info -->
                            @if (!empty($candidate->is_searcher))
                                <div class="skeuo-well p-3.5 rounded-2xl flex items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-white text-[var(--to-deep)] border border-[var(--to-border)] flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="font-extrabold text-[var(--to-deepest)] block truncate">Looking for Accommodation</span>
                                            <span class="text-[11px] text-[var(--to-ink-muted)] block truncate">Seeking a shared room slot near UiTM campus</span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 bg-white border border-[var(--to-border-strong)] text-[var(--to-deepest)] text-[11px] font-bold rounded-lg whitespace-nowrap">
                                        Active Searcher
                                    </span>
                                </div>
                            @else
                                <div class="skeuo-well p-3.5 rounded-2xl space-y-2.5 text-xs text-[var(--to-ink-secondary)]">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-white text-[var(--to-deep)] border border-[var(--to-border)] flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="font-extrabold text-[var(--to-ink)] block truncate">
                                                    {{ $candidate->property_payload['title'] ?? 'Verified Accommodation' }}
                                                </span>
                                                @if(!empty($candidate->property_payload['distance']))
                                                    <span class="text-[11px] text-[var(--to-ink-muted)] block tabular-nums">
                                                        {{ $candidate->property_payload['distance'] }} KM from UiTM Campus
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        @if(!empty($candidate->property_payload))
                                            <button type="button"
                                                @click="openHouseDetails({{ json_encode($candidate->property_payload) }})"
                                                class="btn-clay-soft px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap self-start sm:self-center flex items-center gap-1.5 cursor-pointer">
                                                <span>View House</span>
                                                <svg class="w-3.5 h-3.5 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Current Room Information for this Student Candidate -->
                                    <div class="pt-2.5 border-t border-[var(--to-border)] flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-[11px] font-semibold text-[var(--to-ink-muted)]">Occupied Room:</span>
                                            @if($candidate->current_room)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-white text-[var(--to-deepest)] border border-[var(--to-border-strong)]">
                                                    {{ $candidate->current_room->room_name }}
                                                </span>
                                                @php
                                                    $occupied = $candidate->current_room->activeTenants->count();
                                                    $vacant = max(0, $candidate->current_room->capacity - $occupied);
                                                @endphp
                                                @if($vacant > 0)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums whitespace-nowrap">
                                                        {{ $vacant }} of {{ $candidate->current_room->capacity }} {{ \Illuminate\Support\Str::plural('slot', $vacant) }} left
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                                        Room Full
                                                    </span>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-white text-[var(--to-ink-muted)] border border-[var(--to-border)]">
                                                    Open to any room
                                                </span>
                                            @endif
                                        </div>

                                        @if($candidate->current_room && ($candidate->current_room->capacity - $candidate->current_room->activeTenants->count()) > 0 && !empty($candidate->property_payload))
                                            @php
                                                $roomData = collect($candidate->property_payload['room_list'])->firstWhere('id', $candidate->current_room->id);
                                            @endphp
                                            @if($roomData)
                                                <button type="button"
                                                    @click="activeProp = {{ json_encode($candidate->property_payload) }}; selectedRoom = {{ json_encode($roomData) }}; appCheckIn = ''; appTermMonths = activeProp.allowed_durations?.[0] ?? 6; applyModalOpen = true"
                                                    class="btn-clay-primary text-[11px] font-bold px-3 py-1 rounded-lg inline-flex items-center gap-1 cursor-pointer">
                                                    <span>Apply This Room</span>
                                                </button>
                                            @endif
                                        @endif
                                    </div>

                                    @php
                                        $candidateTenancy = $candidate->current_room?->activeTenants->firstWhere('user_id', $candidate->user_id);
                                    @endphp
                                    @if($candidateTenancy && ($candidateTenancy->start_date || $candidateTenancy->end_date))
                                        <div class="pt-2 border-t border-[var(--to-border)]/70 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                            <span class="font-semibold text-[var(--to-ink-muted)] inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span>Lease Period:</span>
                                            </span>
                                            <span class="font-bold text-[var(--to-deepest)] tabular-nums">
                                                {{ $candidateTenancy->start_date ? $candidateTenancy->start_date->format('d M Y') : '—' }}
                                                &ndash;
                                                {{ $candidateTenancy->end_date ? $candidateTenancy->end_date->format('d M Y') : '—' }}
                                                @if($candidateTenancy->term_months)
                                                    <span class="font-semibold text-[var(--to-ink-muted)]">({{ $candidateTenancy->term_months }} mo)</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Living Habits Breakdown -->
                            <div class="space-y-2.5 pt-1 border-t border-[var(--to-border)]/70">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-xs font-bold text-[var(--to-ink)] flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Living Habits
                                    </span>
                                    @php
                                        $matchCount = collect($candidate->match_details)->filter(fn($d) => ($d['status'] ?? '') === 'Match')->count();
                                        $partialCount = collect($candidate->match_details)->filter(fn($d) => ($d['status'] ?? '') === 'Partial')->count();
                                    @endphp
                                    <span class="text-[11px] text-[var(--to-ink-muted)] tabular-nums">
                                        <span class="font-bold text-[var(--to-deep)]">{{ $matchCount }}/8</span> exact
                                        @if($partialCount > 0)
                                            <span class="mx-1">&middot;</span><span class="font-bold text-amber-700">{{ $partialCount }} partial</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    @php
                                        $habitConfigs = [
                                            'sleeping' => ['name' => 'Sleep', 'icon' => 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z'],
                                            'cleanliness' => ['name' => 'Cleanliness', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                                            'smoking' => ['name' => 'Smoking', 'icon' => 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636'],
                                            'study' => ['name' => 'Study', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                                            'ac' => ['name' => 'Air-Cond', 'icon' => 'M12 3v18m0-18l-3 3m3-3l3 3m-3 15l-3-3m3 3l3-3M3 12h18m-18 0l3-3m-3 3l3 3m15-3l-3-3m3 3l-3 3'],
                                            'guest' => ['name' => 'Guests', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                                            'cooking' => ['name' => 'Cooking', 'icon' => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z'],
                                            'transport' => ['name' => 'Commute', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                                        ];
                                    @endphp

                                    @foreach ($habitConfigs as $key => $meta)
                                        @php
                                            $item = $candidate->match_details[$key] ?? null;
                                            $rawHabitMap = [
                                                'sleeping' => $candidate->sleeping_routine ?? null,
                                                'cleanliness' => $candidate->cleanliness_level ?? null,
                                                'smoking' => $candidate->smoking_vaping ?? null,
                                                'study' => $candidate->study_environment ?? null,
                                                'ac' => $candidate->ac_usage ?? null,
                                                'guest' => $candidate->guest_policy ?? null,
                                                'cooking' => $candidate->cooking_habit ?? null,
                                                'transport' => $candidate->transport_mode ?? null,
                                            ];
                                            $fallbackLabel = $rawHabitMap[$key] ? ucwords(str_replace('_', ' ', $rawHabitMap[$key])) : '-';
                                            $displayLabel = $item['label'] ?? $fallbackLabel;
                                            $status = $item['status'] ?? 'Neutral';
                                            $isMatch = $status === 'Match';
                                            $isPartial = $status === 'Partial';
                                            $tileClasses = $isMatch
                                                ? 'bg-[var(--to-ice)]/65 border-[var(--to-border-strong)] text-[var(--to-deepest)]'
                                                : ($isPartial
                                                    ? 'bg-amber-50/80 border-amber-200/90 text-amber-950'
                                                    : 'bg-[var(--to-surface-tint)] border-[var(--to-border)] text-[var(--to-ink-secondary)]');
                                            $iconColor = $isMatch
                                                ? 'text-[var(--to-deep)]'
                                                : ($isPartial ? 'text-amber-600' : 'text-[var(--to-ink-muted)]');
                                            $labelColor = $isMatch
                                                ? 'text-[var(--to-deep)]'
                                                : ($isPartial ? 'text-amber-700' : 'text-[var(--to-ink-muted)]');
                                        @endphp
                                        <div class="flex items-center gap-2 p-2.5 rounded-xl border text-xs {{ $tileClasses }}">
                                            <svg class="w-4 h-4 shrink-0 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $meta['icon'] }}" />
                                            </svg>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-1">
                                                    <span class="text-[10px] font-semibold {{ $labelColor }} block truncate">
                                                        {{ $meta['name'] }}
                                                    </span>
                                                    @if($isMatch)
                                                        <svg class="w-3.5 h-3.5 text-[var(--to-deep)] shrink-0 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-label="Exact Match">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    @elseif($isPartial)
                                                        <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-amber-100 text-amber-800 border border-amber-200 shrink-0 leading-none">
                                                            Partial
                                                        </span>
                                                    @endif
                                                </div>
                                                <p class="font-semibold text-[11px] truncate {{ $isMatch ? 'text-[var(--to-deepest)]' : ($isPartial ? 'text-amber-950' : 'text-[var(--to-ink)]') }}" title="{{ $displayLabel }}">
                                                    {{ $displayLabel }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Connect via Chat Button -->
                            <div class="pt-1">
                                <a href="{{ route('chat.start', ['receiverId' => $candidate->user_id, 'type' => 'housemate', 'ref_id' => $candidate->id]) }}"
                                    class="btn-clay-dark w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl text-xs font-bold">
                                    <svg class="w-4 h-4 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>{{ !empty($isHost) ? 'Chat & Invite to Room' : 'Chat with ' . explode(' ', $candidate->user->name)[0] }}</span>
                                </a>
                            </div>

                        </article>
                    @endforeach
                </div>
            @endif

        </div>

        <!-- House Details Modal Popup (2-Column Spacious Experience) -->
        <div x-show="detailsModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/70 backdrop-blur-md p-3 sm:p-5"
            @click.self="detailsModalOpen = false">
            <div class="bg-white rounded-3xl max-w-5xl w-full shadow-2xl overflow-hidden border border-[var(--to-border)] flex flex-col max-h-[92vh]">

                <!-- Modal Sticky Header Bar -->
                <div class="px-6 py-4 border-b border-[var(--to-border)] flex items-center justify-between bg-[var(--to-surface-tint)] z-10 shrink-0 gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                <svg class="w-3 h-3 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                URHP Verified Accommodation
                            </span>
                        </div>
                        <h3 class="text-base sm:text-lg font-extrabold text-[var(--to-ink)] tracking-tight truncate" x-text="activeProp.title"></h3>
                        <p class="text-xs text-[var(--to-ink-muted)] flex items-center gap-1.5 truncate max-w-xl">
                            <svg class="w-3.5 h-3.5 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-text="activeProp.address"></span>
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <div class="hidden sm:block text-right">
                            <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Monthly Rent</span>
                            <span class="text-lg font-extrabold text-[var(--to-deepest)] tabular-nums">RM <span x-text="activeProp.rent"></span></span>
                        </div>
                        <button type="button" @click="detailsModalOpen = false" aria-label="Close house details"
                            class="btn-clay-soft w-9 h-9 rounded-full flex items-center justify-center font-bold text-base cursor-pointer">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- Modal Body: 2-Column Responsive Layout -->
                <div class="p-6 overflow-y-auto space-y-6 lg:space-y-0 lg:grid lg:grid-cols-12 lg:gap-6 flex-1">

                    <!-- Left Column: Media & Map (7 cols) -->
                    <div class="lg:col-span-7 space-y-5 min-w-0">

                        <!-- Main Photo Gallery Slider -->
                        <div class="space-y-2.5">
                            <div class="aspect-[16/10] bg-[var(--to-well)] rounded-2xl overflow-hidden relative border border-[var(--to-border)] shadow-inner group flex items-center justify-center">
                                <template x-if="activeProp.images && activeProp.images.length > 0">
                                    <img :src="activeProp.images[activeImageIndex]" :alt="activeProp.title"
                                        class="w-full h-full object-cover transition-opacity duration-300">
                                </template>

                                <template x-if="!activeProp.images || activeProp.images.length === 0">
                                    <div class="text-center p-6 text-[var(--to-ink-muted)]">
                                        <svg class="w-12 h-12 mx-auto text-[var(--to-border-strong)] mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-xs font-semibold">No listing photos uploaded</p>
                                    </div>
                                </template>

                                <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                                    @click.stop="prev()" aria-label="Previous photo"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[var(--to-deepest)] flex items-center justify-center shadow-lg transition-transform duration-200 hover:scale-105 z-20 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                                    @click.stop="next()" aria-label="Next photo"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[var(--to-deepest)] flex items-center justify-center shadow-lg transition-transform duration-200 hover:scale-105 z-20 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <template x-if="activeProp.images && activeProp.images.length > 1">
                                    <div class="absolute bottom-3 right-3 bg-[#062C30]/85 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-md z-20 flex items-center gap-1.5 tabular-nums">
                                        <svg class="w-3.5 h-3.5 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span x-text="'Photo ' + (activeImageIndex + 1) + ' of ' + activeProp.images.length"></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Clickable Thumbnails Row -->
                            <template x-if="activeProp.images && activeProp.images.length > 1">
                                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                                    <template x-for="(imgUrl, idx) in activeProp.images" :key="idx">
                                        <button type="button" @click="activeImageIndex = idx"
                                            :class="activeImageIndex === idx ? 'ring-2 ring-[var(--to-primary)] opacity-100 shadow-sm' : 'opacity-65 hover:opacity-100'"
                                            class="w-16 h-12 rounded-xl overflow-hidden border border-[var(--to-border)] shrink-0 transition-opacity cursor-pointer">
                                            <img :src="imgUrl" class="w-full h-full object-cover" alt="Property thumbnail">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Video Tour Section -->
                        <template x-if="activeProp.video">
                            <div class="skeuo-well space-y-2 p-3.5 rounded-2xl">
                                <div class="flex items-center gap-1.5 text-xs font-bold text-[var(--to-ink)]">
                                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Video Walkthrough / Tour</span>
                                </div>
                                <div class="rounded-xl overflow-hidden border border-[var(--to-border)] bg-black">
                                    <video :src="activeProp.video" controls class="w-full max-h-52 object-contain"></video>
                                </div>
                            </div>
                        </template>

                        <!-- Pinned Location & Campus Commute Route Map -->
                        <div class="skeuo-well rounded-2xl p-4 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                <div>
                                    <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Location &amp; Campus Commute</span>
                                    <span id="modalRouteDistanceBadge" class="text-xs font-bold text-[var(--to-deepest)] mt-0.5 inline-block tabular-nums">
                                        Calculating road route to UiTM Jasin...
                                    </span>
                                </div>
                                <a :href="(activeProp.latitude && activeProp.longitude) ? ('https://www.google.com/maps/dir/?api=1&origin=2.2227,102.4514&destination=' + activeProp.latitude + ',' + activeProp.longitude + '&travelmode=driving') : ('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(activeProp.address || 'UiTM Melaka Jasin Campus'))"
                                    target="_blank" rel="noopener noreferrer"
                                    class="btn-clay-primary text-xs font-semibold px-3.5 py-1.5 rounded-xl flex items-center gap-1.5 whitespace-nowrap self-start sm:self-auto cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    <span>Open in Google Maps</span>
                                </a>
                            </div>

                            <div class="relative w-full h-48 sm:h-56 rounded-xl border border-[var(--to-border)] overflow-hidden shadow-inner bg-white">
                                <div id="modalPropertyMap" class="w-full h-full"></div>
                                <div class="absolute bottom-2 left-2 bg-[#062C30]/85 backdrop-blur-sm text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg shadow pointer-events-none z-10 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[var(--to-bright)]"></span>
                                    <span>Destination: UiTM Melaka Jasin Campus</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: Specs, Rooms & Actions (5 cols) -->
                    <div class="lg:col-span-5 space-y-4 flex flex-col justify-between min-w-0">

                        <div class="space-y-4">
                            <!-- Quick Price & Financial Summary -->
                            <div class="skeuo-well rounded-2xl p-4 space-y-3">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Whole Unit Rental</span>
                                        <div class="flex items-baseline gap-1 mt-0.5 tabular-nums">
                                            <span class="text-2xl font-extrabold text-[var(--to-deepest)]">RM <span x-text="activeProp.rent"></span></span>
                                            <span class="text-xs font-medium text-[var(--to-ink-muted)]">/ month</span>
                                        </div>
                                        <span class="text-[10px] text-[var(--to-ink-muted)] block mt-0.5">Excludes water &amp; electricity bills</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[11px] font-semibold text-[var(--to-deep)] block">Est. Share</span>
                                        <span class="text-xs font-extrabold text-[var(--to-deepest)] bg-[var(--to-ice)] border border-[var(--to-border-strong)] px-2.5 py-0.5 rounded-lg mt-0.5 inline-block tabular-nums">
                                            <template x-if="activeProp.est_share !== null && activeProp.est_share !== undefined">
                                                <span>~RM <span x-text="activeProp.est_share"></span> / pax</span>
                                            </template>
                                            <template x-if="activeProp.est_share === null || activeProp.est_share === undefined">
                                                <span class="text-[var(--to-ink-muted)] font-semibold">No active rooms</span>
                                            </template>
                                        </span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 divide-x divide-[var(--to-border)] pt-2.5 border-t border-[var(--to-border)] text-center">
                                    <div class="px-1.5">
                                        <span class="text-[11px] text-[var(--to-ink-muted)] font-medium block">Campus</span>
                                        <p class="font-bold text-[var(--to-ink)] text-xs mt-0.5 tabular-nums"><span x-text="activeProp.distance"></span> KM</p>
                                    </div>
                                    <div class="px-1.5">
                                        <span class="text-[11px] text-[var(--to-ink-muted)] font-medium block">Bedrooms</span>
                                        <p class="font-bold text-[var(--to-ink)] text-xs mt-0.5 tabular-nums"><span x-text="activeProp.rooms_count"></span> Rooms</p>
                                    </div>
                                    <div class="px-1.5">
                                        <span class="text-[11px] text-[var(--to-ink-muted)] font-medium block">Furnishing</span>
                                        <p class="font-bold text-[var(--to-ink)] text-xs mt-0.5 truncate" x-text="activeProp.furnishing"></p>
                                    </div>
                                </div>

                                <!-- Gender, Deposit & Tenancy Terms -->
                                <div class="pt-2.5 border-t border-[var(--to-border)] flex flex-wrap items-center gap-1.5 text-[11px]">
                                    <span class="px-2.5 py-1 rounded-lg bg-white border border-[var(--to-border-strong)] font-bold text-[var(--to-deepest)]"
                                        x-text="activeProp.gender_preference || 'Any / Mixed'"></span>
                                    <template x-if="activeProp.deposit_amount">
                                        <span class="px-2.5 py-1 rounded-lg bg-white border border-[var(--to-border)] font-semibold text-[var(--to-ink)] tabular-nums">
                                            Deposit: RM <span x-text="activeProp.deposit_amount"></span>
                                        </span>
                                    </template>
                                    <template x-if="activeProp.allowed_durations && activeProp.allowed_durations.length > 0">
                                        <span class="px-2.5 py-1 rounded-lg bg-white border border-[var(--to-border)] font-semibold text-[var(--to-ink-muted)] tabular-nums"
                                            x-text="'Terms: ' + activeProp.allowed_durations.map(d => d + ' mo').join(' / ')"></span>
                                    </template>
                                </div>
                            </div>

                            <!-- Verified Landlord Info -->
                            <div class="skeuo-well rounded-2xl px-4 py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)] block">Property Owner</span>
                                    <p class="text-xs font-extrabold text-[var(--to-deepest)] truncate" x-text="activeProp.landlord_name || 'Verified Landlord'"></p>
                                    <p class="text-[11px] text-[var(--to-ink-muted)] tabular-nums" x-text="activeProp.landlord_phone || '-'"></p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                    e-KYC Verified
                                </span>
                            </div>

                            <!-- Amenities -->
                            <template x-if="activeProp.amenities && activeProp.amenities.length > 0">
                                <div class="space-y-2">
                                    <h4 class="text-xs font-extrabold text-[var(--to-ink)]">Amenities</h4>
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="amenity in activeProp.amenities" :key="amenity">
                                            <span class="px-2.5 py-1 rounded-lg bg-[var(--to-ice)]/65 border border-[var(--to-border-strong)] text-[11px] font-semibold text-[var(--to-deepest)]"
                                                x-text="amenity"></span>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <!-- House Rules -->
                            <template x-if="activeProp.house_rules">
                                <div class="skeuo-well rounded-2xl p-3.5 space-y-1">
                                    <h4 class="text-xs font-extrabold text-[var(--to-ink)]">House Rules</h4>
                                    <p class="text-[11px] text-[var(--to-ink-secondary)] leading-relaxed whitespace-pre-line" x-text="activeProp.house_rules"></p>
                                </div>
                            </template>

                            <!-- Available Rooms in This House -->
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                        <h4 class="text-xs font-extrabold text-[var(--to-ink)]">Available Rooms</h4>
                                    </div>
                                    <span class="text-[11px] text-[var(--to-ink-muted)] font-medium">Instant Application</span>
                                </div>

                                <template x-if="!activeProp.room_list || activeProp.room_list.length === 0">
                                    <div class="p-4 bg-[var(--to-surface-tint)] border border-dashed border-[var(--to-border-strong)] rounded-2xl text-center">
                                        <p class="text-xs text-[var(--to-ink-muted)] font-medium">
                                            Individual room slots are not yet configured. Please chat with the landlord for room inquiries.
                                        </p>
                                    </div>
                                </template>

                                <template x-if="activeProp.room_list && activeProp.room_list.length > 0">
                                    <div class="space-y-2 max-h-56 overflow-y-auto pr-0.5">
                                        <template x-for="room in activeProp.room_list" :key="room.id">
                                            <div class="p-3 bg-white border border-[var(--to-border)] hover:border-[var(--to-primary)] rounded-2xl flex items-center justify-between gap-3 transition-colors">
                                                <div class="space-y-0.5 min-w-0">
                                                    <div class="flex items-center gap-1.5 flex-wrap">
                                                        <p class="font-extrabold text-[var(--to-ink)] text-xs truncate" x-text="room.room_name"></p>
                                                        <template x-if="room.is_candidate_room">
                                                            <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] text-[10px] font-bold px-2 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                                                Occupied by <span x-text="activeProp.candidate_name"></span>
                                                            </span>
                                                        </template>
                                                    </div>
                                                    <p class="text-[11px] text-[var(--to-ink-muted)] flex items-center gap-1 tabular-nums">
                                                        <span>Capacity:</span>
                                                        <strong class="text-[var(--to-ink)]" x-text="room.occupied_count + ' / ' + room.capacity + ' Occupants'"></strong>
                                                        <template x-if="room.vacancies_count > 0">
                                                            <span class="text-[var(--to-deep)] font-bold ml-1" x-text="'(' + room.vacancies_count + ' left)'"></span>
                                                        </template>
                                                    </p>
                                                </div>

                                                <button type="button"
                                                    :disabled="room.vacancies_count < 1" :class="{ 'opacity-50 cursor-not-allowed': room.vacancies_count < 1 }"
                                                        @click="selectedRoom = room; appCheckIn = ''; appTermMonths = activeProp.allowed_durations?.[0] ?? 6; applyModalOpen = true"
                                                    class="btn-clay-primary px-3.5 py-1.5 text-[11px] font-bold rounded-xl shrink-0 cursor-pointer">
                                                    Apply Room
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Sticky Action Footer: Chat with Housemate & Landlord -->
                        <div class="pt-3 border-t border-[var(--to-border)] space-y-2">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a :href="'{{ url('chat/start') }}/' + activeProp.candidate_user_id + '?type=housemate&ref_id=' + (activeProp.id || '')"
                                    class="btn-clay-dark w-full py-2.5 px-3 text-xs font-bold rounded-2xl flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4 text-[var(--to-aqua)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span class="truncate">Chat with <span x-text="activeProp.candidate_name || 'Housemate'"></span></span>
                                </a>

                                <a :href="'{{ url('chat/start') }}/' + activeProp.landlord_id + '?type=property&ref_id=' + activeProp.id"
                                    class="btn-clay-soft w-full py-2.5 px-3 text-xs font-bold rounded-2xl flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4 text-[var(--to-deep)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span>Chat Landlord</span>
                                </a>
                            </div>
                            <p class="text-[11px] text-center text-[var(--to-ink-muted)]">
                                Connect directly with verified student housemate or unit landlord
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Room Tenancy Application Modal -->
        <div x-show="applyModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-[#062C30]/65 backdrop-blur-xs p-4"
            @click.self="applyModalOpen = false">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4 max-h-[90vh] overflow-y-auto">

                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <div class="flex items-center gap-2.5">
                        <button type="button" @click.stop="applyModalOpen = false"
                            class="btn-clay-soft w-8 h-8 flex items-center justify-center rounded-full cursor-pointer"
                            title="Back" aria-label="Back">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </button>
                        <span class="text-xs font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-1 rounded-lg border border-[var(--to-border-strong)]">
                            Room Tenancy Application
                        </span>
                    </div>
                    <button type="button" @click.stop="applyModalOpen = false" aria-label="Close application modal"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer"
                        title="Close">&times;</button>
                </div>

                <!-- House & Selected Room Context Summary -->
                <div class="skeuo-well p-4 rounded-2xl space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h4 class="font-extrabold text-[var(--to-ink)] text-xs truncate" x-text="activeProp.title || 'Verified Accommodation'"></h4>
                            <p class="text-[11px] text-[var(--to-ink-muted)] truncate" x-text="activeProp.address || 'UiTM Off-Campus'"></p>
                        </div>
                        <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-white px-2.5 py-1 rounded-lg border border-[var(--to-border)] whitespace-nowrap"
                            x-text="selectedRoom ? selectedRoom.room_name : 'Selected Room'"></span>
                    </div>
                    <div class="flex items-center justify-between text-[11px] pt-2 border-t border-[var(--to-border)] text-[var(--to-ink-secondary)]">
                        <span class="flex items-center gap-1">
                            <span class="text-[var(--to-ink-muted)]">Landlord:</span>
                            <strong class="text-[var(--to-ink)]" x-text="activeProp.landlord_name || 'Verified Landlord'"></strong>
                        </span>
                        <span class="flex items-center gap-1 tabular-nums">
                            <span class="text-[var(--to-ink-muted)]">Monthly Rent:</span>
                            <strong class="text-[var(--to-deepest)] font-extrabold" x-text="'RM ' + (activeProp.rent || activeProp.price || 0) + ' / mo'"></strong>
                        </span>
                    </div>
                </div>

                <form action="{{ route('rental.applications.store') }}" method="POST"
                    @submit="if(appCheckIn && appCheckIn < todayDate) { $event.preventDefault(); window.showToast('Start date cannot be in the past.', 'warning'); }"
                    class="space-y-3.5 text-xs">
                    @csrf
                    <input type="hidden" name="room_id" :value="selectedRoom ? selectedRoom.id : ''">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Tenancy Start Date *</label>
                            <input type="date" name="check_in_date" required
                                :min="todayDate"
                                x-model="appCheckIn"
                                @change="onCheckInChange()"
                                @input="onCheckInChange()"
                                class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Tenancy Duration *</label>
                            <select name="term_months" x-model="appTermMonths" @change="onCheckInChange()"
                                class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <template x-for="m in (activeProp.allowed_durations && activeProp.allowed_durations.length ? activeProp.allowed_durations : [6, 12])" :key="m">
                                    <option :value="m" x-text="m === 3 ? '3 Months (Short / Mid-Sem)' : (m === 4 ? '4 Months (1 Short Sem)' : (m === 6 ? '6 Months (1 Semester)' : (m === 12 ? '12 Months (1 Academic Year)' : m + ' Months')))"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="skeuo-well p-3.5 rounded-xl space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[var(--to-ink-muted)] font-medium">Computed Lease End Date:</span>
                            <strong class="text-[var(--to-deepest)] font-bold tabular-nums" x-text="computedEndDate"></strong>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[var(--to-ink-muted)] font-medium">Tenancy duration:</span>
                            <span class="font-bold text-[var(--to-ink)] tabular-nums" x-text="appTermMonths + ' months'"></span>
                        </div>
                        <div class="pt-2 mt-1 text-[11px] text-amber-950 bg-amber-50 p-2.5 rounded-lg border border-amber-200 leading-relaxed">
                            <strong>Continuous Rent Policy:</strong> Rent is payable every month throughout the agreed tenancy, including semester breaks and holidays, even when you are away.
                        </div>
                    </div>

                    <div class="p-3 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-xl">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_private" value="1" :disabled="!selectedRoom || selectedRoom.occupied_count > 0" x-effect="if (!applyModalOpen) $el.checked = false"
                                class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                            <div>
                                <span class="font-bold text-[var(--to-ink)] block">Request a private room</span>
                                <span class="text-[11px] text-[var(--to-ink-muted)] block">Available only in an empty room. Rent covers all slots in the room.</span>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Message to Landlord (Optional)</label>
                        <textarea name="message" rows="2" placeholder="Introduce yourself (e.g., semester, faculty, habits)..."
                            class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]"></textarea>
                    </div>

                    <div class="flex items-center justify-end pt-3 border-t border-[var(--to-border)]">
                        <button type="submit"
                            class="btn-clay-primary px-6 py-2.5 font-bold rounded-xl cursor-pointer text-xs">
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lifestyle Preference Modal -->
        <div x-show="modalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false"
                class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl border border-[var(--to-border)] space-y-5 max-h-[90vh] overflow-y-auto">

                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3.5">
                    <div>
                        <h3 class="text-base font-extrabold text-[var(--to-deepest)]">
                            Living Habits &amp; Preferences
                        </h3>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Tell potential housemates about your daily lifestyle and habits.</p>
                    </div>
                    <button type="button" @click="modalOpen = false" aria-label="Close preferences modal"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                </div>

                <form method="POST" action="{{ route('housemates.store') }}" class="space-y-5 text-xs">
                    @csrf

                    <!-- Section A: Student Academic Profile -->
                    <div>
                        <h4 class="text-xs font-extrabold text-[var(--to-ink-secondary)] mb-3">
                            Your Academic Profile
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Gender *</label>
                                <input type="text"
                                    value="{{ ucfirst(Auth::user()->gender ?? $myProfile?->gender ?? 'Male') }}"
                                    readonly
                                    class="skeuo-well w-full text-xs rounded-xl text-[var(--to-ink-muted)] font-semibold cursor-not-allowed py-2.5 px-3">
                                <input type="hidden" name="gender"
                                    value="{{ strtolower(Auth::user()->gender ?? $myProfile?->gender ?? 'male') }}">
                            </div>

                            <div>
                                <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Course Code *</label>
                                <input type="text" name="course_code" required
                                    value="{{ old('course_code', $myProfile?->course_code ?? 'CS266') }}"
                                    placeholder="e.g. CS266, CDCS240"
                                    class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] py-2.5 px-3">
                            </div>

                            <div>
                                <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Current Part / Semester *</label>
                                <input type="number" name="part_number" min="1" max="10" required
                                    value="{{ old('part_number', $myProfile?->part_number ?? 5) }}"
                                    class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] py-2.5 px-3">
                            </div>

                            <input type="hidden" name="roommates_needed" value="{{ $myProfile?->roommates_needed ?? 1 }}">
                            <input type="hidden" name="target_unit" value="{{ $myProfile?->target_unit ?? '' }}">
                        </div>
                    </div>

                    <hr class="border-[var(--to-border)]">

                    <!-- Section B: Living Habits & Preferences -->
                    @php
                        $habitQuestions = [
                            [
                                'num' => '1', 'title' => 'Sleeping Routine / Rest Schedule',
                                'weight_name' => 'weight_sleeping', 'weight_val' => old('weight_sleeping', $myProfile?->weight_sleeping ?? 2),
                                'field_name' => 'sleeping_routine', 'field_val' => old('sleeping_routine', $myProfile?->sleeping_routine ?? 'early_bird'),
                                'opt1' => ['val' => 'early_bird', 'label' => 'Early Bird (Before 12 AM)'],
                                'opt2' => ['val' => 'night_owl', 'label' => 'Night Owl (After 12 AM)'],
                            ],
                            [
                                'num' => '2', 'title' => 'Cleanliness Tolerance & Shared Spaces',
                                'weight_name' => 'weight_cleanliness', 'weight_val' => old('weight_cleanliness', $myProfile?->weight_cleanliness ?? 2),
                                'field_name' => 'cleanliness_level', 'field_val' => old('cleanliness_level', $myProfile?->cleanliness_level ?? 'strict'),
                                'opt1' => ['val' => 'strict', 'label' => 'Strict (Organised & Daily Clean)'],
                                'opt2' => ['val' => 'moderate', 'label' => 'Moderate (Relaxed Schedule)'],
                            ],
                            [
                                'num' => '3', 'title' => 'Smoking or Vaping Habits',
                                'weight_name' => 'weight_smoking', 'weight_val' => old('weight_smoking', $myProfile?->weight_smoking ?? 2),
                                'field_name' => 'smoking_vaping', 'field_val' => old('smoking_vaping', $myProfile?->smoking_vaping ?? 'strictly_no'),
                                'opt1' => ['val' => 'strictly_no', 'label' => 'Strictly Non-Smoker'],
                                'opt2' => ['val' => 'yes', 'label' => 'Smoker / Vaper'],
                            ],
                            [
                                'num' => '4', 'title' => 'Study Environment & Noise Tolerance',
                                'weight_name' => 'weight_study', 'weight_val' => old('weight_study', $myProfile?->weight_study ?? 2),
                                'field_name' => 'study_environment', 'field_val' => old('study_environment', $myProfile?->study_environment ?? 'silent'),
                                'opt1' => ['val' => 'silent', 'label' => 'Silent / Strict Focus'],
                                'opt2' => ['val' => 'moderate', 'label' => 'Ambient / Music OK'],
                            ],
                            [
                                'num' => '5', 'title' => 'Air Conditioner & TNB Bill Sharing',
                                'weight_name' => 'weight_ac', 'weight_val' => old('weight_ac', $myProfile?->weight_ac ?? 2),
                                'field_name' => 'ac_usage', 'field_val' => old('ac_usage', $myProfile?->ac_usage ?? 'fan_minimal'),
                                'opt1' => ['val' => 'aircond_shared', 'label' => 'Air-Cond (Split High Bill)'],
                                'opt2' => ['val' => 'fan_minimal', 'label' => 'Fan Only (Energy Saver)'],
                            ],
                            [
                                'num' => '6', 'title' => 'Room Guest Policy Preference',
                                'weight_name' => 'weight_guest', 'weight_val' => old('weight_guest', $myProfile?->weight_guest ?? 2),
                                'field_name' => 'guest_policy', 'field_val' => old('guest_policy', $myProfile?->guest_policy ?? 'same_gender'),
                                'opt1' => ['val' => 'same_gender', 'label' => 'Same-Gender Guests Allowed'],
                                'opt2' => ['val' => 'no_guests', 'label' => 'No Guests Policy'],
                            ],
                            [
                                'num' => '7', 'title' => 'Cooking & Kitchen Sharing',
                                'weight_name' => 'weight_cooking', 'weight_val' => old('weight_cooking', $myProfile?->weight_cooking ?? 2),
                                'field_name' => 'cooking_habit', 'field_val' => old('cooking_habit', $myProfile?->cooking_habit ?? 'light_dining_out'),
                                'opt1' => ['val' => 'frequent', 'label' => 'Cooks Regularly (Shared Kitchen)'],
                                'opt2' => ['val' => 'light_dining_out', 'label' => 'Light / Dines Outside'],
                            ],
                            [
                                'num' => '8', 'title' => 'Daily Campus Transportation',
                                'weight_name' => 'weight_transport', 'weight_val' => old('weight_transport', $myProfile?->weight_transport ?? 2),
                                'field_name' => 'transport_mode', 'field_val' => old('transport_mode', $myProfile?->transport_mode ?? 'own_transport'),
                                'opt1' => ['val' => 'own_transport', 'label' => 'Own Vehicle (Car / Motorbike)'],
                                'opt2' => ['val' => 'need_carpool', 'label' => 'Needs Carpooling / Tumpang'],
                            ],
                        ];
                    @endphp

                    <div class="space-y-4">
                        <div class="border-b border-[var(--to-border)] pb-2">
                            <h4 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">
                                Living Habits &amp; Preferences
                            </h4>
                            <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5">
                                Set your habits and select importance (Low, Medium, High) to help find compatible roommates.
                            </p>
                        </div>

                        @foreach ($habitQuestions as $q)
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <label class="font-bold text-[var(--to-ink)] text-xs sm:text-sm">{{ $q['num'] }}. {{ $q['title'] }}</label>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] hidden sm:inline">Priority:</span>
                                        <div class="skeuo-well inline-flex items-center p-0.5 rounded-lg">
                                            @foreach ([1 => 'Low', 2 => 'Med', 3 => 'High'] as $wVal => $wLabel)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="{{ $q['weight_name'] }}" value="{{ $wVal }}" class="peer sr-only"
                                                        {{ $q['weight_val'] == $wVal ? 'checked' : '' }}>
                                                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md text-[var(--to-ink-muted)] transition-colors peer-checked:bg-[var(--to-deep)] peer-checked:text-white peer-checked:shadow-xs inline-block select-none hover:text-[var(--to-ink)]">{{ $wLabel }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] cursor-pointer transition-colors">
                                        <input type="radio" name="{{ $q['field_name'] }}" value="{{ $q['opt1']['val'] }}" required
                                            {{ $q['field_val'] === $q['opt1']['val'] ? 'checked' : '' }}
                                            class="text-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                                        <span class="font-medium text-[var(--to-ink)]">{{ $q['opt1']['label'] }}</span>
                                    </label>
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] cursor-pointer transition-colors">
                                        <input type="radio" name="{{ $q['field_name'] }}" value="{{ $q['opt2']['val'] }}"
                                            {{ $q['field_val'] === $q['opt2']['val'] ? 'checked' : '' }}
                                            class="text-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                                        <span class="font-medium text-[var(--to-ink)]">{{ $q['opt2']['label'] }}</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-4 border-t border-[var(--to-border)]">
                        <button type="button"
                            @click="$el.closest('form').querySelectorAll('input[name^=weight_][value=\'1\']').forEach(r => r.checked = true)"
                            class="btn-clay-soft px-3.5 py-2 rounded-xl font-bold text-xs cursor-pointer">
                            Reset to Equal Weights
                        </button>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="modalOpen = false"
                                class="btn-clay-soft px-4 py-2.5 rounded-xl font-bold cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit"
                                class="btn-clay-primary px-5 py-2.5 rounded-xl font-bold cursor-pointer">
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

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderModalFallbackCard(mapContainer, badge, propertyLat, propertyLng, title) {
            const directDist = calculateHaversineKm(propertyLat, propertyLng, uitmJasinCoords.lat, uitmJasinCoords.lng);
            if (badge) {
                badge.innerText = `~${directDist} KM to UiTM Melaka Jasin Campus`;
            }

            if (!mapContainer) return;
            const safeTitle = escapeHtml(title || 'Pinned Property Location');
            mapContainer.innerHTML = `
                <div class="h-full w-full bg-[#EEF8F7] p-4 flex flex-col justify-center items-center text-center space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#D9FAF6] text-[#0B6B6E] border border-[#C5E4E0] flex items-center justify-center font-bold shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#062C30]">${safeTitle}</h4>
                        <p class="text-[11px] text-[#4C7175] mt-0.5">Coordinates: ${propertyLat.toFixed(4)}, ${propertyLng.toFixed(4)} (~${directDist} KM from UiTM Melaka Jasin Campus)</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <a href="https://www.google.com/maps/dir/?api=1&origin=${propertyLat},${propertyLng}&destination=${uitmJasinCoords.lat},${uitmJasinCoords.lng}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-clay-primary inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Open in Google Maps</span>
                        </a>
                        <a href="https://waze.com/ul?ll=${propertyLat},${propertyLng}&navigate=yes"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-clay-dark inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold rounded-lg">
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
                            strokeColor: '#0B6B6E',
                            strokeWeight: 4.5,
                            strokeOpacity: 0.9
                        }
                    });

                    // UiTM Jasin Campus Marker
                    modalUitmMarker = new google.maps.Marker({
                        position: uitmJasinCoords,
                        map: modalMap,
                        title: 'UiTM Melaka Jasin Campus',
                        icon: {
                            url: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png'
                        }
                    });

                    const uitmInfo = new google.maps.InfoWindow({
                        content: '<div style="font-weight: 800; font-size: 11px; padding: 2px; color: #062C30;">UiTM Melaka Jasin Campus</div>'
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

                const applyDirectFallback = () => {
                    const straightKm = calculateHaversineKm(propertyLat, propertyLng, uitmJasinCoords.lat, uitmJasinCoords.lng);
                    if (badge) {
                        badge.innerText = `~${straightKm} KM to UiTM Jasin (Direct)`;
                    }
                    modalMap.setCenter(propCoords);
                    modalMap.setZoom(15);
                };

                if (!modalDirectionsService || sessionStorage.getItem('uitm_directions_denied') === '1') {
                    applyDirectFallback();
                } else {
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

                            const bounds = new google.maps.LatLngBounds();
                            bounds.extend(propCoords);
                            bounds.extend(uitmJasinCoords);
                            modalMap.fitBounds(bounds, { top: 35, bottom: 35, left: 35, right: 35 });
                        } else {
                            if (status === 'REQUEST_DENIED') {
                                sessionStorage.setItem('uitm_directions_denied', '1');
                            }
                            applyDirectFallback();
                        }
                    });
                }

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
