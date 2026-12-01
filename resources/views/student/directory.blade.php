<x-app-layout>
    <!-- Alpine.js State: Controls Modals, Room Application & Image Sliders -->
    <div x-data="{
        filterOpen: false,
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
            if (this.activeProp.images && this.activeProp.images.length > 0) {
                this.activeImageIndex = (this.activeImageIndex + 1) % this.activeProp.images.length;
            }
        },
        prev() {
            if (this.activeProp.images && this.activeProp.images.length > 0) {
                this.activeImageIndex = (this.activeImageIndex - 1 + this.activeProp.images.length) % this.activeProp.images.length;
            }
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
        @keydown.escape.window="if(applyModalOpen) { applyModalOpen = false; } else if(detailsModalOpen) { detailsModalOpen = false; } else if(filterOpen) { filterOpen = false; }"
        @keydown.arrow-right.window="if(detailsModalOpen) next()" @keydown.arrow-left.window="if(detailsModalOpen) prev()"
        class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div class="space-y-2 min-w-0">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-[var(--to-aqua)]/25 text-xs font-semibold text-[var(--to-ice)]">
                        <svg class="w-3.5 h-3.5 text-[var(--to-bright)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Student Accommodation Finder</span>
                        <span class="text-[var(--to-aqua)]/80">Session 2026/2027</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white [overflow-wrap:break-word]">
                        Verified House Rental Directory
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Browse URHP-verified off-campus accommodations near UiTM Melaka Jasin Campus, compare room vacancies, and apply directly.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 self-start md:self-center shrink-0">
                    <div class="text-xs bg-white/10 border border-[var(--to-aqua)]/25 px-3.5 py-2.5 rounded-2xl font-semibold flex items-center gap-2.5 max-w-full">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ !empty($studentGender) ? 'bg-[var(--to-bright)]' : 'bg-amber-400' }}"></span>
                        <span class="inline-block truncate max-w-[200px] whitespace-nowrap font-bold text-white" title="Student: {{ Auth::user()?->name ?? 'Enrolled Student' }}">
                            {{ \Illuminate\Support\Str::words(Auth::user()?->name ?? 'Enrolled Student', 3, '...') }}
                        </span>
                        @if (!empty($studentGender))
                            <span class="shrink-0 text-[11px] font-bold px-2 py-0.5 rounded-lg bg-[var(--to-bright)]/20 text-[var(--to-ice)] border border-[var(--to-bright)]/35">
                                {{ ucfirst($studentGender) }}
                            </span>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Flash Status Alert (Disappears after 3 seconds) -->
            @if (session('success'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="flash-alert bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 p-4 rounded-2xl shadow-sm">
                    <p class="text-xs font-semibold text-emerald-900">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="flash-alert bg-rose-50 border border-rose-200 border-l-4 border-l-rose-600 p-4 rounded-2xl shadow-sm">
                    <p class="text-xs font-semibold text-rose-900">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Active Tenancy Restriction Banner for Current Residents -->
            @if ($activeTenancy)
                <div class="animate-enter bg-amber-50/95 border border-amber-200/90 border-l-4 border-l-amber-500 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[11px] font-bold bg-amber-200/80 text-amber-950 px-2.5 py-0.5 rounded-md">Active Resident</span>
                                <h2 class="text-xs font-bold text-amber-950">Active Tenancy Notice</h2>
                            </div>
                            <p class="text-xs text-amber-900/90 mt-1 leading-relaxed">
                                You currently occupy <strong>{{ $activeTenancy->room?->room_name ?? 'a room' }}</strong> at <strong>{{ $activeTenancy->property?->title ?? 'your registered accommodation' }}</strong>. You can browse verified listings, but new room applications are locked while your current tenancy contract is active.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('student.accommodation') }}"
                        class="btn-clay-dark px-4 py-2.5 text-xs font-bold rounded-xl whitespace-nowrap self-start sm:self-center cursor-pointer inline-flex items-center gap-1.5">
                        <span>My Accommodation</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            @endif

            <!-- Search Bar & Filter Controls (Recessed Skeuo Well inside Tactile Bar) -->
            <div class="card-clay animate-enter animate-enter-delay-1 p-4">
                <form method="GET" action="{{ route('properties.directory') }}"
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="relative flex-1 min-w-0">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by area name (e.g. Taman Seri Jasin, Taman Maju, Merlimau)..."
                            class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] placeholder:text-[var(--to-ink-muted)]/80 py-2.5 pl-10 pr-4 rounded-xl focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                    </div>

                    <!-- Filter Toggle Button -->
                    <button type="button" @click="filterOpen = true"
                        class="btn-clay-soft inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Filter</span>
                        @if (request('max_budget') || request('max_distance') || request('furnishing') || request('sort'))
                            <span class="w-2 h-2 rounded-full bg-[var(--to-primary)]"></span>
                        @endif
                    </button>

                    <!-- Search Submit Button (Primary Claymorphism CTA) -->
                    <button type="submit"
                        class="btn-clay-primary px-6 py-2.5 rounded-xl text-xs font-bold cursor-pointer whitespace-nowrap">
                        Search
                    </button>

                    @if (request()->hasAny(['search', 'max_budget', 'max_distance', 'furnishing', 'sort']))
                        <a href="{{ route('properties.directory') }}"
                            class="text-xs text-[var(--to-deep)] hover:text-[var(--to-deepest)] font-semibold underline whitespace-nowrap self-center px-1">
                            Clear Filter
                        </a>
                    @endif
                </form>
            </div>

            <!-- Properties Grid -->
            @if ($properties->isEmpty())
                <div class="card-clay p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border)] flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-[var(--to-ink)]">No verified properties found</h2>
                    <p class="text-xs sm:text-sm text-[var(--to-ink-muted)] max-w-md mx-auto">
                        There are no approved listings matching your filter criteria right now. Try adjusting your budget or distance filters.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach ($properties as $property)
                        @php
                            $allImages = !empty($property->property_images)
                                ? array_map(fn($img) => asset('storage/' . $img), (array) $property->property_images)
                                : ($property->property_image
                                    ? [asset('storage/' . $property->property_image)]
                                    : []);
                            $capacitySum = $property->rooms->sum('capacity') ?: ($property->room_count * 2);
                            $estPerPax = $capacitySum > 0 ? round($property->monthly_rent / $capacitySum) : $property->monthly_rent;
                            $totalVacancies = $property->rooms->sum(fn($r) => $r->vacancies_count);
                            $effectiveGender = $property->effective_gender_preference;
                            $isLocked = $property->isLockedByTenants();
                        @endphp

                        <article class="card-clay card-clay-interactive overflow-hidden flex flex-col justify-between min-w-0">

                            <!-- Top Clickable Card: Opens Detailed Showcase Modal -->
                            <div class="cursor-pointer group"
                                @click="activeProp = {
                                     id: {{ $property->id }},
                                     title: {{ json_encode($property->title) }},
                                     address: {{ json_encode($property->address) }},
                                     rent: '{{ number_format($property->monthly_rent, 0) }}',
                                     est_share: {{ (int) round($estPerPax) }},
                                     deposit: {{ (float) ($property->deposit_amount ?: round($property->monthly_rent / max(1, $property->room_count ?: 1))) }},
                                     house_rules: {{ json_encode($property->house_rules ?: "- Quiet hours observed from 11:00 PM to 7:00 AM daily.\n- Strictly no smoking or vaping inside the premises.\n- Visitors of opposite gender strictly prohibited in bedrooms.\n- Maintain cleanliness of common areas (kitchen, toilet, living room).\n- Premature lease termination / early move-out forfeits the security deposit.") }},
                                     distance: '{{ $property->distance_km }}',
                                     gender_preference: {{ json_encode($effectiveGender) }},
                                     is_locked: {{ $isLocked ? 'true' : 'false' }},
                                     latitude: {{ $property->latitude ? (float) $property->latitude : 'null' }},
                                     longitude: {{ $property->longitude ? (float) $property->longitude : 'null' }},
                                     rooms_count: {{ $property->room_count }},
                                     furnishing: {{ json_encode($property->furnishing) }},
                                     amenities: {{ json_encode($property->amenities ?? []) }},
                                     images: {{ json_encode($allImages) }},
                                     video: '{{ $property->property_video ? asset('storage/' . $property->property_video) : '' }}',
                                     landlord_name: {{ json_encode($property->landlord->name ?? 'Verified Landlord') }},
                                     landlord_phone: {{ json_encode($property->landlord->phone_number ?? '-') }},
                                     landlord_id: {{ $property->user_id }},
                                     room_list: {{ json_encode($property->rooms) }}
                                 }; activeImageIndex = 0; detailsModalOpen = true">

                                <!-- Property Image Header -->
                                <div class="relative h-48 bg-[var(--to-well)] flex items-center justify-center border-b border-[var(--to-border)] overflow-hidden">
                                    @if ($property->property_image)
                                        <img src="{{ asset('storage/' . $property->property_image) }}"
                                            alt="{{ $property->title }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @else
                                        <div class="text-center p-4">
                                            <svg class="w-10 h-10 text-[var(--to-border-strong)] mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                            <span class="text-xs font-semibold text-[var(--to-ink-muted)] mt-1 block">Verified Accommodation</span>
                                        </div>
                                    @endif

                                    <!-- Multiple Images Counter Badge -->
                                    @if (count($allImages) > 1)
                                        <div class="absolute bottom-2.5 left-2.5 bg-[#062C30]/85 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg backdrop-blur-sm flex items-center gap-1.5 shadow-sm">
                                            <svg class="w-3.5 h-3.5 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span class="tabular-nums">{{ count($allImages) }} Photos</span>
                                        </div>
                                    @endif

                                    <!-- Video Available Badge -->
                                    @if ($property->property_video)
                                        <div class="absolute bottom-2.5 right-2.5 bg-[var(--to-deep)]/95 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg backdrop-blur-sm flex items-center gap-1 shadow-sm">
                                            <svg class="w-3.5 h-3.5 text-[var(--to-bright)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            </svg>
                                            <span>Video Tour</span>
                                        </div>
                                    @endif

                                    <!-- Verified Status Badge -->
                                    <span class="absolute top-3 right-3 bg-[#062C30]/90 text-[var(--to-ice)] border border-[var(--to-bright)]/40 text-[11px] font-bold px-2.5 py-1 rounded-full shadow-sm backdrop-blur-sm flex items-center gap-1">
                                        <svg class="w-3 h-3 text-[var(--to-bright)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                        URHP Verified
                                    </span>
                                </div>

                                <!-- Card Body Specs -->
                                <div class="p-5 space-y-4">
                                    <div>
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-lg font-extrabold text-[var(--to-deepest)] tabular-nums leading-tight">
                                                    RM {{ number_format($property->monthly_rent, 0) }}
                                                    <span class="text-xs font-medium text-[var(--to-ink-muted)]">/mo</span>
                                                </p>
                                                <p class="text-xs font-bold text-[var(--to-deep)] tabular-nums mt-0.5">
                                                    ~RM {{ number_format($estPerPax, 0) }} <span class="font-medium text-[var(--to-ink-muted)]">/ room pax</span>
                                                </p>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] border border-[var(--to-border)] px-2.5 py-0.5 rounded-lg inline-block tabular-nums">
                                                    {{ $property->room_count }} Bedrooms
                                                </span>
                                                @if ($property->rooms->isNotEmpty())
                                                    <span class="text-[11px] font-bold {{ $totalVacancies > 0 ? 'text-[var(--to-deep)]' : 'text-[var(--to-ink-muted)]' }} block mt-1 tabular-nums">
                                                        {{ $totalVacancies }} Vacanc{{ $totalVacancies === 1 ? 'y' : 'ies' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <h3 class="text-sm sm:text-base font-extrabold text-[var(--to-ink)] mt-3 line-clamp-1 group-hover:text-[var(--to-deep)] transition-colors">
                                            {{ $property->title }}
                                        </h3>
                                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 line-clamp-1">
                                            {{ $property->address }}
                                        </p>
                                    </div>

                                    <!-- Recessed Skeuo Spec Well -->
                                    <div class="skeuo-well rounded-xl p-3 space-y-1.5 text-xs text-[var(--to-ink-secondary)]">
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>Distance: <strong class="text-[var(--to-ink)] tabular-nums">{{ $property->distance_km }} KM</strong> from Campus</span>
                                        </p>
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <span>Furnishing: <strong class="text-[var(--to-ink)]">{{ $property->furnishing }}</strong></span>
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between text-xs font-bold text-[var(--to-deep)] group-hover:text-[var(--to-primary)] transition-colors">
                                        <span>View photos, map &amp; available rooms</span>
                                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Button -->
                            <div class="px-5 pb-5 pt-3 border-t border-[var(--to-border)]/70">
                                <a href="{{ route('chat.start', ['receiverId' => $property->user_id, 'type' => 'property', 'ref_id' => $property->id]) }}"
                                    class="btn-clay-dark w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl text-xs font-bold">
                                    <svg class="w-4 h-4 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>Chat with Landlord</span>
                                </a>
                            </div>

                        </article>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="mt-6">
                    {{ $properties->links() }}
                </div>
            @endif

        </div>

        <!-- Property Details Showcase Modal (2-Column Spacious Experience) -->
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
                        <button type="button" @click="detailsModalOpen = false"
                            aria-label="Close property details"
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

                                <!-- Active Main Image -->
                                <template x-if="activeProp.images && activeProp.images.length > 0">
                                    <img :src="activeProp.images[activeImageIndex]" :alt="activeProp.title"
                                        class="w-full h-full object-cover transition-opacity duration-300">
                                </template>

                                <!-- Empty State -->
                                <template x-if="!activeProp.images || activeProp.images.length === 0">
                                    <div class="text-center p-6 text-[var(--to-ink-muted)]">
                                        <svg class="w-12 h-12 mx-auto text-[var(--to-border-strong)] mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-xs font-semibold">No listing photos uploaded</p>
                                    </div>
                                </template>

                                <!-- Navigation Arrow: Previous (Left) -->
                                <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                                    @click.stop="prev()"
                                    aria-label="Previous photo"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[var(--to-deepest)] flex items-center justify-center shadow-lg transition-transform duration-200 hover:scale-105 z-20 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <!-- Navigation Arrow: Next (Right) -->
                                <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                                    @click.stop="next()"
                                    aria-label="Next photo"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[var(--to-deepest)] flex items-center justify-center shadow-lg transition-transform duration-200 hover:scale-105 z-20 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <!-- Photo Counter Badge -->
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

                        <!-- Video Tour Section (If Available) -->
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
                                <a :href="(activeProp.latitude && activeProp.longitude) ? ('https://www.google.com/maps/dir/?api=1&origin=2.2227,102.4514&destination=' + activeProp.latitude + ',' + activeProp.longitude + '&travelmode=driving') : ('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(activeProp.address || 'UiTM Kampus Jasin'))"
                                    target="_blank" rel="noopener noreferrer"
                                    class="btn-clay-primary text-xs font-semibold px-3.5 py-1.5 rounded-xl flex items-center gap-1.5 whitespace-nowrap self-start sm:self-auto cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    <span>Open in Google Maps</span>
                                </a>
                            </div>

                            <!-- Map Canvas Container -->
                            <div class="relative w-full h-48 sm:h-56 rounded-xl border border-[var(--to-border)] overflow-hidden shadow-inner bg-white">
                                <div id="modalPropertyMap" class="w-full h-full"></div>
                                <div class="absolute bottom-2 left-2 bg-[#062C30]/85 backdrop-blur-sm text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg shadow pointer-events-none z-10 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[var(--to-bright)]"></span>
                                    <span>Destination: UiTM Cawangan Melaka Kampus Jasin</span>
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
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[11px] font-semibold text-[var(--to-deep)] block">Est. Share</span>
                                        <span class="text-xs font-extrabold text-[var(--to-deepest)] bg-[var(--to-ice)] border border-[var(--to-border-strong)] px-2.5 py-0.5 rounded-lg mt-0.5 inline-block tabular-nums">
                                            ~RM <span x-text="activeProp.est_share || Math.round((parseInt(activeProp.rent ? activeProp.rent.replace(/,/g, '') : 1000) || 1000) / ((parseInt(activeProp.rooms_count) || 3) * 2))"></span> / pax
                                        </span>
                                    </div>
                                </div>

                                <!-- Security Deposit Estimate -->
                                <div class="flex items-center justify-between pt-2.5 border-t border-[var(--to-border)] text-xs">
                                    <span class="font-semibold text-[var(--to-ink-secondary)] flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        Security Deposit
                                    </span>
                                    <span class="font-extrabold text-[var(--to-deepest)] tabular-nums">
                                        RM <span x-text="activeProp.deposit ? activeProp.deposit.toFixed(2) : '200.00'"></span>
                                        <span class="text-[11px] text-[var(--to-ink-muted)] font-normal">(Refundable)</span>
                                    </span>
                                </div>

                                <!-- 3 Key Highlights Strip -->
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

                                <!-- Amenities Badges (If Available) -->
                                <template x-if="activeProp.amenities && activeProp.amenities.length > 0">
                                    <div class="pt-2.5 border-t border-[var(--to-border)] space-y-1.5">
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Included Amenities</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            <template x-for="(amenity, idx) in activeProp.amenities" :key="idx">
                                                <span class="px-2.5 py-0.5 bg-white border border-[var(--to-border)] text-[var(--to-ink)] text-[11px] font-semibold rounded-lg"
                                                    x-text="amenity"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- House Rules Preview -->
                                <div class="pt-2.5 border-t border-[var(--to-border)] space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)]">House Rules Preview</span>
                                        <span class="text-[10px] font-semibold text-[var(--to-deep)] bg-[var(--to-ice)] px-2 py-0.5 rounded-md">Landlord Policy</span>
                                    </div>
                                    <p class="text-xs text-[var(--to-ink-secondary)] whitespace-pre-line leading-relaxed max-h-24 overflow-y-auto bg-white p-3 rounded-xl border border-[var(--to-border)]"
                                        x-text="activeProp.house_rules"></p>
                                </div>
                            </div>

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

                                <!-- Empty State for Rooms -->
                                <template x-if="!activeProp.room_list || activeProp.room_list.length === 0">
                                    <div class="p-4 bg-[var(--to-surface-tint)] border border-dashed border-[var(--to-border-strong)] rounded-2xl text-center">
                                        <p class="text-xs text-[var(--to-ink-muted)] font-medium">
                                            Individual room slots are not yet configured. Please chat with the landlord for room inquiries.
                                        </p>
                                    </div>
                                </template>

                                <!-- Populated Rooms List -->
                                <template x-if="activeProp.room_list && activeProp.room_list.length > 0">
                                    <div class="space-y-2 max-h-56 overflow-y-auto pr-0.5">
                                        <template x-for="room in activeProp.room_list" :key="room.id">
                                            <div class="p-3 bg-white border border-[var(--to-border)] hover:border-[var(--to-primary)] rounded-2xl flex items-center justify-between gap-3 transition-colors">
                                                <div class="space-y-0.5 min-w-0">
                                                    <div class="flex items-center gap-1.5">
                                                        <p class="font-extrabold text-[var(--to-ink)] text-xs truncate" x-text="room.room_name"></p>
                                                        <template x-if="room.is_candidate_room">
                                                            <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] text-[10px] font-bold px-2 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                                                Occupied
                                                            </span>
                                                        </template>
                                                    </div>
                                                    <p class="text-[11px] text-[var(--to-ink-muted)] flex items-center gap-1 tabular-nums">
                                                        <span>Capacity:</span>
                                                        <strong class="text-[var(--to-ink)]" x-text="(room.tenants ? room.tenants.length : 0) + ' / ' + room.capacity + ' Occupants'"></strong>
                                                        <template x-if="room.vacancies_count > 0">
                                                            <span class="text-[var(--to-deep)] font-bold ml-1" x-text="'(' + room.vacancies_count + ' left)'"></span>
                                                        </template>
                                                    </p>
                                                </div>

                                                @if($activeTenancy)
                                                    <button type="button" disabled
                                                        class="px-3.5 py-1.5 bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)] text-[11px] font-bold rounded-xl cursor-not-allowed shrink-0"
                                                        title="Application locked: You currently have an active tenancy.">
                                                        <span>Locked (Active Resident)</span>
                                                    </button>
                                                @else
                                                    <button type="button"
                                                        @click="selectedRoom = room; appCheckIn = ''; appTermMonths = 6; applyModalOpen = true"
                                                        class="btn-clay-primary px-3.5 py-1.5 text-[11px] font-bold rounded-xl shrink-0 cursor-pointer">
                                                        Apply Room
                                                    </button>
                                                @endif
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Sticky Action Footer: Chat with Landlord -->
                        <div class="pt-3 border-t border-[var(--to-border)] space-y-2">
                            <a :href="'{{ url('chat/start') }}/' + activeProp.landlord_id + '?type=property&ref_id=' + activeProp.id"
                                class="btn-clay-dark w-full py-3 px-4 text-xs font-bold rounded-2xl flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span>Chat with Landlord (<span x-text="activeProp.landlord_name || 'Landlord'"></span>)</span>
                            </a>
                            <a :href="'{{ route('landlord-reports.create') }}?landlord_id=' + activeProp.landlord_id + '&property_id=' + activeProp.id"
                                class="w-full py-2 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-2xl transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Report Landlord</span>
                            </a>
                            <p class="text-[11px] text-center text-[var(--to-ink-muted)]">
                                Official UiTM NR Housing Channel for direct in-app communication
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Filter Modal (Alpine.js) -->
        <div x-show="filterOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/60 backdrop-blur-sm p-4">
            <div @click.away="filterOpen = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-5">
                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <h3 class="text-base font-extrabold text-[var(--to-ink)]">Filter Properties</h3>
                    <button type="button" @click="filterOpen = false" aria-label="Close filter modal"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                </div>

                <form method="GET" action="{{ route('properties.directory') }}" class="space-y-4 text-xs">
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Max Room Budget (RM / Pax)</label>
                            <input type="number" name="max_budget" value="{{ request('max_budget') }}" placeholder="e.g. 200"
                                class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Max Distance (KM)</label>
                            <input type="number" step="0.5" name="max_distance" value="{{ request('max_distance') }}" placeholder="e.g. 3.0"
                                class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Furnishing Status</label>
                            <select name="furnishing" class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <option value="">All Furnishing Types</option>
                                <option value="Fully Furnished" {{ request('furnishing') == 'Fully Furnished' ? 'selected' : '' }}>Fully Furnished</option>
                                <option value="Partially Furnished" {{ request('furnishing') == 'Partially Furnished' ? 'selected' : '' }}>Partially Furnished</option>
                                <option value="Unfurnished" {{ request('furnishing') == 'Unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Sort By</label>
                            <select name="sort" class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <option value="">Default (Latest Verified Listings)</option>
                                <option value="nearest" {{ request('sort') == 'nearest' ? 'selected' : '' }}>Nearest to Campus (Distance)</option>
                                <option value="lowest_price" {{ request('sort') == 'lowest_price' ? 'selected' : '' }}>Lowest Room Price First</option>
                                <option value="most_vacancies" {{ request('sort') == 'most_vacancies' ? 'selected' : '' }}>Most Vacancies Available</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-[var(--to-border)]">
                        <a href="{{ route('properties.directory') }}"
                            class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-bold transition-colors flex items-center gap-1.5 text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Reset Filters</span>
                        </a>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="filterOpen = false"
                                class="btn-clay-soft px-4 py-2 rounded-xl font-bold cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit"
                                class="btn-clay-primary px-5 py-2 rounded-xl font-bold cursor-pointer">
                                Apply Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Room Tenancy Application Modal -->
        <div x-show="applyModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-[#062C30]/65 backdrop-blur-xs p-4"
            @click.self="applyModalOpen = false">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4">

                <!-- Modal Header with Back Arrow Navigation -->
                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <div class="flex items-center gap-2.5">
                        <button type="button"
                            @click.stop="applyModalOpen = false"
                            class="btn-clay-soft w-8 h-8 flex items-center justify-center rounded-full cursor-pointer"
                            title="Back" aria-label="Back to property details">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </button>
                        <span class="text-xs font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-1 rounded-lg border border-[var(--to-border-strong)]">
                            Room Tenancy Application
                        </span>
                    </div>
                    <button type="button"
                        @click.stop="applyModalOpen = false"
                        aria-label="Close application modal"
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
                    <div class="flex items-center justify-between text-[11px] pt-1.5 border-t border-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                        <span class="flex items-center gap-1 tabular-nums">
                            <span class="text-[var(--to-ink-muted)]">Estimated Deposit:</span>
                            <strong class="text-[var(--to-ink)]" x-text="'RM ' + (activeProp.deposit ? activeProp.deposit.toFixed(2) : '200.00')"></strong>
                        </span>
                        <span class="text-[11px] text-[var(--to-deep)] font-medium">Payable upon contract offer acceptance</span>
                    </div>
                </div>

                <!-- Step 1 Notice Banner -->
                <div class="p-3 bg-[var(--to-ice)]/65 border border-[var(--to-border-strong)] rounded-xl text-xs text-[var(--to-deepest)] flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[var(--to-deep)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="leading-relaxed">
                        <strong>Application Step:</strong> Submit your dates to apply. When the landlord approves, they will issue the official digital tenancy agreement for your electronic review, signature, and deposit transfer.
                    </p>
                </div>

                <form action="{{ route('rental.applications.store') }}" method="POST"
                    @submit="if(appCheckIn && appCheckIn < todayDate) { $event.preventDefault(); alert('Start date cannot be in the past.'); }"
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
                                <option value="6">6 Months (1 Semester)</option>
                                <option value="12">12 Months (1 Academic Year)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Computed Lease Schedule & Continuous Holiday Rent Policy -->
                    <div class="skeuo-well p-3.5 rounded-xl space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[var(--to-ink-muted)] font-medium">Computed Lease End Date:</span>
                            <strong class="text-[var(--to-deepest)] font-bold tabular-nums" x-text="computedEndDate"></strong>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[var(--to-ink-muted)] font-medium">Monthly Billing Schedule:</span>
                            <span class="font-bold text-[var(--to-ink)] tabular-nums" x-text="appTermMonths + ' monthly payments'"></span>
                        </div>
                        <div class="pt-2 mt-1 text-[11px] text-amber-950 bg-amber-50 p-2.5 rounded-lg border border-amber-200 leading-relaxed">
                            <strong>Continuous Rent Policy:</strong> Rent is payable every month throughout the agreed tenancy, including semester breaks and holidays, even when you are away.
                        </div>
                    </div>

                    <div class="p-3 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-xl">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_private" value="1"
                                class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                            <div>
                                <span class="font-bold text-[var(--to-ink)] block">Conquer Private Room</span>
                                <span class="text-[11px] text-[var(--to-ink-muted)] block">Take the entire room individually (pays double share).</span>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block font-semibold text-[var(--to-ink)] mb-1.5">Message to Landlord (Optional)</label>
                        <textarea name="message" rows="2" placeholder="Introduce yourself (e.g., semester, faculty, habits)..."
                            class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]"></textarea>
                    </div>

                    <div class="flex items-center justify-end pt-3 border-t border-[var(--to-border)]">
                        @if($activeTenancy)
                            <div class="w-full p-3 bg-amber-50 border border-amber-200 rounded-xl text-center">
                                <p class="text-xs font-bold text-amber-950">Application Locked</p>
                                <p class="text-[11px] text-amber-900 mt-0.5">
                                    You already occupy a room at {{ $activeTenancy->property?->title ?? 'your registered accommodation' }}.
                                </p>
                            </div>
                        @else
                            <button type="submit"
                                class="btn-clay-primary px-6 py-2.5 font-bold rounded-xl cursor-pointer text-xs">
                                Submit Application
                            </button>
                        @endif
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
                <div class="h-full w-full bg-[#EEF8F7] p-4 flex flex-col justify-center items-center text-center space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#D9FAF6] text-[#0B6B6E] border border-[#C5E4E0] flex items-center justify-center font-bold shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#062C30]">${title || 'Pinned Property Location'}</h4>
                        <p class="text-[11px] text-[#4C7175] mt-0.5">Coordinates: ${propertyLat.toFixed(4)}, ${propertyLng.toFixed(4)} (~${directDist} KM from UiTM Kampus Jasin)</p>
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
                        title: 'UiTM Cawangan Melaka Kampus Jasin',
                        icon: {
                            url: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png'
                        }
                    });

                    const uitmInfo = new google.maps.InfoWindow({
                        content: '<div style="font-weight: 800; font-size: 11px; padding: 2px; color: #062C30;">UiTM Cawangan Melaka Kampus Jasin</div>'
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
    </script>
</x-app-layout>
