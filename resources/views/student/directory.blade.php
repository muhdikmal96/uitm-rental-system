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
        class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>🏡</span>
                        <span class="tracking-wide uppercase">Student Accommodation Finder</span>
                        <span class="text-purple-300 font-normal">&bull; Session 2026/2027</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        Verified House Rental Directory
                    </h1>
                </div>
                <div class="flex items-center gap-2 self-start md:self-auto flex-wrap">
                    <div
                        class="text-xs bg-white/10 border border-white/15 backdrop-blur-xs px-3.5 py-2 rounded-xl font-semibold flex items-center gap-2.5 shadow-2xs max-w-full">
                        <span class="w-2 h-2 rounded-full flex-shrink-0 {{ !empty($studentGender) ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                        <span class="inline-block truncate max-w-[220px] whitespace-nowrap align-middle font-bold text-white" title="Student: {{ Auth::user()?->name ?? 'Enrolled Student' }}">
                            {{ \Illuminate\Support\Str::words(Auth::user()?->name ?? 'Enrolled Student', 3, '...') }}
                        </span>
                        @if (!empty($studentGender))
                            <span class="flex-shrink-0 text-[10px] font-black px-2 py-0.5 rounded-md bg-blue-500/30 text-blue-200 border border-blue-400/30 uppercase tracking-wider">
                                {{ ucfirst($studentGender) }}
                            </span>
                        @endif
                    </div>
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

            <!-- Active Tenancy Restriction Banner for Current Residents -->
            @if ($activeTenancy)
                <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-black uppercase tracking-wider bg-amber-200/80 text-amber-900 px-2 py-0.5 rounded">Active Resident</span>
                                <h3 class="text-xs font-bold text-amber-950">Active Tenancy Notice</h3>
                            </div>
                            <p class="text-xs text-amber-900/90 mt-1 leading-relaxed">
                                You currently occupy <strong>{{ $activeTenancy->room?->room_name ?? 'a room' }}</strong> at <strong>{{ $activeTenancy->property?->title ?? 'your registered accommodation' }}</strong>. You can browse verified listings, but new room applications are locked while your current tenancy contract is active.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('student.accommodation') }}"
                        class="px-4 py-2.5 bg-amber-700 hover:bg-amber-800 text-white text-xs font-bold rounded-xl shadow-sm transition whitespace-nowrap self-start sm:self-center cursor-pointer inline-flex items-center gap-1.5">
                        <span>My Accommodation</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @endif

            <!-- Search Bar & Filter Controls -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <form method="GET" action="{{ route('properties.directory') }}"
                    class="flex flex-col sm:flex-row items-center gap-3">
                    <div class="relative flex-1 w-full">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by area name (e.g. Taman Seri Jasin, Taman Maju, Merlimau)..."
                            class="w-full text-xs py-2.5 pl-10 pr-4 rounded-xl border border-slate-300 focus:border-purple-600 focus:ring-purple-600 shadow-sm">
                        <div
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Filter Toggle Button -->
                    <button type="button" @click="filterOpen = true"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-50 border border-slate-300 hover:bg-slate-100 rounded-xl text-xs font-bold text-slate-700 shadow-sm transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Filter</span>
                        @if (request('max_budget') || request('max_distance') || request('furnishing') || request('sort'))
                            <span class="w-2 h-2 rounded-full bg-[#3b0764]"></span>
                        @endif
                    </button>

                    <!-- Search Submit Button -->
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl text-xs font-bold shadow-sm transition">
                        Search
                    </button>

                    @if (request()->hasAny(['search', 'max_budget', 'max_distance', 'furnishing', 'sort']))
                        <a href="{{ route('properties.directory') }}"
                            class="text-xs text-slate-500 hover:text-slate-800 font-semibold underline whitespace-nowrap">
                            Clear Filter
                        </a>
                    @endif
                </form>
            </div>

            <!-- Properties Grid -->
            @if ($properties->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                    <div
                        class="w-12 h-12 rounded-full bg-purple-50 text-[#3b0764] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">No verified properties found</h3>
                    <p class="text-xs text-slate-400 mt-1">There are no approved listings matching your filter criteria
                        right now.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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

                        <div
                            class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">

                            <!-- Top Clickable Card: Opens Detailed Showcase Modal -->
                            <div class="cursor-pointer"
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
                                <div
                                    class="relative h-48 bg-slate-100 flex items-center justify-center border-b border-slate-100 overflow-hidden group">
                                    @if ($property->property_image)
                                        <img src="{{ asset('storage/' . $property->property_image) }}"
                                            alt="{{ $property->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="text-center p-4">
                                            <svg class="w-10 h-10 text-slate-300 mx-auto" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                            <span class="text-[11px] font-semibold text-slate-400 mt-1 block">Verified
                                                Accommodation</span>
                                        </div>
                                    @endif

                                    <!-- Multiple Images Counter Badge -->
                                    @if (count($allImages) > 1)
                                        <div
                                            class="absolute bottom-2.5 left-2.5 bg-slate-900/80 text-white text-[10px] font-bold px-2 py-0.5 rounded-md backdrop-blur-sm flex items-center gap-1 shadow">
                                            <svg class="w-3 h-3 text-purple-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ count($allImages) }} Photos
                                        </div>
                                    @endif

                                    <!-- Video Available Badge -->
                                    @if ($property->property_video)
                                        <div
                                            class="absolute bottom-2.5 right-2.5 bg-emerald-600/90 text-white text-[10px] font-bold px-2 py-0.5 rounded-md backdrop-blur-sm flex items-center gap-1 shadow">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            </svg>
                                            Video Tour
                                        </div>
                                    @endif

                                    <!-- Verified Status Badge -->
                                    <span
                                        class="absolute top-3 right-3 bg-emerald-600/95 text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm backdrop-blur-sm flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        URHP Verified
                                    </span>
                                </div>

                                <!-- Card Body Specs -->
                                <div class="p-5 space-y-3">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <div>
                                                <p class="text-base sm:text-lg font-black text-[#3b0764]">
                                                    RM {{ number_format($property->monthly_rent, 0) }}
                                                    <span class="text-xs font-normal text-slate-400">/mo</span>
                                                </p>
                                                <p class="text-[10px] font-extrabold text-emerald-700">
                                                    ~RM {{ number_format($estPerPax, 0) }} <span class="font-normal text-slate-500">/ room pax</span>
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <span
                                                    class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md inline-block">
                                                    {{ $property->room_count }} Bedrooms
                                                </span>
                                                @if ($property->rooms->isNotEmpty())
                                                    <span class="text-[10px] font-bold {{ $totalVacancies > 0 ? 'text-indigo-600' : 'text-slate-400' }} block mt-0.5">
                                                        {{ $totalVacancies }} Vacanc{{ $totalVacancies === 1 ? 'y' : 'ies' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <h3
                                            class="text-sm font-extrabold text-slate-800 mt-1.5 line-clamp-1 group-hover:text-purple-700 transition">
                                            {{ $property->title }}
                                        </h3>
                                        <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                                            {{ $property->address }}
                                        </p>
                                    </div>

                                    <!-- House Details Specs -->
                                    <div class="space-y-1.5 border-t border-slate-100 pt-3 text-[11px] text-slate-600">
                                        <p class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>Distance: <b>{{ $property->distance_km }} KM</b> from Campus</span>
                                        </p>
                                        <p class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <span>Furnishing: <b>{{ $property->furnishing }}</b></span>
                                        </p>
                                        <p class="text-[10px] text-purple-700 font-bold hover:underline pt-1">
                                            Click to view all photos & details &rarr;
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Button -->
                            <div class="px-5 pb-5 pt-2 border-t border-slate-100">
                                <a href="{{ route('chat.start', ['receiverId' => $property->user_id, 'type' => 'property', 'ref_id' => $property->id]) }}"
                                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl text-xs font-bold shadow-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    Chat with Landlord
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="mt-6">
                    {{ $properties->links() }}
                </div>
            @endif

        </div>

        <!-- Property Details Showcase Modal (Modern 2-Column Spacious Experience) -->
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
                                URHP Verified Accommodation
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

                                <!-- Security Deposit Estimate Badge -->
                                <div class="flex items-center justify-between pt-2 border-t border-purple-100/70 text-xs">
                                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        Security Deposit
                                    </span>
                                    <span class="font-extrabold text-[#3b0764] text-xs">
                                        RM <span x-text="activeProp.deposit ? activeProp.deposit.toFixed(2) : '200.00'"></span>
                                        <span class="text-[10px] text-slate-400 font-normal">(Refundable)</span>
                                    </span>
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

                                <!-- Amenities Badges (If Available) -->
                                <template x-if="activeProp.amenities && activeProp.amenities.length > 0">
                                    <div class="pt-2 border-t border-purple-100/70 space-y-1.5">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Included Amenities</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            <template x-for="(amenity, idx) in activeProp.amenities" :key="idx">
                                                <span class="px-2 py-0.5 bg-white border border-purple-100 text-slate-700 text-[10px] font-bold rounded-md shadow-2xs"
                                                    x-text="amenity"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- House Rules Preview -->
                                <div class="pt-2 border-t border-purple-100/70 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">House Rules Preview</span>
                                        <span class="text-[9px] font-semibold text-purple-700 bg-purple-100 px-1.5 py-0.2 rounded">Landlord Policy</span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-medium whitespace-pre-line leading-relaxed max-h-24 overflow-y-auto bg-white/70 p-2.5 rounded-xl border border-purple-100/60"
                                        x-text="activeProp.house_rules"></p>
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
                                                            <span class="bg-purple-100 text-[#3b0764] text-[9px] font-black px-1.5 py-0.2 rounded-full border border-purple-200">
                                                                Occupied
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

                                                @if($activeTenancy)
                                                    <button type="button" disabled
                                                        class="px-3.5 py-1.5 bg-slate-100 text-slate-400 border border-slate-200 text-[11px] font-bold rounded-xl shadow-2xs cursor-not-allowed flex-shrink-0"
                                                        title="Application locked: You currently have an active tenancy.">
                                                        <span>Locked (Active Resident)</span>
                                                    </button>
                                                @else
                                                    <button type="button"
                                                        @click="selectedRoom = room; appCheckIn = ''; appTermMonths = 6; applyModalOpen = true"
                                                        class="px-3.5 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-xl shadow-xs transition flex-shrink-0 cursor-pointer">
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
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <a :href="'{{ url('chat/start') }}/' + activeProp.landlord_id + '?type=property&ref_id=' + activeProp.id"
                                class="w-full py-3 px-4 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-2xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span>Chat with Landlord (<span x-text="activeProp.landlord_name || 'Landlord'"></span>)</span>
                            </a>
                            <a :href="'{{ route('landlord-reports.create') }}?landlord_id=' + activeProp.landlord_id + '&property_id=' + activeProp.id"
                                class="w-full py-2 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-2xl transition flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Report Landlord</span>
                            </a>
                            <p class="text-[10px] text-center text-slate-400">
                                Official UiTM NR Housing Channel &bull; Direct in-app communication
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Filter Modal (Alpine.js) -->
        <div x-show="filterOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="filterOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Filter Properties</h3>
                    <button type="button" @click="filterOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form method="GET" action="{{ route('properties.directory') }}" class="space-y-4 text-xs">
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Max Room Budget (RM / Pax)</label>
                            <input type="number" name="max_budget" value="{{ request('max_budget') }}" placeholder="e.g. 200"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Max Distance (KM)</label>
                            <input type="number" step="0.5" name="max_distance" value="{{ request('max_distance') }}" placeholder="e.g. 3.0"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Furnishing Status</label>
                            <select name="furnishing" class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                <option value="">All Furnishing Types</option>
                                <option value="Fully Furnished" {{ request('furnishing') == 'Fully Furnished' ? 'selected' : '' }}>Fully Furnished</option>
                                <option value="Partially Furnished" {{ request('furnishing') == 'Partially Furnished' ? 'selected' : '' }}>Partially Furnished</option>
                                <option value="Unfurnished" {{ request('furnishing') == 'Unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Sort By</label>
                            <select name="sort" class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                <option value="">Default (Latest Verified Listings)</option>
                                <option value="nearest" {{ request('sort') == 'nearest' ? 'selected' : '' }}>Nearest to Campus (Distance)</option>
                                <option value="lowest_price" {{ request('sort') == 'lowest_price' ? 'selected' : '' }}>Lowest Room Price First</option>
                                <option value="most_vacancies" {{ request('sort') == 'most_vacancies' ? 'selected' : '' }}>Most Vacancies Available</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                        <a href="{{ route('properties.directory') }}"
                            class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-bold transition flex items-center gap-1.5 text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Reset Filters</span>
                        </a>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="filterOpen = false"
                                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl font-bold shadow-sm transition">
                                Apply Filter
                            </button>
                        </div>
                    </div>
                </form>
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
                    <div class="flex items-center justify-between text-[11px] pt-1 border-t border-purple-100/40 text-slate-500">
                        <span class="flex items-center gap-1">
                            <span class="text-slate-400">Estimated Deposit:</span>
                            <strong class="text-slate-800" x-text="'RM ' + (activeProp.deposit ? activeProp.deposit.toFixed(2) : '200.00')"></strong>
                        </span>
                        <span class="text-[10px] text-purple-700 italic">Payable upon contract offer acceptance</span>
                    </div>
                </div>

                <!-- Step 1 Notice Banner -->
                <div class="p-2.5 bg-purple-50/70 border border-purple-200 rounded-xl text-[11px] text-purple-900 flex items-start gap-2">
                    <svg class="w-4 h-4 text-purple-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p>
                        <strong>Application Step:</strong> Submit your dates to apply. When the landlord approves, they will issue the official digital tenancy agreement for your electronic review, signature, and deposit transfer.
                    </p>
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
                        @if($activeTenancy)
                            <div class="w-full p-3 bg-amber-50 border border-amber-200 rounded-xl text-center">
                                <p class="text-xs font-bold text-amber-900">Application Locked</p>
                                <p class="text-[11px] text-amber-800 mt-0.5">
                                    You already occupy a room at {{ $activeTenancy->property?->title ?? 'your registered accommodation' }}.
                                </p>
                            </div>
                        @else
                            <button type="submit"
                                class="px-6 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white font-bold rounded-xl shadow transition cursor-pointer text-xs">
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
    </script>
</x-app-layout>
