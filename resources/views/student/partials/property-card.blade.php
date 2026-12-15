@php
    $allImages = !empty($property->property_images)
        ? array_map(fn($img) => media_url($img), (array) $property->property_images)
        : ($property->property_image
            ? [media_url($property->property_image)]
            : []);
    $capacitySum = (int) $property->rooms->whereNull('archived_at')->sum('capacity');
    $estPerPax = $capacitySum > 0 ? round($property->monthly_rent / $capacitySum, 2) : null;
    $totalVacancies = $property->rooms->sum(fn($r) => $r->vacancies_count);
    $effectiveGender = $property->effective_gender_preference;
    $isLocked = $property->isLockedByTenants();
    $isLiveInserted = $isLiveInserted ?? false;
    $loopIndex = $loopIndex ?? 0;
@endphp

<article data-property-id="{{ $property->id }}"
    class="{{ $isLiveInserted ? 'live-listing-enter' : 'stagger-item' }} card-clay card-clay-interactive overflow-hidden flex flex-col justify-between min-w-0"
    @if (!$isLiveInserted) style="--stagger-index: {{ $loopIndex }};" @endif>

    <!-- Top Clickable Card: Opens Detailed Showcase Modal -->
    <div class="cursor-pointer group"
        @click="activeProp = {
             id: {{ $property->id }},
             title: {{ json_encode($property->title) }},
             address: {{ json_encode($property->address) }},
             rent: '{{ number_format($property->monthly_rent, 2) }}',
             est_share: {{ $estPerPax !== null ? $estPerPax : 'null' }},
             deposit: {{ (float) ($property->deposit_amount ?? $estPerPax ?? 0) }},
             house_rules: {{ json_encode($property->house_rules ?: "- Quiet hours observed from 11:00 PM to 7:00 AM daily.\n- Strictly no smoking or vaping inside the premises.\n- Visitors of opposite gender strictly prohibited in bedrooms.\n- Maintain cleanliness of common areas (kitchen, toilet, living room).\n- Discuss early departure and deposit settlement directly with the landlord.") }},
             distance: '{{ $property->distance_km }}',
             gender_preference: {{ json_encode($effectiveGender) }},
             is_locked: {{ $isLocked ? 'true' : 'false' }},
             latitude: {{ $property->latitude ? (float) $property->latitude : 'null' }},
             longitude: {{ $property->longitude ? (float) $property->longitude : 'null' }},
             rooms_count: {{ $property->room_count }},
             furnishing: {{ json_encode($property->furnishing) }},
             amenities: {{ json_encode($property->amenities ?? []) }},
             images: {{ json_encode($allImages) }},
             video: '{{ $property->property_video ? media_url($property->property_video) : '' }}',
             landlord_name: {{ json_encode($property->landlord->name ?? 'Verified Landlord') }},
             landlord_phone: {{ json_encode($property->landlord->phone_number ?? '-') }},
             landlord_id: {{ $property->user_id }},
             allowed_durations: {{ json_encode($property->allowed_tenancy_durations_list) }},
             room_list: {{ json_encode($property->rooms->map->availabilitySummary()->values()) }}
         }; activeImageIndex = 0; detailsModalOpen = true">

        <!-- Property Image Header -->
        <div class="img-zoom-wrap relative h-48 bg-[var(--to-well)] flex items-center justify-center border-b border-[var(--to-border)]">
            @if ($property->property_image)
                <img src="{{ media_url($property->property_image) }}"
                    alt="{{ $property->title }}"
                    class="w-full h-full object-cover">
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
                            RM {{ number_format($property->monthly_rent, 2) }}
                            <span class="text-xs font-medium text-[var(--to-ink-muted)]">/mo</span>
                        </p>
                        @if ($estPerPax !== null)
                            <p class="text-xs font-bold text-[var(--to-deep)] tabular-nums mt-0.5">
                                ~RM {{ number_format($estPerPax, 2) }} <span class="font-medium text-[var(--to-ink-muted)]">/ room pax</span>
                            </p>
                        @else
                            <p class="text-xs font-semibold text-[var(--to-ink-muted)] mt-0.5">
                                No active rooms configured
                            </p>
                        @endif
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
