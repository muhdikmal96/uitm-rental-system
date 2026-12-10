<x-app-layout>
    <div x-data="{
            rejectModalOpen: false,
            rejectUrl: '',
            propertyTitle: '',
            detailsModalOpen: false,
            activeProp: null,
            activeImgIdx: 0,
            newQueueCount: 0,
            loadedAtTs: {{ time() }},
            init() {
                const checkQueue = async () => {
                    if (document.visibilityState !== 'visible') return;
                    try {
                        const res = await fetch(`{{ route('admin.properties.liveCheck') }}?since_ts=${this.loadedAtTs}`, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (typeof data.new_count === 'number' && data.new_count > 0) {
                            this.newQueueCount = data.new_count;
                        }
                    } catch (_) {}
                };
                setInterval(checkQueue, 15000);
                document.addEventListener('visibilitychange', checkQueue);
            },
            openDetails(prop) {
                this.activeProp = prop;
                this.activeImgIdx = 0;
                this.detailsModalOpen = true;
            }
        }"
        @keydown.escape.window="if (rejectModalOpen) { rejectModalOpen = false; } else if (detailsModalOpen) { detailsModalOpen = false; }"
        class="py-7 sm:py-8 min-h-screen">

        <!-- Live Admin Queue Floating Pill -->
        <div x-show="newQueueCount > 0" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="fixed top-20 left-1/2 -translate-x-1/2 z-40">
            <button type="button" @click="window.location.reload()"
                class="btn-clay-primary px-4 py-2 rounded-full text-xs font-bold shadow-xl flex items-center gap-2 cursor-pointer">
                <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse"></span>
                <span x-text="newQueueCount + (newQueueCount === 1 ? ' new listing submitted' : ' new listings submitted') + ' · Refresh'"></span>
            </button>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Accommodation Verification Queue
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Review newly submitted rental listings, inspect supporting documents, and approve or reject properties for students.
                    </p>
                </div>
            </section>

            <!-- Summary KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-enter">
                <div class="card-clay rounded-2xl p-5 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold text-amber-700">Awaiting Verification</span>
                        <p class="text-3xl font-extrabold text-[var(--to-deepest)] mt-1.5">{{ $pendingProperties->count() }} <span
                                class="text-xs font-semibold text-[var(--to-ink-muted)]">Unit(s)</span></p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-amber-100/90 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="card-clay rounded-2xl p-5 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold text-emerald-700">Active Verified Properties</span>
                        <p class="text-3xl font-extrabold text-[var(--to-deepest)] mt-1.5">{{ $verifiedProperties->count() }} <span
                                class="text-xs font-semibold text-[var(--to-ink-muted)]">Unit(s)</span></p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-100/90 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="card-clay rounded-2xl p-5 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold text-rose-700">Rejected Listings</span>
                        <p class="text-3xl font-extrabold text-[var(--to-deepest)] mt-1.5">{{ $rejectedProperties->count() }} <span
                                class="text-xs font-semibold text-[var(--to-ink-muted)]">Unit(s)</span></p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-rose-100/90 border border-rose-200 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Priority Section: Pending Verification Queue -->
            <section class="card-clay rounded-3xl overflow-hidden animate-enter">
                <div class="px-5 py-4 border-b border-[var(--to-border)] flex items-center justify-between bg-amber-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-[var(--to-deepest)]">
                                Pending Ownership Validation Queue
                            </h2>
                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Examine uploaded utility bills to verify legitimate ownership before making live to students</p>
                        </div>
                    </div>
                </div>

                @if ($pendingProperties->isEmpty())
                    <div class="p-10 text-center text-[var(--to-ink-muted)] text-xs">
                        <p>No listings currently awaiting review.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[var(--to-well)]/70 text-[var(--to-ink-secondary)] border-b border-[var(--to-border)]">
                                <tr>
                                    <th class="py-3.5 px-5 font-bold">Property Details</th>
                                    <th class="py-3.5 px-4 font-bold">Landlord Info</th>
                                    <th class="py-3.5 px-4 font-bold">Rent / Info</th>
                                    <th class="py-3.5 px-4 font-bold">Utility Bill Proof</th>
                                    <th class="py-3.5 px-5 font-bold text-right">Verification Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                                @foreach ($pendingProperties as $prop)
                                    @php
                                        $rawImages = is_array($prop->property_images) && count($prop->property_images) > 0
                                            ? $prop->property_images
                                            : ($prop->property_image ? [$prop->property_image] : []);
                                        $imageUrls = array_values(array_map(fn($img) => media_url($img), $rawImages));
                                        $propPayload = [
                                            'id' => $prop->id,
                                            'title' => $prop->title,
                                            'address' => $prop->address,
                                            'monthly_rent' => number_format($prop->monthly_rent, 2),
                                            'distance_km' => $prop->distance_km,
                                            'room_count' => $prop->room_count,
                                            'furnishing' => $prop->furnishing ?? '-',
                                            'gender_preference' => $prop->gender_preference ?? 'Any / Mixed',
                                            'amenities' => is_array($prop->amenities) ? array_values($prop->amenities) : [],
                                            'house_rules' => $prop->house_rules,
                                            'deposit_amount' => $prop->deposit_amount !== null ? number_format($prop->deposit_amount, 2) : null,
                                            'bank_name' => $prop->bank_name,
                                            'bank_account_number' => $prop->bank_account_number,
                                            'bank_account_holder' => $prop->bank_account_holder,
                                            'duitnow_qr' => $prop->duitnow_qr ? media_url($prop->duitnow_qr) : null,
                                            'images' => $imageUrls,
                                            'video' => $prop->property_video ? media_url($prop->property_video) : null,
                                            'document' => $prop->verification_document ? route('properties.verification_document', $prop->id) : null,
                                            'landlord_name' => $prop->landlord?->name ?? '-',
                                            'landlord_phone' => $prop->landlord?->phone_number ?? '-',
                                            'landlord_email' => $prop->landlord?->email ?? '-',
                                            'approve_url' => route('admin.properties.approve', $prop->id),
                                            'reject_url' => route('admin.properties.reject', $prop->id),
                                            'status' => $prop->status,
                                        ];
                                    @endphp
                                    <tr class="hover:bg-[var(--to-surface-tint)] transition">
                                        <!-- Property Details (Clickable to open full landlord submission modal) -->
                                        <td class="py-4 px-5">
                                            <button type="button"
                                                @click='openDetails(@json($propPayload))'
                                                class="text-left group cursor-pointer focus:outline-none">
                                                <p class="font-bold text-[var(--to-deepest)] group-hover:text-[var(--to-primary)] group-hover:underline text-sm inline-flex items-center gap-1.5 transition-colors">
                                                    <span>{{ $prop->title }}</span>
                                                    <svg class="w-3.5 h-3.5 opacity-60 group-hover:opacity-100 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </p>
                                                <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">{{ $prop->address }}</p>
                                            </button>
                                        </td>

                                        <!-- Landlord Info -->
                                        <td class="py-4 px-4">
                                            <p class="font-semibold text-[var(--to-deepest)]">{{ $prop->landlord->name }}</p>
                                            <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">
                                                {{ $prop->landlord->phone_number }} &bull; {{ $prop->landlord->email }}
                                            </p>
                                        </td>

                                        <!-- Rent & Distance Info -->
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <p class="font-extrabold text-[var(--to-deep)] text-sm">RM {{ number_format($prop->monthly_rent, 0) }}/mo</p>
                                            <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">{{ $prop->room_count }} Rooms &bull; {{ $prop->distance_km }} KM</p>
                                        </td>

                                        <!-- Utility Bill Document -->
                                        <td class="py-4 px-4">
                                            @if ($prop->verification_document)
                                                <a href="{{ route('properties.verification_document', $prop->id) }}"
                                                    onclick="event.preventDefault(); window.openMediaModal(this.href, 'Utility Bill Document')"
                                                    class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deep)] whitespace-nowrap cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    <span>View Document</span>
                                                </a>
                                            @else
                                                <span class="text-[var(--to-ink-muted)] text-xs">No file attached</span>
                                            @endif
                                        </td>

                                        <!-- Verification Actions -->
                                        <td class="py-4 px-5 text-right">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <!-- Chat Action -->
                                                <a href="{{ route('chat.start', ['receiverId' => $prop->user_id, 'type' => 'property', 'ref_id' => $prop->id]) }}"
                                                    title="Message Landlord regarding this listing"
                                                    class="btn-clay-soft px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deepest)] inline-flex items-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                    </svg>
                                                    <span>Chat</span>
                                                </a>

                                                <!-- Approve Action -->
                                                <form action="{{ route('admin.properties.approve', $prop->id) }}" method="POST"
                                                    @submit.prevent="window.openConfirmDialog({ title: 'Approve Listing Verification', message: 'Are you sure you want to approve \'{{ addslashes($prop->title) }}\'? It will go live and be visible to all UiTM students.', confirmText: 'Approve Listing', tone: 'emerald', onConfirm: () => $el.submit() })">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn-clay-emerald px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                                        Approve
                                                    </button>
                                                </form>

                                                <!-- Reject Action -->
                                                <button type="button"
                                                    @click="rejectModalOpen = true; rejectUrl = '{{ route('admin.properties.reject', $prop->id) }}'; propertyTitle = '{{ addslashes($prop->title) }}'"
                                                    class="btn-clay-rose px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                                    Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <!-- Rejected Listings Archive Table -->
            @if ($rejectedProperties->isNotEmpty())
                <section class="card-clay rounded-3xl overflow-hidden animate-enter">
                    <div class="px-5 py-4 border-b border-[var(--to-border)] bg-rose-50/40 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-rose-100 border border-rose-200 text-rose-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </div>
                        <h2 class="text-sm font-extrabold text-[var(--to-deepest)]">
                            Rejected Listings History
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[var(--to-well)]/70 text-[var(--to-ink-secondary)] border-b border-[var(--to-border)]">
                                <tr>
                                    <th class="py-3.5 px-5 font-bold">Property</th>
                                    <th class="py-3.5 px-4 font-bold">Landlord</th>
                                    <th class="py-3.5 px-4 font-bold">Stated Rejection Reason</th>
                                    <th class="py-3.5 px-5 font-bold text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                                @foreach ($rejectedProperties as $rejected)
                                    <tr class="hover:bg-[var(--to-surface-tint)] transition">
                                        <td class="py-3.5 px-5 font-semibold text-[var(--to-deepest)]">{{ $rejected->title }}</td>
                                        <td class="py-3.5 px-4">{{ $rejected->landlord->name }}</td>
                                        <td class="py-3.5 px-4 text-rose-700 font-medium">
                                            {{ $rejected->rejection_reason ?? 'No specific reason stated.' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-right">
                                            <a href="{{ route('chat.start', ['receiverId' => $rejected->user_id, 'type' => 'property', 'ref_id' => $rejected->id]) }}"
                                                class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deep)]">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                                <span>Message Landlord</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

        </div>

        <!-- Property Full Submission Details Modal (Alpine.js) -->
        <div x-show="detailsModalOpen" x-cloak style="display: none; z-index: 60;"
            class="fixed inset-0 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">
            <div @click.away="detailsModalOpen = false"
                class="bg-white rounded-3xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-[var(--to-border)]">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-[var(--to-border)] flex items-start justify-between gap-4 bg-[var(--to-surface-tint)] shrink-0">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200 text-[10px] font-bold uppercase tracking-wide mb-1">
                            Landlord Submission Preview
                        </span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[var(--to-deepest)] truncate" x-text="activeProp?.title"></h3>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5" x-text="activeProp?.address"></p>
                    </div>
                    <button type="button" @click="detailsModalOpen = false" aria-label="Close property details"
                        class="w-8 h-8 rounded-full hover:bg-[var(--to-well)] text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center text-lg font-bold cursor-pointer shrink-0">&times;</button>
                </div>

                <!-- Scrollable Modal Body -->
                <div class="p-6 overflow-y-auto space-y-5 text-xs flex-1" x-show="activeProp">
                    <!-- Photos Gallery -->
                    <template x-if="activeProp && activeProp.images && activeProp.images.length > 0">
                        <div class="space-y-2.5">
                            <div class="relative rounded-2xl overflow-hidden border border-[var(--to-border)] bg-slate-100 aspect-video max-h-64 w-full">
                                <img :src="activeProp.images[activeImgIdx]" class="w-full h-full object-cover" alt="Property photo">
                                <span x-show="activeImgIdx === 0"
                                    class="absolute top-2.5 left-2.5 bg-[var(--to-deepest)] text-[var(--to-bright)] font-bold text-[10px] px-2 py-0.5 rounded-md shadow">
                                    Cover Photo
                                </span>
                                <span class="absolute bottom-2.5 right-2.5 bg-black/60 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full tabular-nums"
                                    x-text="(activeImgIdx + 1) + ' / ' + activeProp.images.length"></span>
                            </div>
                            <div x-show="activeProp.images.length > 1" class="flex gap-2 overflow-x-auto pb-1">
                                <template x-for="(imgUrl, idx) in activeProp.images" :key="idx">
                                    <button type="button" @click="activeImgIdx = idx"
                                        class="w-16 h-12 rounded-xl overflow-hidden border-2 shrink-0 cursor-pointer transition"
                                        :class="activeImgIdx === idx ? 'border-[var(--to-primary)] ring-2 ring-[var(--to-bright)]/40' : 'border-[var(--to-border)] opacity-75 hover:opacity-100'">
                                        <img :src="imgUrl" class="w-full h-full object-cover" alt="Thumbnail">
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Optional Video Walkthrough -->
                    <template x-if="activeProp && activeProp.video">
                        <div class="space-y-1.5">
                            <p class="font-bold text-[var(--to-deepest)]">Video Tour Walkthrough</p>
                            <video :src="activeProp.video" controls class="w-full max-h-56 rounded-2xl border border-[var(--to-border)] bg-black"></video>
                        </div>
                    </template>

                    <!-- Key Specifications Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)]">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block">Monthly Rent</span>
                            <strong class="text-sm font-extrabold text-[var(--to-deep)] tabular-nums" x-text="'RM ' + (activeProp?.monthly_rent || '0.00')"></strong>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)]">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block">Distance to UiTM</span>
                            <strong class="text-sm font-extrabold text-[var(--to-deepest)] tabular-nums" x-text="(activeProp?.distance_km ?? '-') + ' KM'"></strong>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)]">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block">Bedrooms / Rooms</span>
                            <strong class="text-sm font-extrabold text-[var(--to-deepest)] tabular-nums" x-text="(activeProp?.room_count ?? '-') + ' Room(s)'"></strong>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)]">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block">Default Deposit</span>
                            <strong class="text-sm font-extrabold text-[var(--to-deepest)] tabular-nums" x-text="activeProp?.deposit_amount ? ('RM ' + activeProp.deposit_amount) : 'Not set'"></strong>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] col-span-2">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block">Furnishing Status</span>
                            <strong class="text-xs font-bold text-[var(--to-deepest)]" x-text="activeProp?.furnishing"></strong>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] col-span-2">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block">Target Gender</span>
                            <strong class="text-xs font-bold text-[var(--to-deepest)]" x-text="activeProp?.gender_preference"></strong>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="space-y-2">
                        <p class="font-bold text-[var(--to-deepest)]">Amenities &amp; House Facilities</p>
                        <template x-if="activeProp && activeProp.amenities && activeProp.amenities.length > 0">
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="(amenity, idx) in activeProp.amenities" :key="idx">
                                    <span class="px-2.5 py-1 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] text-[11px] font-semibold" x-text="amenity"></span>
                                </template>
                            </div>
                        </template>
                        <template x-if="!activeProp || !activeProp.amenities || activeProp.amenities.length === 0">
                            <p class="text-[var(--to-ink-muted)] italic">No amenities specified.</p>
                        </template>
                    </div>

                    <!-- House Rules -->
                    <div class="space-y-1.5" x-show="activeProp?.house_rules">
                        <p class="font-bold text-[var(--to-deepest)]">House Rules &amp; Tenancy Agreement Clauses</p>
                        <pre class="p-3.5 rounded-xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] text-[11px] text-[var(--to-ink-secondary)] font-mono whitespace-pre-wrap leading-relaxed" x-text="activeProp?.house_rules"></pre>
                    </div>

                    <!-- Receiving Bank Account & Landlord Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] space-y-1.5">
                            <p class="font-bold text-[var(--to-deepest)] mb-1">Receiving Bank Account</p>
                            <p><span class="text-[var(--to-ink-muted)]">Bank / eWallet:</span> <strong class="text-[var(--to-deepest)]" x-text="activeProp?.bank_name || 'Not provided'"></strong></p>
                            <p><span class="text-[var(--to-ink-muted)]">Account No:</span> <strong class="font-mono text-[var(--to-deepest)]" x-text="activeProp?.bank_account_number || 'Not provided'"></strong></p>
                            <p><span class="text-[var(--to-ink-muted)]">Account Holder:</span> <strong class="text-[var(--to-deepest)]" x-text="activeProp?.bank_account_holder || 'Not provided'"></strong></p>
                            <template x-if="activeProp?.duitnow_qr">
                                <div class="pt-2">
                                    <a :href="activeProp.duitnow_qr"
                                        @click.prevent="window.openMediaModal(activeProp.duitnow_qr, 'DuitNow QR Code', 'image')"
                                        class="inline-flex items-center gap-2 text-[var(--to-primary)] font-bold hover:underline cursor-pointer">
                                        <img :src="activeProp.duitnow_qr" alt="DuitNow QR" class="w-10 h-10 object-contain rounded-lg border border-[var(--to-border)] bg-white p-0.5">
                                        <span>View DuitNow QR</span>
                                    </a>
                                </div>
                            </template>
                        </div>

                        <div class="p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] space-y-1.5">
                            <p class="font-bold text-[var(--to-deepest)] mb-1">Landlord &amp; Ownership Proof</p>
                            <p><span class="text-[var(--to-ink-muted)]">Name:</span> <strong class="text-[var(--to-deepest)]" x-text="activeProp?.landlord_name"></strong></p>
                            <p><span class="text-[var(--to-ink-muted)]">Phone:</span> <strong class="text-[var(--to-deepest)]" x-text="activeProp?.landlord_phone"></strong></p>
                            <p><span class="text-[var(--to-ink-muted)]">Email:</span> <strong class="text-[var(--to-deepest)]" x-text="activeProp?.landlord_email"></strong></p>
                            <template x-if="activeProp?.document">
                                <div class="pt-2">
                                    <a :href="activeProp.document"
                                        @click.prevent="window.openMediaModal(activeProp.document, 'Utility Bill Document')"
                                        class="btn-clay-soft inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold text-[var(--to-deep)] cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Open Utility Bill Document</span>
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-[var(--to-border)] bg-[var(--to-surface-tint)] flex flex-wrap items-center justify-between gap-2 shrink-0">
                    <button type="button" @click="detailsModalOpen = false"
                        class="btn-clay-soft px-4 py-2 rounded-xl text-xs font-bold text-[var(--to-ink-secondary)] cursor-pointer">
                        Close
                    </button>
                    <div class="flex items-center gap-2" x-show="activeProp && activeProp.status === 'pending'">
                        <form :action="activeProp?.approve_url" method="POST"
                            @submit.prevent="detailsModalOpen = false; window.openConfirmDialog({ title: 'Approve Listing Verification', message: 'Are you sure you want to approve \'' + (activeProp?.title || 'this listing') + '\'? It will go live and be visible to all UiTM students.', confirmText: 'Approve Listing', tone: 'emerald', onConfirm: () => $el.submit() })">
                            @csrf
                            <button type="submit" class="btn-clay-emerald px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                Approve Listing
                            </button>
                        </form>
                        <button type="button"
                            @click="detailsModalOpen = false; rejectUrl = activeProp.reject_url; propertyTitle = activeProp.title; rejectModalOpen = true;"
                            class="btn-clay-rose px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                            Reject Listing
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejection Reason Modal Popup (Signature Claymorphism + Atmospheric Top Wash) -->
        <div x-show="rejectModalOpen" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[75] flex items-center justify-center p-4 bg-[#062C30]/55 backdrop-blur-md">
            <div @click.away="rejectModalOpen = false"
                x-show="rejectModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative w-full max-w-[420px] rounded-[1.75rem] overflow-hidden shadow-2xl max-h-[90vh] overflow-y-auto">
                <!-- Subtle Rose Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(244, 63, 94, 0.14) 0%, rgba(244, 63, 94, 0.04) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="rejectModalOpen = false" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative px-7 pt-8 pb-7">
                    <!-- Centered Tinted Squircle Icon Badge -->
                    <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-600 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <!-- Title & Message -->
                    <div class="text-center">
                        <h3 class="text-lg font-extrabold tracking-tight text-[var(--to-ink)]">
                            Reject Listing Verification
                        </h3>
                        <p class="mt-2 text-[13px] text-[var(--to-ink-secondary)] leading-relaxed">
                            You are rejecting <span x-text="propertyTitle" class="font-bold text-[var(--to-ink)]"></span>. State what the landlord needs to rectify:
                        </p>
                    </div>

                    <form :action="rejectUrl" method="POST" class="mt-5 space-y-5">
                        @csrf
                        <div class="text-left">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)] mb-1.5">
                                Reason for Rejection <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="rejection_reason" rows="3" required
                                placeholder="e.g. Utility bill image is blurry, or the name on the TNB/Water bill does not match landlord identity."
                                class="skeuo-well w-full text-xs rounded-2xl text-[var(--to-deepest)] placeholder:text-[var(--to-ink-muted)]/80 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 p-3.5 leading-relaxed"></textarea>
                        </div>

                        <!-- 50/50 Split Tactile Action Buttons -->
                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <button type="button" @click="rejectModalOpen = false"
                                class="btn-clay-soft py-2.5 px-4 rounded-xl text-xs font-bold text-[var(--to-ink-secondary)] cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit"
                                class="btn-clay-rose py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">
                                Confirm Rejection
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
