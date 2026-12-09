<x-app-layout>
    <style>
        .no-spinner::-webkit-outer-spin-button,
        .no-spinner::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .no-spinner {
            -moz-appearance: textfield;
        }
    </style>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Back to Listings Navigation Link -->
            <div>
                <a href="{{ route('landlord.properties') }}"
                    class="btn-clay-soft inline-flex items-center gap-2 text-xs font-bold px-3.5 py-2 rounded-xl">
                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to My Listed Properties</span>
                </a>
            </div>

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Register New Rental House
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Submit your property details, room layout, photos, and ownership documents for URHP verification.
                    </p>
                </div>
            </section>

            <!-- Flash Error Message -->
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 border-l-4 border-l-rose-600 p-4 rounded-2xl shadow-xs">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-xs font-bold text-rose-900">Please review and correct the errors below:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-800 space-y-0.5 ml-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Registration Form -->
            <form id="propertyCreateForm" x-data="{ isSubmitting: false }" data-no-loader novalidate action="{{ route('landlord.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section 1: Basic Information -->
                <section class="card-clay animate-enter animate-enter-delay-1 p-6 space-y-4">
                    <div class="border-b border-[var(--to-border)] pb-3">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">1</span>
                            <span>Property Details &amp; Pricing</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Specify basic title, full address, and monthly rent.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Property Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            maxlength="255"
                            placeholder="e.g. Taman Maju Rental House, Jasin"
                            class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Monthly Rent (RM) *</label>
                            <input type="number" step="0.01" min="1" name="monthly_rent" value="{{ old('monthly_rent') }}" required
                                placeholder="e.g. 1200"
                                class="no-spinner skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-bold text-[var(--to-ink)]">Distance to UiTM Jasin (KM) *</label>
                                <span id="distanceManualHint" class="text-[11px] text-[var(--to-deep)] font-bold hidden">Manual Entry Mode</span>
                            </div>
                            <input type="number" step="0.1" min="0" name="distance_km" id="distanceKmInput"
                                value="{{ old('distance_km') }}" required readonly placeholder="Auto-calculated from Map Pin"
                                class="no-spinner w-full text-xs sm:text-sm rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-ink-muted)] font-bold focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] cursor-not-allowed tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Full Physical House Address *</label>
                        <textarea name="address" id="propertyAddress" rows="2" required
                            placeholder="Enter full house address matching your utility bill (e.g. No. 12, Jalan Jasin Permai 3, 77000 Jasin, Melaka)..."
                            class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">{{ old('address') }}</textarea>
                    </div>
                </section>

                <!-- Section 2: Interactive Google Maps Location Picker -->
                <section class="card-clay p-6 space-y-4">
                    <div class="border-b border-[var(--to-border)] pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">2</span>
                                <span>Pin Property Location</span>
                            </h2>
                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Drag the red marker to your house location for driving distance routing.</p>
                        </div>
                    </div>

                    <!-- API Key Fallback Notice -->
                    <div id="gmapsWarningNotice" class="hidden p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-1 text-xs">
                        <div class="flex items-center gap-1.5 font-bold text-amber-900">
                            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>Google Maps API Inactive / Unrestricted Key Required</span>
                        </div>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            Interactive Google routing paused. Distance (KM) &amp; physical address inputs are <strong>unlocked for manual entry</strong> so you can still publish your property.
                        </p>
                    </div>

                    <!-- Map Dimming Backdrop for Expanded Mode -->
                    <div id="mapBackdrop" style="margin-top: 0; z-index: 60;" class="fixed inset-0 bg-[#062C30]/65 backdrop-blur-sm hidden transition-opacity"></div>

                    <!-- Map Main Wrapper Card -->
                    <div id="mapWrapper" class="relative space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <input type="text" id="mapSearchInput"
                                    placeholder="Search Taman, Street, or Landmark (e.g. Taman Maju, Merlimau)..."
                                    class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl pl-9 pr-3 py-2.5 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[var(--to-ink-muted)] pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>

                            <button type="button" id="searchAreaBtn" onclick="manualSearchArea()"
                                class="btn-clay-primary px-4 py-2.5 text-xs font-bold rounded-xl cursor-pointer">
                                Search
                            </button>

                            <button type="button" id="locateGpsBtn" onclick="autoDetectCurrentLocation()"
                                title="Detect Current GPS Location" aria-label="Detect Current GPS Location"
                                class="btn-clay-soft p-2.5 rounded-xl flex items-center justify-center cursor-pointer">
                                <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="3" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v3m0 14v3M2 12h3m14 0h3" />
                                </svg>
                            </button>

                            <button type="button" id="expandMapBtn" onclick="toggleMapExpansion()" title="Expand or Minimize Map"
                                class="btn-clay-soft px-3 py-2.5 text-xs font-bold rounded-xl flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                </svg>
                                <span id="expandBtnText">Expand</span>
                            </button>
                        </div>

                        <div id="landlordMap" class="w-full h-80 sm:h-96 rounded-2xl border border-[var(--to-border)] overflow-hidden shadow-inner relative" style="z-index: 1;"></div>

                        <div class="flex items-center justify-between text-xs text-[var(--to-ink-muted)] pt-1">
                            <span id="mapInstructionText">Click or drag the red marker to pin the exact accommodation.</span>
                            <span id="gpsStatusText" class="text-[var(--to-deep)] font-bold"></span>
                        </div>

                        <div id="confirmMapBtnWrap" class="pt-3 hidden">
                            <button type="button" onclick="toggleMapExpansion()"
                                class="btn-clay-primary w-full py-3 text-xs font-bold rounded-xl cursor-pointer">
                                Confirm Pinned Location &amp; Return
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="latitude" id="inputLat" value="{{ old('latitude', '2.2280') }}">
                    <input type="hidden" name="longitude" id="inputLng" value="{{ old('longitude', '102.4480') }}">
                </section>

                <!-- Section 3: Rooms, Furnishing & Gender Preference -->
                <section class="card-clay p-6 space-y-4">
                    <div class="border-b border-[var(--to-border)] pb-3">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">3</span>
                            <span>Specifications &amp; Capacity</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Specify room count, furnishings, and gender preferences.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Bedrooms / Rooms *</label>
                            <input type="number" name="room_count" value="{{ old('room_count', 4) }}" min="1" required
                                placeholder="e.g. 4"
                                class="no-spinner skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Furnishing Status *</label>
                            <select name="furnishing" required
                                class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <option value="Fully Furnished" {{ old('furnishing') === 'Fully Furnished' ? 'selected' : '' }}>Fully Furnished</option>
                                <option value="Partially Furnished" {{ old('furnishing') === 'Partially Furnished' ? 'selected' : '' }}>Partially Furnished</option>
                                <option value="Unfurnished" {{ old('furnishing') === 'Unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Target Gender *</label>
                            <select name="gender_preference" required
                                class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <option value="Any / Mixed" {{ old('gender_preference') === 'Any / Mixed' ? 'selected' : '' }}>Any / Mixed</option>
                                <option value="Male Only" {{ old('gender_preference') === 'Male Only' ? 'selected' : '' }}>Male Only</option>
                                <option value="Female Only" {{ old('gender_preference') === 'Female Only' ? 'selected' : '' }}>Female Only</option>
                            </select>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Amenities Multi-Select -->
                @php
                    $defaultAmenities = [
                        'WiFi' => 'WiFi',
                        'Air Conditioner' => 'Air Conditioner',
                        'Washing Machine' => 'Washing Machine',
                        'Refrigerator' => 'Refrigerator',
                        'Cooking Allowed' => 'Cooking Allowed',
                        'Water Heater' => 'Water Heater',
                        'Parking' => 'Vehicle Parking',
                        'Near Bus Stop' => 'Near Bus Stop',
                        'Bed & Mattress' => 'Bed & Mattress',
                    ];
                    $oldAmenities = (array) old('amenities', []);
                    $initialCustomAmenities = array_values(array_diff($oldAmenities, array_keys($defaultAmenities)));
                @endphp
                <section class="card-clay p-6 space-y-4"
                    x-data='{
                        customItems: @json($initialCustomAmenities),
                        showAddInput: false,
                        newFacility: "",
                        addFacility() {
                            const val = this.newFacility.trim();
                            if (!val) return;
                            const exists = this.customItems.some(i => i.toLowerCase() === val.toLowerCase());
                            if (!exists) {
                                this.customItems.push(val);
                            }
                            this.newFacility = "";
                            this.showAddInput = false;
                        },
                        removeFacility(idx) {
                            this.customItems.splice(idx, 1);
                        }
                    }'>
                    <div class="border-b border-[var(--to-border)] pb-3">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">4</span>
                            <span>Amenities &amp; House Facilities</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Select facilities provided for student reference.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach ($defaultAmenities as $aKey => $aLabel)
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] cursor-pointer text-xs transition-colors">
                                <input type="checkbox" name="amenities[]" value="{{ $aKey }}"
                                    {{ in_array($aKey, $oldAmenities) ? 'checked' : '' }}
                                    class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)] w-4 h-4">
                                <span class="text-[var(--to-ink)] font-semibold">{{ $aLabel }}</span>
                            </label>
                        @endforeach

                        <template x-for="(item, idx) in customItems" :key="item">
                            <div class="flex items-center justify-between gap-2 p-3 rounded-xl border border-[var(--to-primary)]/40 bg-[var(--to-ice)]/45 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer flex-1 min-w-0">
                                    <input type="checkbox" name="amenities[]" :value="item" checked
                                        class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)] w-4 h-4 shrink-0">
                                    <span class="text-[var(--to-ink)] font-semibold truncate" x-text="item"></span>
                                </label>
                                <button type="button" @click="removeFacility(idx)" title="Remove facility"
                                    class="text-[var(--to-ink-muted)] hover:text-rose-600 font-bold text-sm leading-none px-1 cursor-pointer shrink-0">&times;</button>
                            </div>
                        </template>
                    </div>

                    <div class="pt-1">
                        <template x-if="!showAddInput">
                            <button type="button" @click="showAddInput = true; $nextTick(() => $refs.facilityInput?.focus())"
                                class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Add Other Facility</span>
                            </button>
                        </template>

                        <template x-if="showAddInput">
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text" x-ref="facilityInput" x-model="newFacility"
                                    @keydown.enter.prevent="addFacility()"
                                    @keydown.escape="showAddInput = false; newFacility = ''"
                                    maxlength="60"
                                    placeholder="e.g. Study Table, CCTV, Water Filter, Wardrobe"
                                    class="skeuo-well flex-1 min-w-[200px] text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                <button type="button" @click="addFacility()"
                                    class="btn-clay-primary px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                    Add
                                </button>
                                <button type="button" @click="showAddInput = false; newFacility = ''"
                                    class="btn-clay-soft px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                    Cancel
                                </button>
                            </div>
                        </template>
                    </div>
                </section>

                <!-- Section 5: Property Media (Photos & Video Tour) -->
                <section class="card-clay p-6 space-y-4">
                    <div class="border-b border-[var(--to-border)] pb-3">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">5</span>
                            <span>Property Photos &amp; Video Tour</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Upload 1 to 10 photos of the rooms, hall, and exterior (cover photo first).</p>
                    </div>

                    <!-- Photos Manager -->
                    <div x-data="photoManager()" class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-[var(--to-ink)]">
                                Property Photos (1 - 10 Images) *
                            </label>
                            <span class="text-[11px] text-[var(--to-deepest)] font-bold bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                Max 10 Photos
                            </span>
                        </div>

                        <input type="file" name="property_images[]" id="actualFileInput" multiple accept="image/*" class="hidden">
                        <p id="property-images-client-error" class="hidden text-xs font-bold text-rose-600 mt-1">
                            Please upload at least 1 property photo.
                        </p>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <label for="tempFileInput"
                                class="btn-clay-soft cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl">
                                <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Choose Property Photos...</span>
                            </label>
                            <input type="file" id="tempFileInput" multiple accept="image/*" @change="handleFileSelect($event)" class="hidden">
                        </div>

                        <!-- Thumbnails Preview Grid (Direct Drag & Drop Reorder) -->
                        <template x-if="photos.length > 0">
                            <div class="skeuo-well p-3.5 rounded-2xl space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[var(--to-ink-muted)]">
                                    <span>Selected Photos: <strong class="text-[var(--to-ink)] tabular-nums" x-text="photos.length"></strong> / 10</span>
                                    <span class="text-[var(--to-deep)] font-bold text-[11px]">Drag photos to reorder &bull; First photo is used as the cover</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                                    <template x-for="(p, idx) in photos" :key="p.url">
                                        <div draggable="true"
                                            @dragstart="dragStart(idx)"
                                            @dragover.prevent="dragOver(idx)"
                                            @dragleave="dragLeave()"
                                            @drop.prevent="dropPhoto(idx)"
                                            @dragend="dragEnd()"
                                            class="relative group rounded-xl overflow-hidden border-2 aspect-video bg-white cursor-grab active:cursor-grabbing transition-all select-none"
                                            :class="[
                                                idx === 0 ? 'border-[var(--to-primary)] ring-2 ring-[var(--to-bright)]/40' : 'border-[var(--to-border)]',
                                                draggedIdx === idx ? 'opacity-40 scale-95' : '',
                                                dragOverIdx === idx && draggedIdx !== idx ? 'ring-2 ring-[var(--to-deep)] scale-[1.03]' : ''
                                            ]">
                                            <img :src="p.url" class="w-full h-full object-cover pointer-events-none" alt="Selected property preview">
                                            <template x-if="idx === 0">
                                                <span class="absolute top-1 left-1 bg-[var(--to-deepest)] text-[var(--to-bright)] font-bold text-[10px] px-1.5 py-0.5 rounded shadow">
                                                    Cover
                                                </span>
                                            </template>
                                            <button type="button" @click.stop="removePhoto(idx)" aria-label="Remove photo"
                                                class="absolute top-1 right-1 bg-rose-600 hover:bg-rose-700 text-white w-5 h-5 rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow cursor-pointer">
                                                &times;
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Video Tour Walkthrough -->
                    <div class="pt-4 border-t border-[var(--to-border)]">
                        <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                            Video Tour Walkthrough (Optional)
                        </label>
                        <input type="file" name="property_video" accept="video/mp4,video/mov,video/webm"
                            class="skeuo-well w-full text-xs text-[var(--to-ink-secondary)] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] rounded-xl p-1 cursor-pointer">
                        <span class="text-[11px] text-[var(--to-ink-muted)] mt-1.5 block">MP4, MOV, or WebM format (Maximum 25MB). Students value short video tours.</span>
                    </div>
                </section>

                <!-- Section 6: Proof of Ownership (Utility Bill) -->
                <section class="card-clay p-6 space-y-4">
                    <div class="border-b border-[var(--to-border)] pb-3">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">6</span>
                            <span>Proof of Ownership Verification</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Required for official UiTM Unit Residensi &amp; Hospitaliti Pelajar (URHP) verification to ensure student security.</p>
                    </div>

                    <div x-data="{
                            fileName: '',
                            fileSize: '',
                            previewUrl: '',
                            isImage: false,
                            onFileChange(e) {
                                const file = e.target.files?.[0];
                                if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                                if (!file) {
                                    this.fileName = '';
                                    this.fileSize = '';
                                    this.previewUrl = '';
                                    this.isImage = false;
                                    return;
                                }
                                this.fileName = file.name;
                                this.fileSize = file.size >= 1048576
                                    ? (file.size / 1048576).toFixed(2) + ' MB'
                                    : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                                this.isImage = file.type.startsWith('image/');
                                this.previewUrl = URL.createObjectURL(file);
                            },
                            clearFile() {
                                if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                                this.fileName = '';
                                this.fileSize = '';
                                this.previewUrl = '';
                                this.isImage = false;
                                if (this.$refs.billInput) this.$refs.billInput.value = '';
                            }
                        }" class="space-y-3">
                        <label class="block text-xs font-bold text-[var(--to-ink)]">
                            Utility Bill / Ownership Document *
                        </label>
                        <input type="file" x-ref="billInput" name="verification_document" required accept=".pdf,.jpg,.jpeg,.png"
                            @change="onFileChange($event)"
                            class="skeuo-well w-full text-xs text-[var(--to-ink-secondary)] file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] rounded-xl p-1 cursor-pointer">
                        <span class="text-[11px] text-[var(--to-ink-muted)] block">
                            Recent TNB electricity bill, SAMB (Syarikat Air Melaka Berhad) water bill, or property ownership document matching the house address.
                        </span>

                        <template x-if="previewUrl">
                            <div class="skeuo-well p-3 rounded-xl flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <template x-if="isImage">
                                        <a :href="previewUrl" target="_blank" data-no-loader class="shrink-0">
                                            <img :src="previewUrl" alt="Selected bill preview"
                                                class="w-16 h-16 object-cover rounded-lg border border-[var(--to-border-strong)] bg-white">
                                        </a>
                                    </template>
                                    <template x-if="!isImage">
                                        <div class="w-12 h-12 rounded-lg bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deepest)] shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    </template>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[var(--to-ink)] truncate" x-text="fileName"></p>
                                        <p class="text-[11px] text-[var(--to-ink-muted)]" x-text="fileSize"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a :href="previewUrl" target="_blank" data-no-loader
                                        class="btn-clay-soft px-3 py-1.5 rounded-lg text-[11px] font-bold">
                                        Preview
                                    </a>
                                    <button type="button" @click="clearFile()"
                                        class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>

                <!-- Section 7: Tenancy Rules, Deposit & Receiving Bank Account -->
                <section class="card-clay p-6 space-y-4">
                    <div class="border-b border-[var(--to-border)] pb-3">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">7</span>
                            <span>House Rules, Tenancy Terms &amp; Security Deposit</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Pre-set standard rules, required deposit, and bank transfer details so digital contracts auto-populate when students apply.</p>
                    </div>

                    <div class="space-y-4 text-xs">
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                                House Rules &amp; Tenancy Agreement Clauses (Optional)
                            </label>
                            <textarea name="house_rules" rows="5"
                                placeholder="- Quiet hours observed from 11:00 PM to 7:00 AM daily.&#10;- Strictly no smoking or vaping inside the premises.&#10;- Visitors of opposite gender strictly prohibited in bedrooms.&#10;- Maintain cleanliness of common areas (kitchen, toilet, living room).&#10;- Lock all security gates upon entering or leaving.&#10;- Premature lease termination / early move-out forfeits the security deposit."
                                class="skeuo-well w-full text-xs font-mono text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] leading-relaxed">{{ old('house_rules', $savedBankDetails?->house_rules ?? "- Quiet hours observed from 11:00 PM to 7:00 AM daily.\n- Strictly no smoking or vaping inside the premises.\n- Visitors of opposite gender strictly prohibited in bedrooms.\n- Maintain cleanliness of common areas (kitchen, toilet, living room).\n- Lock all security gates upon entering or leaving.\n- Premature lease termination / early move-out forfeits the security deposit.") }}</textarea>
                            <span class="text-[11px] text-[var(--to-ink-muted)] block mt-1.5">
                                These rules will be included in the digital tenancy agreement issued to applicant students.
                            </span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                                Security Deposit per Room Slot (RM) (Optional)
                            </label>
                            <input type="number" step="0.01" min="0" name="deposit_amount" value="{{ old('deposit_amount', $savedBankDetails?->deposit_amount ?? 200) }}"
                                placeholder="e.g. 200.00"
                                class="no-spinner skeuo-well w-full sm:w-1/2 text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block mt-1.5">
                                Recommended: 1 month rental share or standard security bond (refundable at end of lease subject to terms).
                            </span>
                        </div>

                        <!-- Allowed Tenancy Durations -->
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                                Allowed Tenancy Durations *
                            </label>
                            @php
                                $durationOptions = [
                                    3 => '3 Months (Short / Mid-Sem)',
                                    4 => '4 Months (1 Short Sem)',
                                    6 => '6 Months (1 Semester)',
                                    12 => '12 Months (1 Academic Year)',
                                ];
                                $selectedDurations = array_map('intval', (array) old('allowed_tenancy_durations', [6, 12]));
                            @endphp
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($durationOptions as $months => $label)
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] cursor-pointer text-xs transition-colors">
                                        <input type="checkbox" name="allowed_tenancy_durations[]" value="{{ $months }}"
                                            {{ in_array($months, $selectedDurations, true) ? 'checked' : '' }}
                                            class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)] w-4 h-4">
                                        <span class="text-[var(--to-ink)] font-semibold">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <span class="text-[11px] text-[var(--to-ink-muted)] block mt-1.5">
                                Choose which tenancy durations students can apply for (at least one). Enable 3 or 4 months if you accept late-entry or short-semester students.
                            </span>
                        </div>

                        <!-- Bank Details -->
                        <div class="skeuo-well p-4 rounded-2xl space-y-3">
                            <div>
                                <span class="text-xs font-extrabold text-[var(--to-deepest)] block">
                                    Receiving Bank Account for Deposit &amp; Monthly Rent Transfers
                                </span>
                            </div>

                            @php
                                $malaysianBanks = [
                                    'Maybank / Maybank Islamic',
                                    'CIMB Bank / CIMB Islamic',
                                    'Public Bank / Public Islamic Bank',
                                    'RHB Bank / RHB Islamic Bank',
                                    'Hong Leong Bank / Hong Leong Islamic Bank',
                                    'AmBank / AmBank Islamic',
                                    'Bank Islam Malaysia',
                                    'Bank Rakyat',
                                    'Bank Simpanan Nasional (BSN)',
                                    'Affin Bank / Affin Islamic Bank',
                                    'Alliance Bank / Alliance Islamic Bank',
                                    'Bank Muamalat Malaysia',
                                    'Agrobank',
                                    'MBSB Bank',
                                    'UOB Malaysia',
                                    'OCBC Bank Malaysia',
                                    'HSBC Bank Malaysia',
                                    'Standard Chartered Malaysia',
                                    'GXBank',
                                    'AEON Bank',
                                    'Boost Bank',
                                    "Touch 'n Go eWallet",
                                ];
                                $selectedBank = old('bank_name');
                            @endphp

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Bank / eWallet Name <span class="text-rose-500">*</span></label>
                                    <select name="bank_name" required
                                        class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                        <option value="">Select Bank / eWallet...</option>
                                        @foreach ($malaysianBanks as $bankOption)
                                            <option value="{{ $bankOption }}" {{ $selectedBank === $bankOption ? 'selected' : '' }}>
                                                {{ $bankOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Account Number <span class="text-rose-500">*</span></label>
                                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" required
                                        inputmode="numeric"
                                        maxlength="30"
                                        pattern="[0-9\-\s]{6,30}"
                                        title="Bank account number may only contain digits, spaces, or hyphens."
                                        oninput="this.value = this.value.replace(/[^0-9\-\s]/g, '')"
                                        placeholder="e.g. 164012345678"
                                        class="w-full text-xs font-mono text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Account Holder Name <span class="text-rose-500">*</span></label>
                                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', strtoupper(Auth::user()->name)) }}" required
                                        maxlength="150"
                                        pattern="[A-Za-z\s@'.\-\/]{2,150}"
                                        title="Account holder name may only contain letters and standard name characters."
                                        oninput="this.value = this.value.replace(/[^A-Za-z\s@'.\-\/]/g, '')"
                                        placeholder="e.g. ENCIK ROSLAN"
                                        class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                </div>
                            </div>

                            @if ($savedBankDetails?->duitnow_qr)
                                <div class="p-3 bg-white border border-[var(--to-border-strong)] rounded-xl flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ media_url($savedBankDetails->duitnow_qr) }}" alt="Saved QR" class="w-12 h-12 object-contain border border-[var(--to-border)] rounded-lg p-0.5 bg-white">
                                        <div>
                                            <span class="text-xs font-bold text-emerald-800 block">Saved DuitNow QR Available</span>
                                            <span class="text-[11px] text-[var(--to-ink-muted)]">Auto-saved from: {{ $savedBankDetails->title }}</span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="existing_duitnow_qr" value="{{ $savedBankDetails->duitnow_qr }}">
                                    <span class="text-[11px] text-[var(--to-deepest)] font-bold bg-[var(--to-ice)] px-2.5 py-1 rounded-lg">Using Saved QR</span>
                                </div>
                            @endif

                            <div>
                                <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">
                                    {{ $savedBankDetails?->duitnow_qr ? 'Replace DuitNow QR (Optional)' : 'DuitNow QR Code (Optional Screenshot / Image)' }}
                                </label>
                                <input type="file" name="duitnow_qr" accept="image/*"
                                    class="w-full text-xs text-[var(--to-ink-secondary)] file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] bg-white border border-[var(--to-border)] rounded-xl p-1 cursor-pointer">
                                <span class="text-[11px] text-[var(--to-ink-muted)] block mt-1">Students can scan your DuitNow QR directly with any Malaysian banking app.</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Visibility of System Status: Upload & Submission Progress Banner -->
                <div x-show="isSubmitting" x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="card-clay p-4 border-[var(--to-primary)]/40 bg-[var(--to-ice)]/50 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl bg-[var(--to-primary)]/15 text-[var(--to-deep)] flex items-center justify-center shrink-0">
                                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-extrabold text-[var(--to-deepest)]">Uploading Photos &amp; Ownership Documents...</p>
                                <p class="text-[11px] text-[var(--to-ink-muted)]">Sending your listing to URHP Verification Queue. Please keep this tab open.</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold text-[var(--to-deep)] shrink-0">Processing</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-white/80 overflow-hidden border border-[var(--to-border)]">
                        <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-[var(--to-deep)] via-[var(--to-primary)] to-[var(--to-aqua)] animate-pulse"></div>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('landlord.properties') }}"
                        class="btn-clay-soft px-5 py-3 rounded-xl text-xs font-bold">
                        Cancel
                    </a>
                    <button type="submit" :disabled="isSubmitting"
                        class="btn-clay-primary px-8 py-3.5 font-bold text-xs rounded-xl cursor-pointer flex items-center gap-2">
                        <span x-show="!isSubmitting">Submit Property for Verification</span>
                        <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                            <svg class="animate-spin -ml-1 mr-1 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Uploading &amp; Submitting Listing...
                        </span>
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- Scripts for Google Maps & Photo Manager -->
    <script>
        function photoManager() {
            return {
                photos: [],
                draggedIdx: null,
                dragOverIdx: null,
                handleFileSelect(event) {
                    const files = Array.from(event.target.files);
                    if (!files.length) return;

                    const remainingSlots = 10 - this.photos.length;
                    if (remainingSlots <= 0) {
                        window.showToast('You can upload a maximum of 10 photos in total.', 'warning');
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
                dragStart(index) {
                    this.draggedIdx = index;
                },
                dragOver(index) {
                    this.dragOverIdx = index;
                },
                dragLeave() {
                    this.dragOverIdx = null;
                },
                dropPhoto(targetIndex) {
                    if (this.draggedIdx === null || this.draggedIdx === targetIndex) {
                        this.dragEnd();
                        return;
                    }
                    const moved = this.photos.splice(this.draggedIdx, 1)[0];
                    this.photos.splice(targetIndex, 0, moved);
                    this.syncToActualInput();
                    this.dragEnd();
                },
                dragEnd() {
                    this.draggedIdx = null;
                    this.dragOverIdx = null;
                },
                syncToActualInput() {
                    const input = document.getElementById('actualFileInput');
                    const dt = new DataTransfer();
                    this.photos.forEach(p => dt.items.add(p.file));
                    input.files = dt.files;
                }
            };
        }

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

            const addrInput = document.getElementById('propertyAddress');
            if (addrInput) {
                if (addrInput.value.includes('Oops!')) addrInput.value = '';
                addrInput.readOnly = false;
            }

            const distInput = document.getElementById('distanceKmInput');
            const distHint = document.getElementById('distanceManualHint');
            if (distInput) {
                distInput.readOnly = false;
                distInput.classList.remove('cursor-not-allowed', 'text-[var(--to-ink-muted)]');
                distInput.classList.add('skeuo-well', 'text-[var(--to-ink)]');
                distInput.placeholder = 'e.g. 2.5 (Enter KM to UiTM Jasin)';
                if (!distInput.value) distInput.value = '2.5';
            }
            if (distHint) distHint.classList.remove('hidden');

            const mapEl = document.getElementById('landlordMap');
            if (mapEl) {
                mapEl.innerHTML = `
                    <div class="h-full w-full bg-[#EEF8F7] p-6 flex flex-col justify-center items-center text-center space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-[#D9FAF6] text-[#0B6B6E] border border-[#C5E4E0] flex items-center justify-center font-bold shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-[#062C30]">Coordinates Set (Lat: 2.2280, Lng: 102.4480)</p>
                            <p class="text-xs text-[#4C7175] max-w-sm mt-0.5">Preset to UiTM Jasin vicinity. You can detect GPS or enter the address and distance manually above.</p>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <button type="button" onclick="autoDetectCurrentLocation()"
                                class="btn-clay-primary px-3.5 py-2 text-xs font-bold rounded-xl flex items-center gap-1.5 cursor-pointer">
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
                    polylineOptions: { strokeColor: '#0B6B6E', strokeWeight: 5, strokeOpacity: 0.9 }
                });

                uitmMarker = new google.maps.Marker({
                    position: uitmJasin,
                    map: landlordMap,
                    title: 'UiTM Melaka Jasin Campus',
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 10,
                        fillColor: '#0B6B6E',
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

            if (!directionsService || sessionStorage.getItem('uitm_directions_denied') === '1') {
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
                    if (status === 'REQUEST_DENIED') {
                        sessionStorage.setItem('uitm_directions_denied', '1');
                    }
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
                wrapper.classList.add('fixed', 'inset-4', 'sm:inset-6', 'bg-white', 'p-5', 'rounded-3xl',
                    'shadow-2xl', 'flex', 'flex-col', 'overflow-hidden', 'border', 'border-[var(--to-border)]');
                wrapper.style.marginTop = '0';
                wrapper.style.zIndex = '70';
                backdrop.classList.remove('hidden');
                mapContainer.classList.remove('h-80', 'sm:h-96');
                mapContainer.classList.add('flex-1', 'min-h-0');
                expandBtnText.innerText = 'Minimize';
                confirmBtnWrap.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            } else {
                wrapper.classList.add('relative');
                wrapper.classList.remove('fixed', 'inset-4', 'sm:inset-6', 'bg-white', 'p-5', 'rounded-3xl',
                    'shadow-2xl', 'flex', 'flex-col', 'overflow-hidden', 'border', 'border-[var(--to-border)]');
                wrapper.style.marginTop = '';
                wrapper.style.zIndex = '';
                backdrop.classList.add('hidden');
                mapContainer.classList.add('h-80', 'sm:h-96');
                mapContainer.classList.remove('flex-1', 'min-h-0');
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

        document.addEventListener('DOMContentLoaded', () => {
            initLandlordGoogleMap();

            const actualInput = document.getElementById('actualFileInput');
            const tempInput = document.getElementById('tempFileInput');
            const photoError = document.getElementById('property-images-client-error');
            const form = document.getElementById('propertyCreateForm');
            const errorClasses = ['!border-rose-500', 'ring-2', 'ring-rose-500/20'];

            const clearFieldError = (el) => {
                el.classList.remove(...errorClasses);
                const msg = el.parentElement?.querySelector('.js-field-error') || el.closest('div')?.querySelector('.js-field-error');
                if (msg) msg.remove();
            };

            const setFieldError = (el, message) => {
                el.classList.add(...errorClasses);
                const container = el.parentElement || el.closest('div');
                if (!container) return;
                let msg = container.querySelector('.js-field-error');
                if (!msg) {
                    msg = document.createElement('p');
                    msg.className = 'js-field-error text-[11px] font-bold text-rose-600 mt-1';
                    container.appendChild(msg);
                }
                msg.textContent = message;
            };

            form?.querySelectorAll('input, select, textarea').forEach((el) => {
                el.addEventListener('input', () => clearFieldError(el));
                el.addEventListener('change', () => clearFieldError(el));
            });

            document.getElementById('landlordMap')?.addEventListener('click', () => {
                const mapEl = document.getElementById('landlordMap');
                mapEl?.classList.remove('ring-2', 'ring-rose-500');
                mapEl?.parentElement?.querySelector('.js-field-error')?.remove();
            });

            tempInput?.addEventListener('change', () => {
                if (actualInput && actualInput.files.length > 0 && photoError) {
                    photoError.classList.add('hidden');
                }
            });

            form?.addEventListener('submit', (e) => {
                let firstInvalid = null;

                // Clear previous error states
                form.querySelectorAll('.js-field-error').forEach((el) => el.remove());
                form.querySelectorAll('input, select, textarea').forEach((el) => el.classList.remove(...errorClasses));
                if (photoError) photoError.classList.add('hidden');

                // Validate all required inputs/selects/textareas (including readonly distance_km)
                form.querySelectorAll('[required]').forEach((el) => {
                    if (el.type === 'file') {
                        if (!el.files || el.files.length === 0) {
                            setFieldError(el, 'Please upload the required document.');
                            if (!firstInvalid) firstInvalid = el;
                        }
                        return;
                    }

                    const val = (el.value || '').trim();
                    if (!val) {
                        if (el.id === 'distanceKmInput' && el.hasAttribute('readonly')) {
                            const mapEl = document.getElementById('landlordMap');
                            const mapTarget = mapEl?.parentElement || el.parentElement;
                            if (mapEl) mapEl.classList.add('ring-2', 'ring-rose-500');
                            if (mapTarget) {
                                let msg = mapTarget.querySelector('.js-field-error');
                                if (!msg) {
                                    msg = document.createElement('p');
                                    msg.className = 'js-field-error text-[11px] font-bold text-rose-600 mt-1.5';
                                    mapTarget.appendChild(msg);
                                }
                                msg.textContent = 'Please click on the map to pin your house location so the distance is calculated automatically.';
                                if (!firstInvalid) firstInvalid = mapEl || msg;
                            }
                            return;
                        }

                        const msg = el.tagName === 'SELECT' ? 'Please select an option.' : 'Please fill in this field.';
                        setFieldError(el, msg);
                        if (!firstInvalid) firstInvalid = el;
                        return;
                    }

                    if (!el.checkValidity()) {
                        setFieldError(el, el.title || el.validationMessage || 'Please enter a valid value.');
                        if (!firstInvalid) firstInvalid = el;
                    }
                });

                // Validate at least 1 property photo
                if (actualInput && (!actualInput.files || actualInput.files.length === 0)) {
                    if (photoError) {
                        photoError.classList.remove('hidden');
                        if (!firstInvalid) firstInvalid = photoError;
                    }
                }

                // Validate at least 1 tenancy duration checkbox
                const durationBoxes = form.querySelectorAll('input[name="allowed_tenancy_durations[]"]');
                if (durationBoxes.length > 0 && !Array.from(durationBoxes).some((cb) => cb.checked)) {
                    const durationWrap = durationBoxes[0].closest('.grid')?.parentElement;
                    if (durationWrap) {
                        let msg = durationWrap.querySelector('.js-field-error');
                        if (!msg) {
                            msg = document.createElement('p');
                            msg.className = 'js-field-error text-[11px] font-bold text-rose-600 mt-1';
                            durationWrap.appendChild(msg);
                        }
                        msg.textContent = 'Please select at least one allowed tenancy duration.';
                        if (!firstInvalid) firstInvalid = msg;
                    }
                }

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (typeof firstInvalid.focus === 'function') {
                        firstInvalid.focus({ preventScroll: true });
                    }
                    return;
                }

                if (window.Alpine) {
                    Alpine.$data(form).isSubmitting = true;
                }
            });
        });
    </script>
</x-app-layout>
