<x-app-layout>
    <!-- Alpine.js State: Controls Modals, Room Application & Image Sliders -->
    <div x-data="{
        filterOpen: false,
        detailsModalOpen: false,
        applyModalOpen: false,
        selectedRoom: null,
        activeProp: { images: [], room_list: [] },
        activeImageIndex: 0,
        next() {
            if (this.activeProp.images && this.activeProp.images.length > 0) {
                this.activeImageIndex = (this.activeImageIndex + 1) % this.activeProp.images.length;
            }
        },
        prev() {
            if (this.activeProp.images && this.activeProp.images.length > 0) {
                this.activeImageIndex = (this.activeImageIndex - 1 + this.activeProp.images.length) % this.activeProp.images.length;
            }
        }
    }"
        @keydown.escape.window="detailsModalOpen = false; filterOpen = false; applyModalOpen = false"
        @keydown.arrow-right.window="if(detailsModalOpen) next()" @keydown.arrow-left.window="if(detailsModalOpen) prev()"
        class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Portal Header -->
            <div
                class="bg-[#1e1b4b] rounded-2xl shadow-sm p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span
                            class="text-[10px] font-bold tracking-widest uppercase bg-purple-900/90 text-purple-200 px-2.5 py-0.5 rounded border border-purple-700/50">
                            Student Accommodation Finder
                        </span>
                        <span class="text-xs text-indigo-300 font-medium">Session 2026/2027</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight mt-2">
                        Verified House Rental Directory
                    </h1>
                    <p class="text-xs text-indigo-200 mt-1">
                        Browse authorized off-campus accommodation listings vetted by UiTM Cawangan Melaka Kampus Jasin.
                    </p>
                </div>
                <div
                    class="text-xs bg-white/10 border border-white/20 px-3.5 py-1.5 rounded-full font-semibold flex items-center gap-2 self-start md:self-auto">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Student: {{ Auth::user()?->name ?? 'Enrolled Student' }}
                </div>
            </div>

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
                        @if (request('max_budget') || request('max_distance') || request('furnishing'))
                            <span class="w-2 h-2 rounded-full bg-[#3b0764]"></span>
                        @endif
                    </button>

                    <!-- Search Submit Button -->
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl text-xs font-bold shadow-sm transition">
                        Search
                    </button>

                    @if (request()->hasAny(['search', 'max_budget', 'max_distance', 'furnishing']))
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
                        @endphp

                        <div
                            class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">

                            <!-- Top Clickable Card: Opens Detailed Showcase Modal -->
                            <div class="cursor-pointer"
                                @click="activeProp = {
                                     id: {{ $property->id }},
                                     title: '{{ addslashes($property->title) }}',
                                     address: '{{ addslashes($property->address) }}',
                                     rent: '{{ number_format($property->monthly_rent, 0) }}',
                                     distance: '{{ $property->distance_km }}',
                                     rooms_count: {{ $property->room_count }},
                                     furnishing: '{{ $property->furnishing }}',
                                     amenities: {{ json_encode($property->amenities ?? []) }},
                                     images: {{ json_encode($allImages) }},
                                     video: '{{ $property->property_video ? asset('storage/' . $property->property_video) : '' }}',
                                     landlord_name: '{{ addslashes($property->landlord->name ?? 'Verified Landlord') }}',
                                     landlord_phone: '{{ $property->landlord->phone_number ?? '-' }}',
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
                                        UPNR Verified
                                    </span>
                                </div>

                                <!-- Card Body Specs -->
                                <div class="p-5 space-y-3">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <p class="text-lg font-black text-[#3b0764]">
                                                RM {{ number_format($property->monthly_rent, 0) }}
                                                <span class="text-xs font-normal text-slate-400">/month</span>
                                            </p>
                                            <span
                                                class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md">
                                                {{ $property->room_count }} Bedrooms
                                            </span>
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

        <!-- Comprehensive Property Details Showcase Modal -->
        <div x-show="detailsModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="detailsModalOpen = false"
                class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">

                <!-- Modal Top Bar -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span
                            class="bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">
                            UPNR Verified Accommodation
                        </span>
                        <h3 class="text-sm font-black text-slate-800" x-text="activeProp.title"></h3>
                    </div>
                    <button type="button" @click="detailsModalOpen = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <!-- Main Photo Gallery Viewer with Slider Navigation -->
                <div class="space-y-2">
                    <div
                        class="h-64 sm:h-80 bg-slate-900 rounded-2xl overflow-hidden relative flex items-center justify-center border border-slate-200 group">

                        <!-- Main Active Image -->
                        <template x-if="activeProp.images && activeProp.images.length > 0">
                            <img :src="activeProp.images[activeImageIndex]" :alt="activeProp.title"
                                class="w-full h-full object-contain">
                        </template>

                        <template x-if="!activeProp.images || activeProp.images.length === 0">
                            <div class="text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-xs font-semibold mt-1 block">No Photos Available</span>
                            </div>
                        </template>

                        <!-- Navigation Arrow: Previous (Left) -->
                        <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                            @click.stop="prev()"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm shadow transition z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <!-- Navigation Arrow: Next (Right) -->
                        <button type="button" x-show="activeProp.images && activeProp.images.length > 1"
                            @click.stop="next()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm shadow transition z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Counter Pill Badge -->
                        <template x-if="activeProp.images && activeProp.images.length > 1">
                            <div
                                class="absolute bottom-3 right-3 bg-black/75 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg backdrop-blur-sm z-10">
                                <span
                                    x-text="'Photo ' + (activeImageIndex + 1) + ' of ' + activeProp.images.length"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Clickable Thumbnails Strip -->
                    <template x-if="activeProp.images && activeProp.images.length > 1">
                        <div class="flex items-center gap-2 overflow-x-auto pb-1">
                            <template x-for="(imgUrl, idx) in activeProp.images" :key="idx">
                                <button type="button" @click="activeImageIndex = idx"
                                    :class="activeImageIndex === idx ? 'ring-2 ring-purple-600 opacity-100 scale-105' :
                                        'opacity-60 hover:opacity-100'"
                                    class="w-16 h-16 rounded-xl overflow-hidden border border-slate-200 flex-shrink-0 transition transform">
                                    <img :src="imgUrl" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Video Walkthrough Player (If Available) -->
                <template x-if="activeProp.video">
                    <div class="space-y-1.5 pt-2 border-t border-slate-100">
                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 uppercase">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Video Walkthrough / Tour</span>
                        </div>
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-black">
                            <video :src="activeProp.video" controls class="w-full max-h-64 object-contain"></video>
                        </div>
                    </div>
                </template>

                <!-- Full Address & Financial Specs -->
                <div class="space-y-3 pt-2 border-t border-slate-100 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Physical Address</span>
                        <p class="font-medium text-slate-800 mt-0.5" x-text="activeProp.address"></p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
                        <div class="p-2.5 bg-purple-50/60 rounded-xl border border-purple-100">
                            <span class="text-[10px] font-bold text-[#3b0764] uppercase block">Monthly Rent</span>
                            <p class="text-sm font-black text-[#3b0764] mt-0.5">RM <span
                                    x-text="activeProp.rent"></span></p>
                        </div>
                        <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Distance</span>
                            <p class="text-sm font-bold text-slate-800 mt-0.5"><span
                                    x-text="activeProp.distance"></span> KM</p>
                        </div>
                        <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Bedrooms</span>
                            <p class="text-sm font-bold text-slate-800 mt-0.5"><span
                                    x-text="activeProp.rooms_count"></span> Rooms</p>
                        </div>
                        <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Furnishing</span>
                            <p class="text-sm font-bold text-slate-800 mt-0.5 truncate"
                                x-text="activeProp.furnishing"></p>
                        </div>
                    </div>
                </div>

                <!-- Available Rooms List with Apply Button -->
                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">Available Rooms in This
                        House</h4>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        <template x-for="room in (activeProp.room_list || [])" :key="room.id">
                            <div
                                class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                                <div>
                                    <p class="font-bold text-slate-800" x-text="room.room_name"></p>
                                    <p class="text-[10px] text-slate-400">
                                        Capacity: <span
                                            x-text="(room.tenants ? room.tenants.length : 0) + ' / ' + room.capacity + ' Occupants'"></span>
                                    </p>
                                </div>
                                <button type="button"
                                    @click="selectedRoom = room; applyModalOpen = true; detailsModalOpen = false"
                                    class="px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-lg transition">
                                    Apply Room
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Dual Action Workflow Buttons -->
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-3">
                    <a :href="'{{ route('housemates.index') }}'"
                        class="w-full sm:flex-1 py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Find Housemates for This House</span>
                    </a>

                    <a
                        :href="'{{ url('chat/start') }}/' + activeProp.landlord_id +
                            '?type=property&ref_id=' + activeProp.id"
                        class="w-full sm:flex-1 py-3 px-4 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Chat with Landlord</span>
                    </a>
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

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Max Budget (RM)</label>
                            <input type="number" name="max_budget" value="{{ request('max_budget') }}" placeholder="e.g. 400"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">Max Distance (KM)</label>
                            <input type="number" step="0.5" name="max_distance" value="{{ request('max_distance') }}" placeholder="e.g. 3.0"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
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

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="filterOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl font-bold shadow-sm transition">
                            Apply Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Room Tenancy Application Modal -->
        <div x-show="applyModalOpen" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="applyModalOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                            Room Application
                        </span>
                        <h3 class="text-sm font-black text-slate-800 mt-1" x-text="selectedRoom ? selectedRoom.room_name : 'Select Room '">
                        </h3>
                </div>
                <button type="button" @click="applyModalOpen = false"
                    class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
            </div>

            <form action="{{ route('rental.applications.store') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="room_id" :value="selectedRoom ? selectedRoom.id : ''">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Check-in Date *</label>
                        <input type="date" name="check_in_date" required min="{{ date('Y-m-d') }}"
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Check-out Date *</label>
                        <input type="date" name="check_out_date" required min="{{ date('Y-m-d') }}"
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                    </div>
                </div>

                <div class="p-3 bg-purple-50/50 border border-purple-200 rounded-xl">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_private" value="1"
                            class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                        <div>
                            <span class="font-bold text-slate-800 block">Conquer Private Room</span>
                            <span class="text-[10px] text-slate-500 block">Take the entire room individually (pays
                                double share).</span>
                        </div>
                    </label>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Message to Landlord (Optional)</label>
                    <textarea name="message" rows="2" placeholder="Introduce yourself (e.g., semester, faculty, habits)..."
                        class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="applyModalOpen = false"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white font-bold rounded-xl shadow transition">
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>

    </div>
</x-app-layout>
