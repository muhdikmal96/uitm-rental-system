<x-app-layout>
    <div x-data="{ detailModal: false, activeHouse: {}, activeImgIdx: 0 }"
        @keydown.escape.window="detailModal = false"
        class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        All Accommodation Properties
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Browse, filter, and audit all registered off-campus rental properties across every verification status.
                    </p>
                </div>
                <div class="shrink-0 text-xs bg-white/10 border border-[var(--to-aqua)]/25 px-4 py-2.5 rounded-2xl font-semibold self-start md:self-center backdrop-blur-sm">
                    Total Listings: <span class="font-extrabold text-[var(--to-aqua)]">{{ $properties->total() }}</span> Units
                </div>
            </section>

            <!-- Search & Status Filters -->
            <div class="card-clay rounded-2xl p-4 animate-enter">
                <form method="GET" action="{{ route('admin.properties.all') }}"
                    class="flex flex-col sm:flex-row items-center gap-3 w-full">
                    <div class="relative flex-1 w-full">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by title, location (e.g. Taman Seri Jasin, Merlimau)..."
                            class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                    </div>

                    <select name="status"
                        class="w-full sm:w-52 appearance-none text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                        <option value="">All Statuses</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified Only</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review Only</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected Only</option>
                    </select>

                    <button type="submit"
                        class="btn-clay-primary w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.properties.all') }}"
                            class="btn-clay-soft px-4 py-2.5 rounded-xl text-xs font-bold text-[var(--to-ink-secondary)]">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Properties Master Table -->
            <section class="card-clay rounded-3xl overflow-hidden animate-enter">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[var(--to-well)]/70 text-[var(--to-ink-secondary)] border-b border-[var(--to-border)]">
                            <tr>
                                <th class="py-3.5 px-5 font-bold">Property Details</th>
                                <th class="py-3.5 px-4 font-bold">Landlord</th>
                                <th class="py-3.5 px-4 font-bold">Monthly Rent</th>
                                <th class="py-3.5 px-4 font-bold">Distance &amp; Rooms</th>
                                <th class="py-3.5 px-4 font-bold">Verification Status</th>
                                <th class="py-3.5 px-5 font-bold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                            @forelse($properties as $property)
                                <tr class="hover:bg-[var(--to-surface-tint)] transition">
                                    <td class="py-4 px-5">
                                        <p class="font-bold text-[var(--to-deepest)] text-sm">{{ $property->title }}</p>
                                        <p class="text-[var(--to-ink-muted)] text-[11px] line-clamp-1 mt-0.5">{{ $property->address }}</p>
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-[var(--to-deepest)]">{{ $property->landlord->name }}</p>
                                        <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">{{ $property->landlord->phone_number }}</p>
                                    </td>
                                    <td class="py-4 px-4 font-extrabold text-[var(--to-deep)] text-sm whitespace-nowrap">
                                        RM {{ number_format($property->monthly_rent, 0) }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="font-semibold text-[var(--to-deepest)]">{{ $property->room_count }} Bedrooms ({{ $property->furnishing }})</p>
                                        <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">{{ $property->distance_km }} KM to Campus</p>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if ($property->status === 'verified')
                                            <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                                &check; Verified
                                            </span>
                                        @elseif($property->status === 'pending')
                                            <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                                Pending
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 bg-rose-100 text-rose-800 border border-rose-200 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                                &times; Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-right">
                                        <button type="button"
                                            @click="activeHouse = {{ json_encode($property->withoutRelation('rooms')) }}; activeImgIdx = 0; detailModal = true"
                                            class="btn-clay-soft px-3.5 py-2 rounded-xl text-[var(--to-deep)] font-bold text-xs inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            <span>View Details</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-[var(--to-ink-muted)]">
                                        No properties found matching your filter criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-[var(--to-border)]">
                    {{ $properties->links() }}
                </div>
            </section>

        </div>

        <!-- Property Details Modal Popup (Signature Claymorphism + Top Wash) -->
        <div x-show="detailModal" x-cloak style="display: none; z-index: 75;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 flex items-center justify-center bg-[#062C30]/55 backdrop-blur-md p-4">
            <div @click.away="detailModal = false"
                x-show="detailModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative rounded-[1.75rem] max-w-2xl w-full overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
                <!-- Teal Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(15, 163, 168, 0.13) 0%, rgba(15, 163, 168, 0.03) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="detailModal = false" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative p-6 sm:p-7 space-y-4 overflow-y-auto">
                    <div class="pr-8">
                        <h3 class="text-base font-extrabold tracking-tight text-[var(--to-ink)]">Property Details</h3>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Complete listing overview &amp; ownership verification</p>
                    </div>

                <!-- House Header -->
                <div class="skeuo-well rounded-2xl p-4 space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-extrabold text-[var(--to-deepest)]" x-text="activeHouse.title"></h2>
                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5" x-text="activeHouse.address"></p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span x-show="activeHouse.archived_at"
                                class="text-[11px] font-bold px-2.5 py-1 rounded-full uppercase bg-slate-200 text-slate-700">
                                Archived
                            </span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full uppercase"
                                :class="{
                                    'bg-emerald-100 text-emerald-800': activeHouse.status === 'verified',
                                    'bg-amber-100 text-amber-800': activeHouse.status === 'pending',
                                    'bg-rose-100 text-rose-800': activeHouse.status === 'rejected'
                                }"
                                x-text="activeHouse.status"></span>
                        </div>
                    </div>
                </div>

                <!-- Rejection Reason (if rejected) -->
                <template x-if="activeHouse.status === 'rejected' && activeHouse.rejection_reason">
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                        <strong class="block mb-0.5">Rejection Reason:</strong>
                        <span x-text="activeHouse.rejection_reason"></span>
                    </div>
                </template>

                <!-- Property Photos Gallery -->
                <template x-if="(activeHouse.property_images && activeHouse.property_images.length > 0) || activeHouse.property_image">
                    @php /* rendered via Alpine */ @endphp
                    <div class="space-y-2" x-data="{ get imgs() { return (activeHouse.property_images && activeHouse.property_images.length > 0) ? activeHouse.property_images : (activeHouse.property_image ? [activeHouse.property_image] : []); } }">
                        <div class="relative rounded-2xl overflow-hidden border border-[var(--to-border)] bg-slate-100 aspect-video max-h-60 w-full">
                            <img :src="'/storage/' + (imgs[activeImgIdx] || imgs[0])" class="w-full h-full object-cover" alt="Property photo">
                            <span x-show="activeImgIdx === 0"
                                class="absolute top-2.5 left-2.5 bg-[var(--to-deepest)] text-[var(--to-bright)] font-bold text-[10px] px-2 py-0.5 rounded-md shadow">
                                Cover Photo
                            </span>
                            <span class="absolute bottom-2.5 right-2.5 bg-black/60 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full tabular-nums"
                                x-text="(activeImgIdx + 1) + ' / ' + imgs.length"></span>
                        </div>
                        <div x-show="imgs.length > 1" class="flex gap-2 overflow-x-auto pb-1">
                            <template x-for="(imgPath, idx) in imgs" :key="idx">
                                <button type="button" @click="activeImgIdx = idx"
                                    class="w-16 h-12 rounded-xl overflow-hidden border-2 shrink-0 cursor-pointer transition"
                                    :class="activeImgIdx === idx ? 'border-[var(--to-primary)] ring-2 ring-[var(--to-bright)]/40' : 'border-[var(--to-border)] opacity-75 hover:opacity-100'">
                                    <img :src="'/storage/' + imgPath" class="w-full h-full object-cover" alt="Thumbnail">
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Optional Video Walkthrough -->
                <template x-if="activeHouse.property_video">
                    <div class="space-y-1.5 text-xs">
                        <p class="font-bold text-[var(--to-deepest)]">Video Tour Walkthrough</p>
                        <video :src="'/storage/' + activeHouse.property_video" controls class="w-full max-h-52 rounded-2xl border border-[var(--to-border)] bg-black"></video>
                    </div>
                </template>

                <!-- Information Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                    <div class="bg-[var(--to-surface-tint)] p-3.5 rounded-2xl border border-[var(--to-border)]">
                        <span class="text-[var(--to-ink-muted)] font-semibold block text-[11px]">Monthly Rent</span>
                        <p class="text-sm font-extrabold text-[var(--to-deep)] mt-0.5 tabular-nums"
                            x-text="'RM ' + Number(activeHouse.monthly_rent || 0).toFixed(2)"></p>
                    </div>
                    <div class="bg-[var(--to-surface-tint)] p-3.5 rounded-2xl border border-[var(--to-border)]">
                        <span class="text-[var(--to-ink-muted)] font-semibold block text-[11px]">Security Deposit</span>
                        <p class="text-sm font-extrabold text-[var(--to-deepest)] mt-0.5 tabular-nums"
                            x-text="activeHouse.deposit_amount !== null && activeHouse.deposit_amount !== undefined ? ('RM ' + Number(activeHouse.deposit_amount).toFixed(2)) : 'Not set'"></p>
                    </div>
                    <div class="bg-[var(--to-surface-tint)] p-3.5 rounded-2xl border border-[var(--to-border)]">
                        <span class="text-[var(--to-ink-muted)] font-semibold block text-[11px]">Distance to Campus</span>
                        <p class="text-sm font-bold text-[var(--to-deepest)] mt-0.5 tabular-nums" x-text="(activeHouse.distance_km ?? '-') + ' KM'"></p>
                    </div>
                    <div class="bg-[var(--to-surface-tint)] p-3.5 rounded-2xl border border-[var(--to-border)]">
                        <span class="text-[var(--to-ink-muted)] font-semibold block text-[11px]">Bedrooms &amp; Furnishing</span>
                        <p class="text-xs font-bold text-[var(--to-deepest)] mt-0.5"
                            x-text="activeHouse.room_count + ' Rooms • ' + (activeHouse.furnishing || '-')"></p>
                    </div>
                    <div class="bg-[var(--to-surface-tint)] p-3.5 rounded-2xl border border-[var(--to-border)]">
                        <span class="text-[var(--to-ink-muted)] font-semibold block text-[11px]">Target Gender</span>
                        <p class="text-xs font-bold text-[var(--to-deepest)] mt-0.5"
                            x-text="activeHouse.gender_preference || 'Any / Mixed'"></p>
                    </div>
                    <div class="bg-[var(--to-surface-tint)] p-3.5 rounded-2xl border border-[var(--to-border)]">
                        <span class="text-[var(--to-ink-muted)] font-semibold block text-[11px]">Owner / Landlord</span>
                        <p class="text-xs font-bold text-[var(--to-deepest)] mt-0.5"
                            x-text="(activeHouse.landlord?.name || '-') + ' (' + (activeHouse.landlord?.phone_number || '-') + ')'"></p>
                    </div>
                </div>

                <!-- Amenities List -->
                <template x-if="activeHouse.amenities && activeHouse.amenities.length > 0">
                    <div class="text-xs">
                        <p class="font-bold text-[var(--to-deepest)] mb-2 text-xs">Included Amenities / Facilities</p>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="item in activeHouse.amenities">
                                <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] px-2.5 py-1 rounded-full text-[11px] font-semibold"
                                    x-text="item"></span>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- House Rules -->
                <template x-if="activeHouse.house_rules">
                    <div class="text-xs space-y-1.5">
                        <p class="font-bold text-[var(--to-deepest)]">House Rules &amp; Tenancy Clauses</p>
                        <pre class="p-3.5 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] text-[11px] text-[var(--to-ink-secondary)] font-mono whitespace-pre-wrap leading-relaxed" x-text="activeHouse.house_rules"></pre>
                    </div>
                </template>

                <!-- Receiving Bank Account -->
                <div class="p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] text-xs space-y-1">
                    <p class="font-bold text-[var(--to-deepest)] mb-1">Receiving Bank Account</p>
                    <p><span class="text-[var(--to-ink-muted)]">Bank / eWallet:</span> <strong class="text-[var(--to-deepest)]" x-text="activeHouse.bank_name || 'Not provided'"></strong></p>
                    <p><span class="text-[var(--to-ink-muted)]">Account No:</span> <strong class="font-mono text-[var(--to-deepest)]" x-text="activeHouse.bank_account_number || 'Not provided'"></strong></p>
                    <p><span class="text-[var(--to-ink-muted)]">Account Holder:</span> <strong class="text-[var(--to-deepest)]" x-text="activeHouse.bank_account_holder || 'Not provided'"></strong></p>
                    <template x-if="activeHouse.duitnow_qr">
                        <div class="pt-2">
                            <a :href="'/storage/' + activeHouse.duitnow_qr"
                                @click.prevent="window.openMediaModal('/storage/' + activeHouse.duitnow_qr, 'DuitNow QR Code', 'image')"
                                class="inline-flex items-center gap-2 text-[var(--to-primary)] font-bold hover:underline cursor-pointer">
                                <img :src="'/storage/' + activeHouse.duitnow_qr" alt="DuitNow QR" class="w-10 h-10 object-contain rounded-lg border border-[var(--to-border)] bg-white p-0.5">
                                <span>View DuitNow QR</span>
                            </a>
                        </div>
                    </template>
                </div>

                <section class="space-y-3 text-xs">
                    <h4 class="font-bold text-sm">Rooms and active tenancies</h4>
                    @foreach ($properties as $listing)
                        <template x-if="activeHouse.id === {{ $listing->id }}">
                            <div class="space-y-3">
                                @forelse ($listing->rooms as $room)
                                    <div class="skeuo-well rounded-xl p-4 space-y-2 break-words">
                                        <strong>{{ $room->room_name }} {{ $room->isArchived() ? '(Archived)' : '' }}</strong>
                                        <span> · Capacity {{ $room->capacity }}</span>
                                        @forelse ($room->activeTenants as $tenant)
                                            <details class="border-t pt-2">
                                                <summary class="cursor-pointer font-bold">{{ $tenant->student?->name }} · End Tenancy</summary>
                                                <form method="POST" action="{{ route('rooms.remove_tenant', $tenant) }}" class="space-y-3 pt-3">
                                                    @csrf
                                                    @method('DELETE')
                                                    <label class="block">Reason for ending tenancy
                                                        <textarea name="reason" required maxlength="500" class="w-full rounded-xl"></textarea>
                                                    </label>
                                                    <label class="block">
                                                        <input type="checkbox" name="confirm_end_tenancy" value="1" required>
                                                        I confirm ending the tenancy of {{ $tenant->student?->name }} in {{ $room->room_name }}.
                                                    </label>
                                                    <button class="btn-clay-rose px-4 py-2 rounded-xl">End Tenancy</button>
                                                </form>
                                            </details>
                                        @empty
                                            <p>No active tenancies</p>
                                        @endforelse
                                    </div>
                                @empty
                                    <p>No rooms listed</p>
                                @endforelse
                            </div>
                        </template>
                    @endforeach
                </section>

                <!-- Utility Proof Document Link -->
                <div class="pt-3 border-t border-[var(--to-border)] flex items-center justify-between text-xs">
                    <template x-if="activeHouse.verification_document">
                        <a :href="'/properties/' + activeHouse.id + '/verification-document'"
                            @click.prevent="window.openMediaModal('/properties/' + activeHouse.id + '/verification-document', 'Utility Bill Document')"
                            class="btn-clay-soft inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-[var(--to-deep)] font-bold cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>View Uploaded Utility Bill</span>
                        </a>
                    </template>
                    <button type="button" @click="detailModal = false"
                        class="btn-clay-soft px-5 py-2.5 rounded-xl text-[var(--to-ink-secondary)] font-bold cursor-pointer ml-auto">
                        Close
                    </button>
                </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
