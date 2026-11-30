<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Back to Listings Navigation Link -->
            <div>
                <a href="{{ route('landlord.properties') }}"
                    class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-purple-900 transition bg-white px-3.5 py-2 rounded-xl border border-slate-200 shadow-xs">
                    <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to My Listed Properties</span>
                </a>
            </div>

            <!-- Standardized Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>📝</span>
                        <span class="tracking-wide uppercase">New Property Registration</span>
                        <span class="text-purple-300 font-normal">&bull; Official UPNR Verification</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        Register New Rental House
                    </h1>
                </div>
            </div>

            <!-- Flash Error Message (Validation or Server Error) -->
            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl shadow-xs">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="text-xs font-bold text-rose-800">Please review and correct the errors below:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-700 space-y-0.5 ml-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Registration Form -->
            <form x-data="{ isSubmitting: false }" @submit="isSubmitting = true" action="{{ route('landlord.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section 1: Basic Information -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">1</span>
                            <span>Property Details & Pricing</span>
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Specify basic title, full address, and monthly rent.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Property Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            placeholder="e.g. Taman Maju Rental House, Jasin"
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Monthly Rent (RM) *</label>
                            <input type="number" name="monthly_rent" value="{{ old('monthly_rent') }}" required
                                placeholder="e.g. 1200"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700 uppercase">Distance to UiTM Jasin (KM) *</label>
                                <span id="distanceManualHint" class="text-[9px] text-purple-700 font-bold hidden">Manual Entry Mode</span>
                            </div>
                            <input type="number" step="0.1" name="distance_km" id="distanceKmInput"
                                value="{{ old('distance_km') }}" required readonly placeholder="Auto-calculated from Map Pin"
                                class="w-full text-xs rounded-xl border-slate-300 bg-slate-100 text-slate-600 font-bold focus:ring-purple-600 focus:border-purple-600 cursor-not-allowed transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Physical House Address *</label>
                        <textarea name="address" id="propertyAddress" rows="2" required
                            placeholder="Full physical house address or search on map..."
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Section 2: Interactive Google Maps Location Picker -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">2</span>
                                <span>Pin Property Location</span>
                            </h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">Drag the red marker to your house location for driving distance routing.</p>
                        </div>
                        <span id="mapStatusPill"
                            class="text-[10px] text-purple-700 font-bold bg-purple-50 px-2.5 py-1 rounded-full border border-purple-200 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-600 animate-pulse"></span>
                            Google Maps Routing
                        </span>
                    </div>

                    <!-- API Key Fallback Notice -->
                    <div id="gmapsWarningNotice" class="hidden p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-1 text-xs">
                        <div class="flex items-center gap-1.5 font-bold text-amber-800">
                            <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Google Maps API Inactive / Unrestricted Key Required</span>
                        </div>
                        <p class="text-[11px] text-amber-700 leading-relaxed">
                            Interactive Google routing paused. Distance (KM) & physical address inputs are <strong>unlocked for manual entry</strong> so you can still publish your property.
                        </p>
                    </div>

                    <!-- Map Dimming Backdrop for Expanded Mode -->
                    <div id="mapBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden transition-opacity"></div>

                    <!-- Map Main Wrapper Card -->
                    <div id="mapWrapper" class="relative transition-all duration-300 space-y-3">
                        <!-- Top Map Action Bar (Search, GPS & Expand Button) -->
                        <div class="flex items-center gap-2">
                            <!-- Google Places Search Bar -->
                            <div class="relative flex-1">
                                <input type="text" id="mapSearchInput"
                                    placeholder="Search Taman, Street, or Landmark (e.g. Taman Maju, Merlimau)..."
                                    class="w-full text-xs rounded-xl border-slate-300 pl-8 pr-3 py-2.5 focus:ring-purple-600 focus:border-purple-600 shadow-xs">
                                <svg class="w-3.5 h-3.5 absolute left-2.5 top-3 text-slate-400 pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>

                            <!-- Search Submit Button -->
                            <button type="button" id="searchAreaBtn" onclick="manualSearchArea()"
                                class="px-4 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                                Search
                            </button>

                            <!-- GPS Auto-Detect Button -->
                            <button type="button" id="locateGpsBtn" onclick="autoDetectCurrentLocation()"
                                title="Detect Current GPS Location"
                                class="p-2.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl shadow-xs transition flex items-center justify-center cursor-pointer">
                                <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="3" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v3m0 14v3M2 12h3m14 0h3" />
                                </svg>
                            </button>

                            <!-- Expand / Fullscreen Toggle Button -->
                            <button type="button" id="expandMapBtn" onclick="toggleMapExpansion()" title="Expand or Minimize Map"
                                class="px-3 py-2.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                </svg>
                                <span id="expandBtnText">Expand</span>
                            </button>
                        </div>

                        <!-- Google Maps Canvas Container (Spacious Height) -->
                        <div id="landlordMap" class="w-full h-80 sm:h-96 rounded-2xl border border-slate-300 overflow-hidden shadow-inner relative" style="z-index: 1;"></div>

                        <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1">
                            <span id="mapInstructionText">Click or drag the red marker to pin the exact accommodation.</span>
                            <span id="gpsStatusText" class="text-purple-700 font-bold"></span>
                        </div>

                        <!-- Fullscreen Close Button (Only visible in expanded mode) -->
                        <div id="confirmMapBtnWrap" class="pt-3 hidden">
                            <button type="button" onclick="toggleMapExpansion()"
                                class="w-full py-3 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition tracking-wider uppercase">
                                Confirm Pinned Location & Return
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Coordinate Inputs for Backend Storage -->
                    <input type="hidden" name="latitude" id="inputLat" value="{{ old('latitude', '2.2280') }}">
                    <input type="hidden" name="longitude" id="inputLng" value="{{ old('longitude', '102.4480') }}">
                </div>

                <!-- Section 3: Rooms, Furnishing & Gender Preference -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">3</span>
                            <span>Specifications & Capacity</span>
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Specify room count, furnishings, and gender preferences.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Bedrooms / Rooms *</label>
                            <input type="number" name="room_count" value="{{ old('room_count', 4) }}" min="1" required
                                placeholder="e.g. 4"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Furnishing Status *</label>
                            <select name="furnishing" required
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                <option value="Fully Furnished" {{ old('furnishing') === 'Fully Furnished' ? 'selected' : '' }}>Fully Furnished</option>
                                <option value="Partially Furnished" {{ old('furnishing') === 'Partially Furnished' ? 'selected' : '' }}>Partially Furnished</option>
                                <option value="Unfurnished" {{ old('furnishing') === 'Unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Target Gender *</label>
                            <select name="gender_preference" required
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                <option value="Any / Mixed" {{ old('gender_preference') === 'Any / Mixed' ? 'selected' : '' }}>Any / Mixed</option>
                                <option value="Male Only" {{ old('gender_preference') === 'Male Only' ? 'selected' : '' }}>Male Only</option>
                                <option value="Female Only" {{ old('gender_preference') === 'Female Only' ? 'selected' : '' }}>Female Only</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Amenities Multi-Select -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">4</span>
                            <span>Amenities & House Facilities</span>
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Select facilities provided for student reference.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @php
                            $defaultAmenities = [
                                'WiFi' => '🌐 High-Speed WiFi',
                                'Air Conditioner' => '❄️ Air Conditioner',
                                'Washing Machine' => '🧺 Washing Machine',
                                'Refrigerator' => '🧊 Refrigerator',
                                'Cooking Allowed' => '🍳 Cooking Allowed',
                                'Water Heater' => '🚿 Water Heater',
                                'Parking' => '🚗 Vehicle Parking',
                                'Near Bus Stop' => '🚌 Near Bus Stop',
                                'Bed & Mattress' => '🛏️ Bed & Mattress',
                            ];
                            $oldAmenities = old('amenities', []);
                        @endphp
                        @foreach ($defaultAmenities as $aKey => $aLabel)
                            <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:bg-purple-50/50 hover:border-purple-300 cursor-pointer text-xs transition">
                                <input type="checkbox" name="amenities[]" value="{{ $aKey }}"
                                    {{ in_array($aKey, $oldAmenities) ? 'checked' : '' }}
                                    class="rounded text-purple-700 focus:ring-purple-600 w-4 h-4">
                                <span class="text-slate-800 font-semibold">{{ $aLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Section 5: Property Media (Photos & Video Tour) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">5</span>
                            <span>Property Photos & Video Tour</span>
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Upload 1 to 10 photos of the rooms, hall, and exterior (cover photo first).</p>
                    </div>

                    <!-- Photos Manager -->
                    <div x-data="photoManager()" class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-700 uppercase">
                                Property Photos (1 - 10 Images) *
                            </label>
                            <span class="text-[10px] text-purple-700 font-bold bg-purple-50 px-2.5 py-0.5 rounded-full border border-purple-200">
                                Max 10 Photos
                            </span>
                        </div>

                        <!-- Hidden Real Input for Form Submission -->
                        <input type="file" name="property_images[]" id="actualFileInput" multiple accept="image/*" class="hidden" required>

                        <!-- Action Buttons Trigger -->
                        <div class="flex items-center gap-2.5">
                            <label for="tempFileInput"
                                class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 bg-purple-50 hover:bg-purple-100 text-[#3b0764] text-xs font-bold rounded-xl border border-purple-200 transition">
                                <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Choose Property Photos...</span>
                            </label>
                            <input type="file" id="tempFileInput" multiple accept="image/*" @change="handleFileSelect($event)" class="hidden">

                            <template x-if="photos.length > 0">
                                <button type="button" @click="modalOpen = true"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                    </svg>
                                    <span>Manage / Reorder Photos (<span x-text="photos.length"></span>)</span>
                                </button>
                            </template>
                        </div>

                        <!-- Thumbnails Preview Grid -->
                        <template x-if="photos.length > 0">
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                                <div class="flex items-center justify-between text-[11px] text-slate-500">
                                    <span>Selected Photos: <strong class="text-slate-800" x-text="photos.length"></strong> / 10</span>
                                    <span class="text-purple-700 font-bold text-[10px]">Star ⭐ indicates cover photo</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                                    <template x-for="(p, idx) in photos" :key="idx">
                                        <div class="relative group rounded-xl overflow-hidden border-2 aspect-video bg-slate-200"
                                            :class="idx === 0 ? 'border-amber-400 ring-2 ring-amber-300/50' : 'border-slate-200'">
                                            <img :src="p.url" class="w-full h-full object-cover">
                                            <template x-if="idx === 0">
                                                <span class="absolute top-1 left-1 bg-amber-400 text-amber-950 font-black text-[9px] px-1.5 py-0.5 rounded shadow">
                                                    COVER
                                                </span>
                                            </template>
                                            <button type="button" @click="removePhoto(idx)"
                                                class="absolute top-1 right-1 bg-rose-600 hover:bg-rose-700 text-white w-5 h-5 rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition shadow">
                                                &times;
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Photo Reordering Modal -->
                        <div x-show="modalOpen" x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                            <div @click.away="modalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">
                                            Organize Property Photos
                                        </h3>
                                        <p class="text-[11px] text-slate-400">First image will be displayed as the main listing cover.</p>
                                    </div>
                                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                                </div>

                                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                                    <template x-for="(p, idx) in photos" :key="idx">
                                        <div class="flex items-center justify-between p-2 rounded-xl border border-slate-200 bg-slate-50 gap-2">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <img :src="p.url" class="w-12 h-10 object-cover rounded-lg border border-slate-300 flex-shrink-0">
                                                <div class="min-w-0">
                                                    <span class="text-xs font-semibold text-slate-700 truncate block" x-text="p.file.name"></span>
                                                    <span class="text-[10px] text-slate-400" x-text="(p.file.size / 1024).toFixed(0) + ' KB'"></span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1 flex-shrink-0">
                                                <button type="button" @click="setAsCover(idx)"
                                                    :class="idx === 0 ? 'bg-amber-400 text-amber-950 font-bold' : 'bg-slate-200 text-slate-600 hover:bg-slate-300'"
                                                    class="px-2 py-1 rounded-lg text-[10px] transition" title="Set as Cover Photo">
                                                    <span x-text="idx === 0 ? 'Cover Photo' : 'Make Cover'"></span>
                                                </button>
                                                <button type="button" @click="moveUp(idx)" :disabled="idx === 0"
                                                    class="p-1 text-slate-500 hover:text-purple-700 disabled:opacity-30">
                                                    ▲
                                                </button>
                                                <button type="button" @click="moveDown(idx)" :disabled="idx === photos.length - 1"
                                                    class="p-1 text-slate-500 hover:text-purple-700 disabled:opacity-30">
                                                    ▼
                                                </button>
                                                <button type="button" @click="removePhoto(idx)" class="p-1 text-rose-500 hover:text-rose-700">
                                                    &times;
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="flex justify-end pt-2 border-t border-slate-100">
                                    <button type="button" @click="modalOpen = false"
                                        class="px-5 py-2 bg-purple-900 hover:bg-purple-950 text-white text-xs font-bold rounded-xl shadow transition">
                                        Done
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Video Tour Walkthrough -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            Video Tour Walkthrough (Optional)
                        </label>
                        <input type="file" name="property_video" accept="video/mp4,video/mov,video/webm"
                            class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border border-slate-200 rounded-xl p-1">
                        <span class="text-[10px] text-slate-400 mt-1 block">MP4, MOV, or WebM format (Maximum 25MB). Students value short video tours!</span>
                    </div>
                </div>

                <!-- Section 6: Proof of Ownership (Utility Bill) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">6</span>
                            <span>Proof of Ownership Verification</span>
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Required for official UiTM Non-Resident (UPNR) verification to ensure student security.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            Utility Bill / Ownership Document *
                        </label>
                        <input type="file" name="verification_document" required accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border border-slate-200 rounded-xl p-1">
                        <span class="text-[11px] text-slate-400 mt-1.5 block">
                            Recent TNB electricity or water bill matching the registered house address.
                        </span>
                    </div>
                </div>

                <!-- Section 7: Tenancy Rules, Deposit & Receiving Bank Account -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-900 flex items-center justify-center text-xs font-black">7</span>
                                <span>House Rules, Tenancy Terms & Security Deposit</span>
                            </h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pre-set standard rules, required deposit, and bank transfer details so digital contracts auto-populate when students apply.</p>
                        </div>
                        @if ($savedBankDetails)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-full text-[10px] font-bold self-start sm:self-auto">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Reusing Details from: {{ $savedBankDetails->title }}
                            </span>
                        @endif
                    </div>

                    <div class="space-y-4 text-xs">
                        <!-- House Rules / Tenancy Clauses -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                House Rules & Tenancy Agreement Clauses (Optional)
                            </label>
                            <textarea name="house_rules" rows="5"
                                placeholder="- Quiet hours observed from 11:00 PM to 7:00 AM daily.&#10;- Strictly no smoking or vaping inside the premises.&#10;- Visitors of opposite gender strictly prohibited in bedrooms.&#10;- Maintain cleanliness of common areas (kitchen, toilet, living room).&#10;- Lock all security gates upon entering or leaving.&#10;- Premature lease termination / early move-out forfeits the security deposit."
                                class="w-full text-xs font-mono rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 leading-relaxed">{{ old('house_rules', $savedBankDetails?->house_rules ?? "- Quiet hours observed from 11:00 PM to 7:00 AM daily.\n- Strictly no smoking or vaping inside the premises.\n- Visitors of opposite gender strictly prohibited in bedrooms.\n- Maintain cleanliness of common areas (kitchen, toilet, living room).\n- Lock all security gates upon entering or leaving.\n- Premature lease termination / early move-out forfeits the security deposit.") }}</textarea>
                            <span class="text-[10px] text-slate-400 block mt-1">
                                These rules will be included in the digital tenancy agreement issued to applicant students.
                            </span>
                        </div>

                        <!-- Security Deposit -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                Default Security Deposit per Room Slot (RM) (Optional)
                            </label>
                            <input type="number" step="0.01" min="0" name="deposit_amount" value="{{ old('deposit_amount', $savedBankDetails?->deposit_amount ?? 200) }}"
                                placeholder="e.g. 200.00"
                                class="w-full sm:w-1/2 text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            <span class="text-[10px] text-slate-400 block mt-1">
                                Recommended: 1 month rental share or standard security bond (refundable at end of lease subject to terms).
                            </span>
                        </div>

                        <!-- Bank Details -->
                        <div class="p-4 bg-purple-50/50 rounded-xl border border-purple-100 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black uppercase tracking-wider text-purple-900 block">
                                    Receiving Bank Account for Deposit & Monthly Rent Transfers
                                </span>
                                @if ($savedBankDetails)
                                    <span class="text-[10px] text-purple-700 font-semibold italic">Auto-filled (You can edit if using another account)</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Bank Name</label>
                                    <input type="text" name="bank_name" value="{{ old('bank_name', $savedBankDetails?->bank_name) }}"
                                        placeholder="e.g. Maybank / CIMB / Bank Islam"
                                        class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Account Number</label>
                                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $savedBankDetails?->bank_account_number) }}"
                                        placeholder="e.g. 164012345678"
                                        class="w-full text-xs font-mono rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Account Holder Name</label>
                                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $savedBankDetails?->bank_account_holder ?? Auth::user()->name) }}"
                                        placeholder="e.g. Encik Roslan"
                                        class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                </div>
                            </div>

                            @if ($savedBankDetails?->duitnow_qr)
                                <div class="p-3 bg-white border border-purple-200 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $savedBankDetails->duitnow_qr) }}" alt="Saved QR" class="w-12 h-12 object-contain border border-purple-200 rounded-lg p-0.5 bg-white">
                                        <div>
                                            <span class="text-[10px] font-bold text-emerald-700 block">Saved DuitNow QR Available</span>
                                            <span class="text-[10px] text-slate-500">Auto-saved from: {{ $savedBankDetails->title }}</span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="existing_duitnow_qr" value="{{ $savedBankDetails->duitnow_qr }}">
                                    <span class="text-[10px] text-purple-700 font-bold bg-purple-50 px-2 py-1 rounded">Using Saved QR</span>
                                </div>
                            @endif

                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">
                                    {{ $savedBankDetails?->duitnow_qr ? 'Replace DuitNow QR (Optional)' : 'DuitNow QR Code (Optional Screenshot / Image)' }}
                                </label>
                                <input type="file" name="duitnow_qr" accept="image/*"
                                    class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-purple-100 file:text-[#3b0764] hover:file:bg-purple-200 border border-slate-200 rounded-xl p-1">
                                <span class="text-[10px] text-slate-400 block mt-1">Students can scan your DuitNow QR directly with any Malaysian banking app.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('landlord.properties') }}"
                        class="px-5 py-3 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 border border-slate-200 transition">
                        Cancel
                    </a>
                    <button type="submit" :disabled="isSubmitting"
                        class="px-8 py-3.5 bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-900 hover:from-purple-900 hover:to-indigo-800 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition cursor-pointer flex items-center gap-2">
                        <span x-show="!isSubmitting">Submit Property for Verification</span>
                        <span x-show="isSubmitting" class="flex items-center gap-2">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Uploading & Submitting Listing...
                        </span>
                    </button>
                </div>

                <!-- Fullscreen Uploading Overlay -->
                <div x-show="isSubmitting" x-cloak style="display: none;"
                    class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex flex-col items-center justify-center text-white p-4 text-center">
                    <div class="bg-white/10 p-6 rounded-3xl border border-white/20 max-w-sm w-full space-y-4 shadow-2xl">
                        <div class="w-12 h-12 rounded-full border-4 border-amber-400 border-t-transparent animate-spin mx-auto"></div>
                        <div class="space-y-1">
                            <h3 class="text-base font-black text-white">Submitting Property</h3>
                            <p class="text-xs text-purple-200 leading-relaxed">
                                Uploading photos, verification document, and saving listing. Please do not refresh.
                            </p>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <!-- Scripts for Google Maps & Photo Manager -->
    <script>
        // Photo Manager Component with Alpine.js
        function photoManager() {
            return {
                photos: [],
                modalOpen: false,
                handleFileSelect(event) {
                    const files = Array.from(event.target.files);
                    if (!files.length) return;

                    const remainingSlots = 10 - this.photos.length;
                    if (remainingSlots <= 0) {
                        alert('You can upload a maximum of 10 photos in total.');
                        return;
                    }

                    const selected = files.slice(0, remainingSlots);
                    selected.forEach(file => {
                        this.photos.push({
                            file: file,
                            url: URL.createObjectURL(file)
                        });
                    });

                    this.syncToActualInput();
                    event.target.value = '';
                },
                removePhoto(index) {
                    URL.revokeObjectURL(this.photos[index].url);
                    this.photos.splice(index, 1);
                    this.syncToActualInput();
                },
                setAsCover(index) {
                    if (index === 0) return;
                    const item = this.photos.splice(index, 1)[0];
                    this.photos.unshift(item);
                    this.syncToActualInput();
                },
                moveUp(index) {
                    if (index === 0) return;
                    const item = this.photos.splice(index, 1)[0];
                    this.photos.splice(index - 1, 0, item);
                    this.syncToActualInput();
                },
                moveDown(index) {
                    if (index === this.photos.length - 1) return;
                    const item = this.photos.splice(index, 1)[0];
                    this.photos.splice(index + 1, 0, item);
                    this.syncToActualInput();
                },
                syncToActualInput() {
                    const input = document.getElementById('actualFileInput');
                    const dt = new DataTransfer();
                    this.photos.forEach(p => dt.items.add(p.file));
                    input.files = dt.files;
                }
            };
        }

        // Google Maps Initialization & Routing
        let landlordMap, houseMarker, uitmMarker, isMapExpanded = false;
        let directionsService, directionsRenderer;
        let mapInitAttempts = 0;

        const uitmJasin = { lat: 2.2227, lng: 102.4514 };
        const initialHouseLoc = {
            lat: parseFloat(document.getElementById('inputLat')?.value || 2.2280),
            lng: parseFloat(document.getElementById('inputLng')?.value || 102.4480)
        };

        function calculateHaversineDistanceKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return (R * c * 1.15).toFixed(1);
        }

        window.handleGoogleMapsAuthFailure = function() {
            const notice = document.getElementById('gmapsWarningNotice');
            if (notice) notice.classList.remove('hidden');

            const pill = document.getElementById('mapStatusPill');
            if (pill) {
                pill.className = "text-[10px] text-amber-800 font-bold bg-amber-50 px-2.5 py-1 rounded-full border border-amber-300 flex items-center gap-1.5";
                pill.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Manual Entry Mode';
            }

            const addrInput = document.getElementById('propertyAddress');
            if (addrInput) {
                if (addrInput.value.includes('Oops!')) addrInput.value = '';
                addrInput.readOnly = false;
            }

            const distInput = document.getElementById('distanceKmInput');
            const distHint = document.getElementById('distanceManualHint');
            if (distInput) {
                distInput.readOnly = false;
                distInput.classList.remove('bg-slate-100', 'cursor-not-allowed');
                distInput.classList.add('bg-white');
                distInput.placeholder = 'e.g. 2.5 (Enter KM to UiTM Jasin)';
                if (!distInput.value) distInput.value = '2.5';
            }
            if (distHint) distHint.classList.remove('hidden');

            const mapEl = document.getElementById('landlordMap');
            if (mapEl) {
                mapEl.innerHTML = `
                    <div class="h-full w-full bg-gradient-to-br from-slate-50 to-purple-50/30 p-6 flex flex-col justify-center items-center text-center space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold shadow-xs">
                            <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Coordinates Set (Lat: 2.2280, Lng: 102.4480)</p>
                            <p class="text-[11px] text-slate-500 max-w-sm mt-0.5">Preset to UiTM Jasin vicinity. You can detect GPS or enter the address and distance manually above.</p>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <button type="button" onclick="autoDetectCurrentLocation()"
                                class="px-3.5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                                <span>Detect GPS Coordinates</span>
                            </button>
                        </div>
                    </div>
                `;
            }

            const expandBtn = document.getElementById('expandMapBtn');
            if (expandBtn) expandBtn.classList.add('hidden');
        };

        window.addEventListener('google-maps-auth-failed', () => {
            window.handleGoogleMapsAuthFailure();
        });

        function initLandlordGoogleMap() {
            if (window.googleMapsAuthFailed) {
                window.handleGoogleMapsAuthFailure();
                return;
            }

            if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                mapInitAttempts++;
                if (mapInitAttempts > 8) {
                    window.handleGoogleMapsAuthFailure();
                    return;
                }
                setTimeout(initLandlordGoogleMap, 250);
                return;
            }

            const mapEl = document.getElementById('landlordMap');
            if (!mapEl) return;

            try {
                landlordMap = new google.maps.Map(mapEl, {
                    center: uitmJasin,
                    zoom: 14.5,
                    mapTypeControl: false,
                    streetViewControl: false,
                    fullscreenControl: false,
                });

                directionsService = new google.maps.DirectionsService();
                directionsRenderer = new google.maps.DirectionsRenderer({
                    map: landlordMap,
                    suppressMarkers: true,
                    polylineOptions: { strokeColor: '#3b0764', strokeWeight: 5, strokeOpacity: 0.85 }
                });

                uitmMarker = new google.maps.Marker({
                    position: uitmJasin,
                    map: landlordMap,
                    title: 'UiTM Cawangan Melaka Kampus Jasin',
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 10,
                        fillColor: '#3b0764',
                        fillOpacity: 1,
                        strokeWeight: 2,
                        strokeColor: '#ffffff',
                    }
                });

                houseMarker = new google.maps.Marker({
                    position: initialHouseLoc,
                    map: landlordMap,
                    draggable: true,
                    title: 'Drag to Pin Your House',
                    animation: google.maps.Animation.DROP
                });

                google.maps.event.addListener(houseMarker, 'dragend', function() {
                    const pos = houseMarker.getPosition();
                    updateCoordinatesAndRoute(pos.lat(), pos.lng());
                });

                google.maps.event.addListener(landlordMap, 'click', function(event) {
                    houseMarker.setPosition(event.latLng);
                    updateCoordinatesAndRoute(event.latLng.lat(), event.latLng.lng());
                });

                initPlacesAutocomplete();
                updateCoordinatesAndRoute(initialHouseLoc.lat, initialHouseLoc.lng);
            } catch (err) {
                console.error("Map initialization failed: ", err);
                window.handleGoogleMapsAuthFailure();
            }
        }

        function initPlacesAutocomplete() {
            const input = document.getElementById('mapSearchInput');
            if (!input || typeof google === 'undefined' || !google.maps.places) return;

            const autocomplete = new google.maps.places.Autocomplete(input, {
                componentRestrictions: { country: 'my' },
                fields: ['geometry', 'name', 'formatted_address']
            });

            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                if (!place.geometry || !place.geometry.location) return;

                landlordMap.setCenter(place.geometry.location);
                landlordMap.setZoom(16);
                houseMarker.setPosition(place.geometry.location);

                const addr = document.getElementById('propertyAddress');
                if (addr && (!addr.value || addr.value.trim() === '')) {
                    addr.value = place.formatted_address || place.name || '';
                }

                updateCoordinatesAndRoute(place.geometry.location.lat(), place.geometry.location.lng());
            });
        }

        function updateCoordinatesAndRoute(lat, lng) {
            document.getElementById('inputLat').value = lat.toFixed(7);
            document.getElementById('inputLng').value = lng.toFixed(7);

            if (!directionsService) {
                const estDistance = calculateHaversineDistanceKm(lat, lng, uitmJasin.lat, uitmJasin.lng);
                document.getElementById('distanceKmInput').value = estDistance;
                return;
            }

            directionsService.route({
                origin: new google.maps.LatLng(lat, lng),
                destination: uitmJasin,
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                if (status === 'OK') {
                    directionsRenderer.setDirections(response);
                    const route = response.routes[0].legs[0];
                    const kmVal = (route.distance.value / 1000).toFixed(1);
                    document.getElementById('distanceKmInput').value = kmVal;
                } else {
                    const estDistance = calculateHaversineDistanceKm(lat, lng, uitmJasin.lat, uitmJasin.lng);
                    document.getElementById('distanceKmInput').value = estDistance;
                }
            });
        }

        function manualSearchArea() {
            const input = document.getElementById('mapSearchInput');
            if (!input || !input.value.trim()) return;
            const query = input.value.trim();

            if (typeof google !== 'undefined' && google.maps && google.maps.Geocoder) {
                const geocoder = new google.maps.Geocoder();
                geocoder.geocode({ address: query + ', Melaka, Malaysia' }, function(results, status) {
                    if (status === 'OK' && results[0]) {
                        landlordMap.setCenter(results[0].geometry.location);
                        landlordMap.setZoom(16);
                        houseMarker.setPosition(results[0].geometry.location);
                        updateCoordinatesAndRoute(results[0].geometry.location.lat(), results[0].geometry.location.lng());
                    }
                });
            }
        }

        function autoDetectCurrentLocation() {
            const gpsText = document.getElementById('gpsStatusText');
            if (gpsText) gpsText.innerText = 'Detecting GPS...';

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        if (landlordMap && houseMarker) {
                            const newPos = new google.maps.LatLng(lat, lng);
                            landlordMap.setCenter(newPos);
                            landlordMap.setZoom(16);
                            houseMarker.setPosition(newPos);
                        }
                        updateCoordinatesAndRoute(lat, lng);
                        if (gpsText) {
                            gpsText.innerText = 'GPS Located!';
                            setTimeout(() => { if (gpsText) gpsText.innerText = ''; }, 3000);
                        }
                    },
                    function(err) {
                        if (gpsText) {
                            gpsText.innerText = 'GPS unavailable';
                            setTimeout(() => { if (gpsText) gpsText.innerText = ''; }, 3000);
                        }
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            }
        }

        function toggleMapExpansion() {
            const wrapper = document.getElementById('mapWrapper');
            const backdrop = document.getElementById('mapBackdrop');
            const mapContainer = document.getElementById('landlordMap');
            const expandBtnText = document.getElementById('expandBtnText');
            const confirmBtnWrap = document.getElementById('confirmMapBtnWrap');

            isMapExpanded = !isMapExpanded;

            if (isMapExpanded) {
                wrapper.classList.remove('relative');
                wrapper.classList.add('fixed', 'inset-4', 'sm:inset-10', 'z-50', 'bg-white', 'p-5', 'rounded-2xl',
                    'shadow-2xl', 'flex', 'flex-col', 'border', 'border-slate-300');
                backdrop.classList.remove('hidden');
                mapContainer.classList.remove('h-80', 'sm:h-96');
                mapContainer.classList.add('flex-1', 'min-h-[400px]');
                expandBtnText.innerText = 'Minimize';
                confirmBtnWrap.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            } else {
                wrapper.classList.add('relative');
                wrapper.classList.remove('fixed', 'inset-4', 'sm:inset-10', 'z-50', 'bg-white', 'p-5', 'rounded-2xl',
                    'shadow-2xl', 'flex', 'flex-col', 'border', 'border-slate-300');
                backdrop.classList.add('hidden');
                mapContainer.classList.add('h-80', 'sm:h-96');
                mapContainer.classList.remove('flex-1', 'min-h-[400px]');
                expandBtnText.innerText = 'Expand';
                confirmBtnWrap.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            setTimeout(() => {
                if (landlordMap) {
                    google.maps.event.trigger(landlordMap, 'resize');
                    if (houseMarker) {
                        landlordMap.setCenter(houseMarker.getPosition());
                    }
                }
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', initLandlordGoogleMap);
    </script>
</x-app-layout>
