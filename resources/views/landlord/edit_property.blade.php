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

            <!-- Back Link -->
            <div>
                <a href="{{ route('landlord.properties') }}"
                    class="btn-clay-soft inline-flex items-center gap-2 text-xs font-bold px-3.5 py-2 rounded-xl">
                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to Listings</span>
                </a>
            </div>

            <!-- Teal Ocean Header Banner -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                        Edit Rental Listing
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 mt-1">
                        Update property specifications, rental price, furnishing status, and amenities for <strong class="text-white">{{ $property->title }}</strong>.
                    </p>
                </div>
                <span class="text-xs font-bold px-3.5 py-1.5 rounded-full shrink-0 self-start sm:self-center border
                    {{ $property->status === 'verified' ? 'bg-[var(--to-bright)]/20 text-[var(--to-ice)] border-[var(--to-bright)]/40' : '' }}
                    {{ $property->status === 'pending' ? 'bg-amber-400/20 text-amber-100 border-amber-300/40' : '' }}
                    {{ $property->status === 'rejected' ? 'bg-rose-500/25 text-rose-100 border-rose-300/40' : '' }}">
                    Status: {{ ucfirst($property->status) }}
                </span>
            </section>

            <!-- Error Notification Alert -->
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 border-l-4 border-l-rose-600 p-4 rounded-2xl text-rose-900 text-xs shadow-xs">
                    <p class="font-bold">Please correct the following errors:</p>
                    <ul class="list-disc list-inside mt-1 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Edit Form Card -->
            <section class="card-clay p-6 sm:p-8">
                <form action="{{ route('landlord.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Section 1: Property Identity -->
                    <div class="border-b border-[var(--to-border)] pb-5 space-y-4">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">1</span>
                            <span>Property Identification</span>
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Property Listing Title *</label>
                                <input type="text" name="title" value="{{ old('title', $property->title) }}" required
                                    class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]"
                                    placeholder="e.g. Taman Seri Jasin 2-Storey Terrace House">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Complete House Address *</label>
                                <textarea name="address" id="propertyAddress" rows="3" required
                                    class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]"
                                    placeholder="Enter full house address matching your utility bill (e.g. No. 12, Jalan Jasin Permai 3, 77000 Jasin, Melaka)...">{{ old('address', $property->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Pricing & Distances -->
                    <div class="border-b border-[var(--to-border)] pb-5 space-y-4">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">2</span>
                            <span>Rental Pricing &amp; Capacity</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Total Monthly Rent (RM) *</label>
                                <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent', $property->monthly_rent) }}" required min="1"
                                    class="no-spinner skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-xs font-bold text-[var(--to-ink)]">Distance to UiTM Jasin (KM) *</label>
                                    <span id="distanceManualHint" class="text-[11px] text-[var(--to-deep)] font-bold hidden">Manual Entry Mode</span>
                                </div>
                                <input type="number" step="0.1" name="distance_km" id="distanceKmInput"
                                    value="{{ old('distance_km', $property->distance_km) }}" required min="0" readonly
                                    placeholder="Auto-calculated from Map Pin"
                                    class="no-spinner w-full text-xs sm:text-sm rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-ink-muted)] font-bold focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] cursor-not-allowed tabular-nums">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Number of Bedrooms *</label>
                                <input type="number" name="room_count" value="{{ old('room_count', $property->room_count) }}" required min="1" max="20"
                                    class="no-spinner skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                            </div>
                        </div>

                        <!-- Pin Property Location (Google Maps Routing) -->
                        <div class="pt-3 border-t border-[var(--to-border)] space-y-3">
                            <div>
                                <h3 class="text-xs font-extrabold text-[var(--to-deepest)]">Pin Property Location</h3>
                                <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5">Drag the red marker to update your house location and auto-recalculate driving distance to UiTM Jasin.</p>
                            </div>

                            <div id="gmapsWarningNotice" class="hidden p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-1 text-xs">
                                <div class="flex items-center gap-1.5 font-bold text-amber-900">
                                    <span>Google Maps API Inactive / Unrestricted Key Required</span>
                                </div>
                                <p class="text-xs text-amber-800 leading-relaxed">
                                    Interactive Google routing paused. Distance (KM) &amp; physical address inputs are <strong>unlocked for manual entry</strong>.
                                </p>
                            </div>

                            <div id="mapBackdrop" style="margin-top: 0; z-index: 60;" class="fixed inset-0 bg-[#062C30]/65 backdrop-blur-sm hidden transition-opacity"></div>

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

                            <input type="hidden" name="latitude" id="inputLat" value="{{ old('latitude', $property->latitude ?? '2.2280') }}">
                            <input type="hidden" name="longitude" id="inputLng" value="{{ old('longitude', $property->longitude ?? '102.4480') }}">
                        </div>
                    </div>

                    <!-- Section 3: Student Policy & Furnishing -->
                    @php
                        $activeTenantCount = $property->activeTenants()->count();
                        $isGenderLockedByTenants = $activeTenantCount > 0;
                        $effectiveGenderLabel = $property->effective_gender_preference;
                    @endphp
                    <div class="border-b border-[var(--to-border)] pb-5 space-y-4">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">3</span>
                            <span>Gender Preference &amp; Furnishing Condition</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label class="block text-xs font-bold text-[var(--to-ink)]">Gender Preference *</label>
                                    @if ($isGenderLockedByTenants)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            Locked ({{ $effectiveGenderLabel }})
                                        </span>
                                    @endif
                                </div>
                                @if ($isGenderLockedByTenants)
                                    <input type="hidden" name="gender_preference" value="{{ $property->gender_preference ?? 'Any / Mixed' }}">
                                    <select disabled
                                        class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink-muted)] rounded-xl opacity-75 cursor-not-allowed bg-slate-100">
                                        <option selected>
                                            {{ $effectiveGenderLabel === 'Male Only' ? 'Male Students Only' : ($effectiveGenderLabel === 'Female Only' ? 'Female Students Only' : 'Any / Mixed (Dynamic Locking)') }}
                                        </option>
                                    </select>
                                    <p class="text-[11px] text-amber-700 mt-1.5 leading-snug">
                                        Locked because {{ $activeTenantCount }} active {{ $activeTenantCount === 1 ? 'tenant is' : 'tenants are' }} currently residing here. Gender preference can only be changed when the house has no active tenants.
                                    </p>
                                @else
                                    <select name="gender_preference" required
                                        class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                        <option value="Any / Mixed" {{ old('gender_preference', $property->gender_preference) === 'Any / Mixed' ? 'selected' : '' }}>Any / Mixed (Dynamic Locking)</option>
                                        <option value="Male Only" {{ old('gender_preference', $property->gender_preference) === 'Male Only' ? 'selected' : '' }}>Male Students Only</option>
                                        <option value="Female Only" {{ old('gender_preference', $property->gender_preference) === 'Female Only' ? 'selected' : '' }}>Female Students Only</option>
                                    </select>
                                @endif
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Furnishing Status *</label>
                                <select name="furnishing" required
                                    class="skeuo-well w-full text-xs sm:text-sm text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                    <option value="Fully Furnished" {{ old('furnishing', $property->furnishing) === 'Fully Furnished' ? 'selected' : '' }}>Fully Furnished</option>
                                    <option value="Partially Furnished" {{ old('furnishing', $property->furnishing) === 'Partially Furnished' ? 'selected' : '' }}>Partially Furnished</option>
                                    <option value="Unfurnished" {{ old('furnishing', $property->furnishing) === 'Unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Amenities Checkbox Group -->
                    @php
                        $availableAmenities = [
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
                        $selectedAmenities = (array) old('amenities', $property->amenities ?? []);
                        $initialCustomAmenities = array_values(array_diff($selectedAmenities, array_keys($availableAmenities)));
                    @endphp
                    <div class="border-b border-[var(--to-border)] pb-5 space-y-3"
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
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">4</span>
                            <span>Amenities &amp; House Facilities</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)]">Select facilities provided for student reference.</p>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach ($availableAmenities as $amenityKey => $amenityLabel)
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] cursor-pointer transition-colors text-xs">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenityKey }}"
                                        {{ in_array($amenityKey, $selectedAmenities) ? 'checked' : '' }}
                                        class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                                    <span class="text-[var(--to-ink)] font-semibold">{{ $amenityLabel }}</span>
                                </label>
                            @endforeach

                            <template x-for="(item, idx) in customItems" :key="item">
                                <div class="flex items-center justify-between gap-2 p-3 rounded-xl border border-[var(--to-primary)]/40 bg-[var(--to-ice)]/45 text-xs">
                                    <label class="flex items-center gap-2.5 cursor-pointer flex-1 min-w-0">
                                        <input type="checkbox" name="amenities[]" :value="item" checked
                                            class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)] shrink-0">
                                        <span class="text-[var(--to-ink)] font-semibold truncate" x-text="item"></span>
                                    </label>
                                    <button type="button" @click="removeFacility(idx)" title="Remove facility"
                                        class="text-[var(--to-ink-muted)] hover:text-rose-600 font-bold text-sm leading-none px-1 cursor-pointer shrink-0">&times;</button>
                                </div>
                            </template>
                        </div>

                        <div class="pt-1">
                            <template x-if="!showAddInput">
                                <button type="button" @click="showAddInput = true; $nextTick(() => $refs.editFacilityInput?.focus())"
                                    class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Add Other Facility</span>
                                </button>
                            </template>

                            <template x-if="showAddInput">
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="text" x-ref="editFacilityInput" x-model="newFacility"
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
                    </div>

                    <!-- Section 5: Media & Document Updates -->
                    @php
                        $existingImages = is_array($property->property_images) && count($property->property_images) > 0
                            ? $property->property_images
                            : ($property->property_image ? [$property->property_image] : []);
                        $initialPhotoPayload = array_values(array_map(fn($p) => [
                            'type' => 'existing',
                            'path' => $p,
                            'url' => media_url($p),
                        ], $existingImages));
                    @endphp
                    <div class="border-b border-[var(--to-border)] pb-5 space-y-4">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">5</span>
                            <span>Photos, Media &amp; Ownership Proof (Optional Updates)</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)]">Drag photos to reorder (first photo is the cover) or add new photos below.</p>

                        <!-- Unified Drag & Drop Photo Manager (Existing + New) -->
                        <div x-data='editPhotoManager(@json($initialPhotoPayload))' class="space-y-3">
                            <input type="file" id="editActualFileInput" name="property_images[]" multiple accept="image/*" class="hidden">
                            <input type="hidden" id="editPhotoOrderInput" name="photo_order" :value="photoOrderJson">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label for="editTempFileInput"
                                    class="btn-clay-soft cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl">
                                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Add More Photos...</span>
                                </label>
                                <input type="file" id="editTempFileInput" multiple accept="image/*" @change="handleFileSelect($event)" class="hidden">
                                <span class="text-[11px] text-[var(--to-deepest)] font-bold bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                    Max 10 Photos
                                </span>
                            </div>

                            <template x-if="photos.length > 0">
                                <div class="skeuo-well p-3.5 rounded-2xl space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[var(--to-ink-muted)]">
                                        <span>Property Photos: <strong class="text-[var(--to-ink)] tabular-nums" x-text="photos.length"></strong> / 10</span>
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
                                                <img :src="p.url" class="w-full h-full object-cover pointer-events-none" alt="Property photo">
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

                        @if ($property->status === 'verified')
                            <div class="skeuo-well p-4 rounded-2xl border border-emerald-200 bg-emerald-50/40 space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label class="block text-xs font-bold text-[var(--to-ink)]">Ownership / Utility Bill</label>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        Verified &amp; Locked
                                    </span>
                                </div>
                                @if ($property->verification_document)
                                    <div>
                                        <a href="{{ route('properties.verification_document', $property->id) }}" data-no-loader
                                            onclick="event.preventDefault(); window.openMediaModal(this.href, 'Verified Utility Bill Document')"
                                            class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[var(--to-deep)] hover:underline cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <span>View Verified Utility Bill Document</span>
                                        </a>
                                    </div>
                                @endif
                                <p class="text-[11px] text-[var(--to-ink-muted)]">
                                    This ownership document has been approved by URHP and is locked from changes.
                                </p>
                            </div>
                        @else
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
                                    if (this.$refs.editBillInput) this.$refs.editBillInput.value = '';
                                }
                            }"
                            class="skeuo-well p-4 rounded-2xl border-dashed border-[var(--to-border-strong)] space-y-2.5">
                            <label class="block text-xs font-bold text-[var(--to-ink)]">Replace Ownership / Utility Bill</label>
                            @if ($property->verification_document)
                                <div>
                                    <a href="{{ route('properties.verification_document', $property->id) }}" data-no-loader
                                        onclick="event.preventDefault(); window.openMediaModal(this.href, 'Current Utility Bill Document')"
                                        class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[var(--to-deep)] hover:underline cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>View Current Utility Bill Document</span>
                                    </a>
                                </div>
                            @endif
                            <input type="file" x-ref="editBillInput" name="verification_document" accept=".pdf,image/*"
                                @change="onFileChange($event)"
                                class="w-full text-xs text-[var(--to-ink-secondary)] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] cursor-pointer">
                            <p class="text-[11px] text-[var(--to-ink-muted)]">Recent TNB electricity bill, SAMB (Syarikat Air Melaka Berhad) water bill, or property ownership document.</p>

                            <template x-if="previewUrl">
                                <div class="bg-white/90 border border-[var(--to-border-strong)] p-3 rounded-xl flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <template x-if="isImage">
                                            <a :href="previewUrl" data-no-loader
                                                @click.prevent="window.openMediaModal(previewUrl, fileName || 'Utility Bill Preview', isImage ? 'image' : 'iframe')"
                                                class="shrink-0 cursor-zoom-in">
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
                                        <a :href="previewUrl" data-no-loader
                                            @click.prevent="window.openMediaModal(previewUrl, fileName || 'Utility Bill Preview', isImage ? 'image' : 'iframe')"
                                            class="btn-clay-soft px-3 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">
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
                        @endif
                    </div>

                    <!-- Section 6: Tenancy Rules, Deposit & Receiving Bank Account -->
                    <div class="space-y-4">
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center text-xs font-extrabold">6</span>
                            <span>House Rules, Tenancy Terms &amp; Security Deposit</span>
                        </h2>
                        <p class="text-xs text-[var(--to-ink-muted)]">Configure standard house rules, required security deposit, and bank transfer details for applicant student contracts.</p>

                        <div class="flex items-start gap-2.5 px-3.5 py-2.5 rounded-xl bg-[var(--to-ice)]/55 border border-[var(--to-border-strong)] text-[11px] text-[var(--to-deepest)] leading-relaxed">
                            <svg class="w-4 h-4 text-[var(--to-deep)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>
                                <strong>Existing Tenants Protected:</strong> Changes to house rules, security deposit, and tenancy durations apply only to future applicants and do not alter active or already signed contracts. Updated bank or DuitNow QR details will apply to upcoming rent payments.
                            </span>
                        </div>

                        <div class="space-y-4 text-xs">
                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                                    House Rules &amp; Tenancy Clauses
                                </label>
                                <textarea name="house_rules" rows="5"
                                    placeholder="- Quiet hours observed from 11:00 PM to 7:00 AM daily.&#10;- Strictly no smoking or vaping inside the premises.&#10;- Visitors of opposite gender strictly prohibited in bedrooms.&#10;- Maintain cleanliness of common areas (kitchen, toilet, living room).&#10;- Lock all security gates upon entering or leaving.&#10;- Premature lease termination / early move-out forfeits the security deposit."
                                    class="skeuo-well w-full text-xs font-mono text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] leading-relaxed">{{ old('house_rules', $property->house_rules) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                                    Security Deposit per Room Slot (RM)
                                </label>
                                <input type="number" step="0.01" min="0" name="deposit_amount" value="{{ old('deposit_amount', $property->deposit_amount) }}"
                                    placeholder="e.g. 200.00"
                                    class="no-spinner skeuo-well w-full sm:w-1/2 text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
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
                                    $selectedDurations = array_map('intval', (array) old('allowed_tenancy_durations', $property->allowed_tenancy_durations_list));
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
                                    Students applying for this property will only see the durations checked above.
                                </span>
                            </div>

                            <div class="skeuo-well p-4 rounded-2xl space-y-3">
                                <span class="text-xs font-extrabold text-[var(--to-deepest)] block">
                                    Receiving Bank Account for Deposit &amp; Monthly Rent Transfers
                                </span>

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
                                    $selectedBank = old('bank_name', $property->bank_name);
                                @endphp
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Bank / eWallet Name <span class="text-rose-500">*</span></label>
                                        <select name="bank_name" required
                                            class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                            <option value="">Select Bank / eWallet...</option>
                                            @if ($selectedBank && !in_array($selectedBank, $malaysianBanks, true))
                                                <option value="{{ $selectedBank }}" selected>{{ $selectedBank }}</option>
                                            @endif
                                            @foreach ($malaysianBanks as $bankOption)
                                                <option value="{{ $bankOption }}" {{ $selectedBank === $bankOption ? 'selected' : '' }}>
                                                    {{ $bankOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Account Number <span class="text-rose-500">*</span></label>
                                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $property->bank_account_number) }}" required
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
                                        <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $property->bank_account_holder ?: strtoupper($property->landlord?->name ?? '')) }}" required
                                            maxlength="150"
                                            pattern="[A-Za-z\s@'.\-\/]{2,150}"
                                            title="Account holder name may only contain letters and standard name characters."
                                            oninput="this.value = this.value.replace(/[^A-Za-z\s@'.\-\/]/g, '')"
                                            placeholder="e.g. ENCIK ROSLAN"
                                            class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">DuitNow QR Code (Optional Screenshot / Image)</label>
                                    @if ($property->duitnow_qr)
                                        <div class="mb-2 flex items-center gap-3">
                                            <img src="{{ media_url($property->duitnow_qr) }}" alt="Current QR" class="w-16 h-16 object-contain border border-[var(--to-border-strong)] rounded-lg p-1 bg-white">
                                            <span class="text-xs text-[var(--to-deep)] font-bold">Current DuitNow QR active</span>
                                        </div>
                                    @endif
                                    <input type="file" name="duitnow_qr" accept="image/*"
                                        class="w-full text-xs text-[var(--to-ink-secondary)] file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] bg-white border border-[var(--to-border)] rounded-xl p-1 cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $hasHistoricalRecords = $property->allTenants()->exists() || $property->rentalApplications()->exists();
                    @endphp
                    <!-- Form Action Buttons -->
                    <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[var(--to-border)]">
                        <!-- Delete / Archive Listing Button -->
                        <button type="button"
                            onclick="window.openConfirmDialog({ title: '{{ $hasHistoricalRecords ? 'Archive Property Listing' : 'Delete Property Listing' }}', message: '{{ $hasHistoricalRecords ? 'This property has historical tenancies or applications and will be safely archived (hidden from public search) instead of deleted.' : 'Are you sure you want to permanently delete this disposable listing? This action cannot be undone.' }}', confirmText: '{{ $hasHistoricalRecords ? 'Archive Listing' : 'Delete Listing' }}', tone: 'rose', onConfirm: () => document.getElementById('delete-property-form').submit() })"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>{{ $hasHistoricalRecords ? 'Archive Listing' : 'Delete Listing' }}</span>
                        </button>

                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('landlord.properties') }}"
                                class="btn-clay-soft px-5 py-2.5 font-bold text-xs rounded-xl">
                                Cancel
                            </a>
                            <button type="submit"
                                class="btn-clay-primary px-6 py-2.5 font-bold text-xs rounded-xl cursor-pointer inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Hidden Delete Form for UC008 -->
                <form id="delete-property-form" action="{{ route('landlord.properties.destroy', $property->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </section>

        </div>
    </div>

    <script>
        function editPhotoManager(initialPhotos = []) {
            return {
                photos: initialPhotos,
                draggedIdx: null,
                dragOverIdx: null,
                photoOrderJson: JSON.stringify(initialPhotos.map(p => ({ type: 'existing', path: p.path }))),
                handleFileSelect(event) {
                    const files = Array.from(event.target.files);
                    if (!files.length) return;
                    const remainingSlots = 10 - this.photos.length;
                    if (remainingSlots <= 0) {
                        window.showToast('You can upload a maximum of 10 photos in total.', 'warning');
                        return;
                    }
                    files.slice(0, remainingSlots).forEach(file => {
                        this.photos.push({ type: 'new', file, url: URL.createObjectURL(file) });
                    });
                    this.syncToActualInput();
                    event.target.value = '';
                },
                removePhoto(index) {
                    if (this.photos.length <= 1) {
                        window.showToast('At least 1 property photo is required.', 'warning');
                        return;
                    }
                    if (this.photos[index].type === 'new') {
                        URL.revokeObjectURL(this.photos[index].url);
                    }
                    this.photos.splice(index, 1);
                    this.syncToActualInput();
                },
                dragStart(index) { this.draggedIdx = index; },
                dragOver(index) { this.dragOverIdx = index; },
                dragLeave() { this.dragOverIdx = null; },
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
                    const input = document.getElementById('editActualFileInput');
                    const dt = new DataTransfer();
                    let newIdx = 0;
                    const order = this.photos.map(p => {
                        if (p.type === 'existing') {
                            return { type: 'existing', path: p.path };
                        }
                        dt.items.add(p.file);
                        return { type: 'new', index: newIdx++ };
                    });
                    input.files = dt.files;
                    this.photoOrderJson = JSON.stringify(order);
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
            if (addrInput) addrInput.readOnly = false;

            const distInput = document.getElementById('distanceKmInput');
            const distHint = document.getElementById('distanceManualHint');
            if (distInput) {
                distInput.readOnly = false;
                distInput.classList.remove('cursor-not-allowed', 'text-[var(--to-ink-muted)]');
                distInput.classList.add('skeuo-well', 'text-[var(--to-ink)]');
                if (!distInput.value) distInput.value = '2.5';
            }
            if (distHint) distHint.classList.remove('hidden');

            const mapEl = document.getElementById('landlordMap');
            if (mapEl) {
                mapEl.innerHTML = `
                    <div class="h-full w-full bg-[#EEF8F7] p-6 flex flex-col justify-center items-center text-center space-y-3">
                        <p class="text-xs font-bold text-[#062C30]">Coordinates Set (Lat: ${initialHouseLoc.lat}, Lng: ${initialHouseLoc.lng})</p>
                        <p class="text-xs text-[#4C7175] max-w-sm">You can detect GPS or adjust the distance manually above.</p>
                        <button type="button" onclick="autoDetectCurrentLocation()"
                            class="btn-clay-primary px-3.5 py-2 text-xs font-bold rounded-xl cursor-pointer">
                            Detect GPS Coordinates
                        </button>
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
                    center: initialHouseLoc,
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
                    function() {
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

        document.addEventListener('DOMContentLoaded', initLandlordGoogleMap);
    </script>
</x-app-layout>
