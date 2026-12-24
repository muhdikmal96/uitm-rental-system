<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[850px] mx-auto px-4 sm:px-6 space-y-6">

            <!-- Breadcrumb & Header -->
            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('landlord.properties') }}" class="text-xs text-purple-700 hover:text-purple-900 font-bold inline-flex items-center gap-1">
                        &larr; Back to Listings
                    </a>
                    <h1 class="text-2xl font-black text-slate-900 mt-2">
                        Edit Rental Listing (UC006)
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Update property specifications, rental price, furnishing status, and amenities for <span class="font-bold text-purple-950">{{ $property->title }}</span>.
                    </p>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full
                    {{ $property->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $property->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $property->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}">
                    Status: {{ ucfirst($property->status) }}
                </span>
            </div>

            <!-- Error Notification Alert -->
            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl text-rose-800 text-xs shadow-xs">
                    <p class="font-bold">Please correct the following errors:</p>
                    <ul class="list-disc list-inside mt-1 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Edit Form Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 sm:p-8">
                <form action="{{ route('landlord.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Section 1: Property Identity -->
                    <div class="border-b border-slate-100 pb-5">
                        <h2 class="text-sm font-extrabold text-[#3b0764] uppercase tracking-wider mb-3">
                            1. Property Identification
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Property Listing Title *</label>
                                <input type="text" name="title" value="{{ old('title', $property->title) }}" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs"
                                    placeholder="e.g. Rumah Teres 2 Tingkat Taman Seri Jasin">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Complete House Address *</label>
                                <textarea name="address" rows="3" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs"
                                    placeholder="Full street address including house number and postcode...">{{ old('address', $property->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Pricing & Distances -->
                    <div class="border-b border-slate-100 pb-5">
                        <h2 class="text-sm font-extrabold text-[#3b0764] uppercase tracking-wider mb-3">
                            2. Rental Pricing & Capacity
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Total Monthly Rent (RM) *</label>
                                <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent', $property->monthly_rent) }}" required min="1"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Distance to UiTM Jasin (KM) *</label>
                                <input type="number" step="0.1" name="distance_km" value="{{ old('distance_km', $property->distance_km) }}" required min="0"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Number of Bedrooms *</label>
                                <input type="number" name="room_count" value="{{ old('room_count', $property->room_count) }}" required min="1" max="20"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Student Policy & Furnishing -->
                    <div class="border-b border-slate-100 pb-5">
                        <h2 class="text-sm font-extrabold text-[#3b0764] uppercase tracking-wider mb-3">
                            3. Gender Preference & Furnishing Condition
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Gender Preference *</label>
                                <select name="gender_preference" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs">
                                    <option value="Any / Mixed" {{ old('gender_preference', $property->gender_preference) === 'Any / Mixed' ? 'selected' : '' }}>Any / Mixed (Dynamic Locking)</option>
                                    <option value="Male Only" {{ old('gender_preference', $property->gender_preference) === 'Male Only' ? 'selected' : '' }}>Male Students Only</option>
                                    <option value="Female Only" {{ old('gender_preference', $property->gender_preference) === 'Female Only' ? 'selected' : '' }}>Female Students Only</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Furnishing Status *</label>
                                <select name="furnishing" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 shadow-xs">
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
                            'WiFi' => '🌐 High-Speed WiFi',
                            'Air Conditioner' => '❄️ Air Conditioner',
                            'Washing Machine' => '🧺 Washing Machine',
                            'Refrigerator' => '🧊 Refrigerator',
                            'Cooking Allowed' => '🍳 Cooking Allowed',
                            'Water Heater' => '🚿 Water Heater',
                            'Parking' => '🚗 Car & Motorbike Parking',
                            'Near Bus Stop' => '🚌 Near UiTM Bus Route',
                            'Bed & Mattress' => '🛏️ Bed & Mattress Provided',
                            'Study Desk' => '📚 Study Desk & Chair',
                            'Wardrobe' => '🚪 Wardrobe',
                            'Security Grill' => '🔒 Security Grill & Gated'
                        ];
                        $selectedAmenities = (array) old('amenities', $property->amenities ?? []);
                    @endphp
                    <div class="border-b border-slate-100 pb-5">
                        <h2 class="text-sm font-extrabold text-[#3b0764] uppercase tracking-wider mb-2">
                            4. Amenities & House Facilities
                        </h2>
                        <p class="text-[11px] text-slate-500 mb-3">Select all facilities included in the rental price for student reference:</p>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach ($availableAmenities as $amenityKey => $amenityLabel)
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-purple-50/50 cursor-pointer transition text-xs">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenityKey }}"
                                        {{ in_array($amenityKey, $selectedAmenities) ? 'checked' : '' }}
                                        class="rounded text-purple-700 focus:ring-purple-600">
                                    <span class="text-slate-800 font-medium">{{ $amenityLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Section 5: Media & Document Updates -->
                    <div class="space-y-4">
                        <h2 class="text-sm font-extrabold text-[#3b0764] uppercase tracking-wider mb-1">
                            5. Photos, Media & Ownership Proof (Optional Updates)
                        </h2>
                        <p class="text-[11px] text-slate-500">Leave these fields blank if you do not wish to replace the current media.</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- New Photos -->
                            <div class="p-3.5 rounded-xl border border-dashed border-slate-300 bg-slate-50">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Upload New House Photos</label>
                                <input type="file" name="property_images[]" multiple accept="image/*"
                                    class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-800 hover:file:bg-purple-200">
                                <p class="text-[10px] text-slate-400 mt-1">Accepts JPG, PNG up to 5MB each. Uploading will replace the existing photo gallery.</p>
                            </div>

                            <!-- New Ownership Proof -->
                            <div class="p-3.5 rounded-xl border border-dashed border-slate-300 bg-slate-50">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Replace Ownership / Utility Bill</label>
                                <input type="file" name="verification_document" accept=".pdf,image/*"
                                    class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-800 hover:file:bg-purple-200">
                                <p class="text-[10px] text-slate-400 mt-1">Utility bill / Title deed (TNB/SAJ/Cukai Pintu). Uploading triggers UPNR verification.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 5: Tenancy Rules, Deposit & Receiving Bank Account -->
                    <div class="border-b border-slate-100 pb-5 space-y-4">
                        <h2 class="text-sm font-extrabold text-[#3b0764] uppercase tracking-wider">
                            5. House Rules, Tenancy Terms & Security Deposit
                        </h2>
                        <p class="text-[11px] text-slate-500">Configure standard house rules, required security deposit, and bank transfer details for applicant student contracts.</p>

                        <div class="space-y-4 text-xs">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                    House Rules & Tenancy Clauses
                                </label>
                                <textarea name="house_rules" rows="5"
                                    placeholder="- Quiet hours observed from 11:00 PM to 7:00 AM daily.&#10;- Strictly no smoking or vaping inside the premises.&#10;- Visitors of opposite gender strictly prohibited in bedrooms.&#10;- Maintain cleanliness of common areas (kitchen, toilet, living room).&#10;- Lock all security gates upon entering or leaving.&#10;- Premature lease termination / early move-out forfeits the security deposit."
                                    class="w-full text-xs font-mono rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 leading-relaxed">{{ old('house_rules', $property->house_rules) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                    Default Security Deposit per Room Slot (RM)
                                </label>
                                <input type="number" step="0.01" min="0" name="deposit_amount" value="{{ old('deposit_amount', $property->deposit_amount) }}"
                                    placeholder="e.g. 200.00"
                                    class="w-full sm:w-1/2 text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>

                            <div class="p-4 bg-purple-50/50 rounded-xl border border-purple-100 space-y-3">
                                <span class="text-[10px] font-black uppercase tracking-wider text-purple-900 block">
                                    Receiving Bank Account for Deposit & Monthly Rent Transfers
                                </span>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Bank Name</label>
                                        <input type="text" name="bank_name" value="{{ old('bank_name', $property->bank_name) }}"
                                            placeholder="e.g. Maybank / CIMB"
                                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Account Number</label>
                                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $property->bank_account_number) }}"
                                            placeholder="e.g. 164012345678"
                                            class="w-full text-xs font-mono rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Account Holder Name</label>
                                        <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $property->bank_account_holder ?: $property->landlord?->name) }}"
                                            placeholder="e.g. Encik Roslan"
                                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">DuitNow QR Code (Optional Screenshot / Image)</label>
                                    @if ($property->duitnow_qr)
                                        <div class="mb-2 flex items-center gap-3">
                                            <img src="{{ asset('storage/' . $property->duitnow_qr) }}" alt="Current QR" class="w-16 h-16 object-contain border border-purple-200 rounded-lg p-1 bg-white">
                                            <span class="text-[10px] text-emerald-700 font-bold">Current DuitNow QR active</span>
                                        </div>
                                    @endif
                                    <input type="file" name="duitnow_qr" accept="image/*"
                                        class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-purple-100 file:text-[#3b0764] hover:file:bg-purple-200 border border-slate-200 rounded-xl p-1">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="pt-4 flex items-center justify-between border-t border-slate-200">
                        <!-- Delete Listing Button (UC007) -->
                        <button type="button"
                            onclick="if(confirm('Are you sure you want to delete this listing? Active tenants must be removed first.')) { document.getElementById('delete-property-form').submit(); }"
                            class="px-4 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition">
                            🗑️ Delete Listing (UC007)
                        </button>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('landlord.properties') }}"
                                class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                                Cancel
                            </a>
                            <button type="submit"
                                class="px-6 py-2.5 bg-[#6b21a8] hover:bg-[#581c87] text-white font-bold text-xs rounded-xl shadow-md transition">
                                💾 Save Changes (UC006)
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Hidden Delete Form for UC007 -->
                <form id="delete-property-form" action="{{ route('landlord.properties.destroy', $property->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
