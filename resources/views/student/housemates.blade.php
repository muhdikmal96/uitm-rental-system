<x-app-layout>
    <!-- Alpine.js State: Preferences modal & House Details Modal -->
    <div x-data="{
        modalOpen: false,
        houseModalOpen: false,
        activeHouse: {}
    }" class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Executive Header Banner -->
            <div
                class="bg-[#1e1b4b] rounded-2xl shadow-sm p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span
                            class="text-[10px] font-bold tracking-widest uppercase bg-purple-900/90 text-purple-200 px-2.5 py-0.5 rounded border border-purple-700/50">
                            NR-AMS Matching Engine
                        </span>
                        <span class="text-xs text-indigo-300 font-medium">Weighted Scoring Model (WSM)</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight mt-2">
                        Housemate Compatibility Match Board
                    </h1>
                    <p class="text-xs text-indigo-200 mt-1">
                        Algorithmic compatibility ranking across 8 validated lifestyle dimensions &bull; UiTM Jasin
                    </p>
                </div>

                <div>
                    <button type="button" @click="modalOpen = true"
                        class="px-4 py-2.5 bg-[#6b21a8] hover:bg-[#581c87] text-white text-xs font-bold rounded-xl shadow-sm transition inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>{{ $myProfile ? 'Update Living Preferences' : 'Setup Profile Preferences' }}</span>
                    </button>
                </div>
            </div>

            <!-- Flash Status Alert -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Policy & Status Notification Strip -->
            @if ($myProfile)
                <div
                    class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">
                                Institutional Gender Isolation Active &bull; <span
                                    class="uppercase text-[#3b0764]">{{ $myProfile->gender }} Candidates Only</span>
                            </p>
                            <p class="text-[11px] text-slate-500">
                                In full compliance with UiTM off-campus housing guidelines, cross-gender records are
                                strictly omitted from discovery.
                            </p>
                        </div>
                    </div>
                    <div
                        class="text-[10px] font-bold tracking-wide uppercase px-2.5 py-1 bg-purple-50 text-[#3b0764] rounded-lg border border-purple-200 whitespace-nowrap self-start sm:self-center">
                        8 Lifestyle Vectors Active
                    </div>
                </div>
            @else
                <div
                    class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-amber-900 uppercase tracking-wide">Compatibility Engine
                                Unconfigured</h3>
                            <p class="text-xs text-amber-800 mt-0.5">
                                Please set up your living habits to calculate your personalized Weighted Scoring Model
                                (WSM) match percentages.
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="modalOpen = true"
                        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-sm transition whitespace-nowrap self-start sm:self-center">
                        Setup Profile Now
                    </button>
                </div>
            @endif

            <!-- Candidate Matching Cards Grid -->
            @if ($candidates->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                    <div
                        class="w-12 h-12 rounded-full bg-purple-50 text-[#3b0764] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">No compatible candidates found</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        {{ $myProfile ? 'No other ' . $myProfile->gender . ' students are currently looking for housemates matching your parameters. Check back soon.' : 'Configure your lifestyle parameters above to view ranked candidate recommendations.' }}
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($candidates as $candidate)
                        <div
                            class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between space-y-5">

                            <!-- Candidate Header -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-11 h-11 rounded-xl bg-[#3b0764] text-white font-extrabold text-sm flex items-center justify-center flex-shrink-0 shadow-sm">
                                        {{ strtoupper(substr($candidate->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-extrabold text-slate-900">{{ $candidate->user->name }}
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span
                                                class="text-[10px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                                                {{ $candidate->course_code }}
                                            </span>
                                            <span
                                                class="text-[10px] font-bold bg-purple-50 text-[#3b0764] px-2 py-0.5 rounded">
                                                Part {{ $candidate->part_number }}
                                            </span>
                                            <span
                                                class="text-[10px] font-bold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded">
                                                Verified Student
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Compatibility Pill -->
                                <div>
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-black tracking-wide border
                                        {{ $candidate->compatibility_score >= 80 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                        {{ $candidate->compatibility_score >= 60 && $candidate->compatibility_score < 80 ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : '' }}
                                        {{ $candidate->compatibility_score < 60 ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}">
                                        {{ $candidate->compatibility_score }}% Match
                                    </span>
                                </div>
                            </div>

                            <!-- Target Accommodation & View Details Trigger Button -->
                            <div
                                class="p-3.5 bg-slate-50 border border-slate-100 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-purple-700 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div>
                                        <span class="text-[10px] text-slate-400 uppercase font-bold block">Target
                                            Housing</span>
                                        <span
                                            class="font-extrabold text-slate-800">{{ $candidate->target_unit }}</span>
                                        <span class="text-[11px] text-slate-500">(&bull; Seeking
                                            {{ $candidate->roommates_needed }}
                                            roommate{{ $candidate->roommates_needed > 1 ? 's' : '' }})</span>
                                    </div>
                                </div>

                                <button type="button"
                                    @click="activeHouse = {
                                            title: '{{ addslashes($candidate->property?->title ?? $candidate->target_unit) }}',
                                            address: '{{ addslashes($candidate->property?->address ?? $candidate->target_unit . ', Jasin, Melaka') }}',
                                            rent: '{{ $candidate->property ? number_format($candidate->property->monthly_rent, 0) : '1,000' }}',
                                            split: '{{ $candidate->property ? number_format(round($candidate->property->monthly_rent / ($candidate->roommates_needed + 1)), 0) : '250' }}',
                                            distance: '{{ $candidate->property?->distance_km ?? '2.5' }}',
                                            rooms: '{{ $candidate->property?->room_count ?? '3' }}',
                                            furnishing: '{{ $candidate->property?->furnishing ?? 'Fully Furnished' }}',
                                            landlord_name: '{{ addslashes($candidate->property?->landlord?->name ?? 'Verified Landlord') }}',
                                            landlord_phone: '{{ $candidate->property?->landlord?->phone_number ?? '0123456789' }}',
                                            image: '{{ $candidate->property?->property_image ? asset('storage/' . $candidate->property->property_image) : '' }}'
                                        }; houseModalOpen = true"
                                    class="px-3 py-1.5 bg-white border border-purple-200 hover:border-purple-400 text-[#3b0764] rounded-lg text-xs font-bold shadow-sm transition whitespace-nowrap self-start sm:self-center">
                                    View House Details &rarr;
                                </button>
                            </div>

                            <!-- 8-Vector Lifestyle Breakdown Matrix -->
                            <div class="space-y-2 pt-2 border-t border-slate-100">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">
                                    Lifestyle Vector Alignment Breakdown
                                </span>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['sleeping']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Sleep Routine</span>
                                            <span
                                                class="{{ $candidate->match_details['sleeping']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['sleeping']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['sleeping']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['cleanliness']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Cleanliness</span>
                                            <span
                                                class="{{ $candidate->match_details['cleanliness']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['cleanliness']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['cleanliness']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['smoking']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Smoking/Vape</span>
                                            <span
                                                class="{{ $candidate->match_details['smoking']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['smoking']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['smoking']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['study']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Study Noise</span>
                                            <span
                                                class="{{ $candidate->match_details['study']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['study']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['study']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['ac']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Air-Cond Split</span>
                                            <span
                                                class="{{ $candidate->match_details['ac']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['ac']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['ac']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['guest']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Guest Rules</span>
                                            <span
                                                class="{{ $candidate->match_details['guest']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['guest']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['guest']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['cooking']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Kitchen Usage</span>
                                            <span
                                                class="{{ $candidate->match_details['cooking']['status'] === 'Match' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $candidate->match_details['cooking']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['cooking']['label'] }}</p>
                                    </div>

                                    <div
                                        class="p-2.5 rounded-lg border {{ $candidate->match_details['transport']['status'] === 'Match' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-amber-50/50 border-amber-100' }}">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold text-slate-500 uppercase">
                                            <span>Campus Commute</span>
                                            <span
                                                class="{{ $candidate->match_details['transport']['status'] === 'Match' ? 'text-emerald-700' : 'text-amber-600' }}">{{ $candidate->match_details['transport']['status'] }}</span>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-[11px] mt-0.5 truncate">
                                            {{ $candidate->match_details['transport']['label'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Meter -->
                            <div>
                                <div
                                    class="flex justify-between text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                    <span>Compatibility Index</span>
                                    <span>{{ $candidate->compatibility_score }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="h-2 rounded-full transition-all duration-500
                                        {{ $candidate->compatibility_score >= 80 ? 'bg-emerald-500' : '' }}
                                        {{ $candidate->compatibility_score >= 60 && $candidate->compatibility_score < 80 ? 'bg-indigo-600' : '' }}
                                        {{ $candidate->compatibility_score < 60 ? 'bg-amber-500' : '' }}"
                                        style="width: {{ $candidate->compatibility_score }}%"></div>
                                </div>
                            </div>

                            <!-- Connect via In-App Chat Button -->
                            <div>
                                <a href="{{ route('chat.start', ['receiverId' => $candidate->user_id, 'type' => 'housemate', 'ref_id' => $candidate->id]) }}"
                                    class="w-full inline-flex items-center justify-center gap-2 py-3 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl text-xs font-bold shadow-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>Connect via In-App Chat</span>
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

        </div>

        <!-- House Details Modal Popup (Alpine.js) -->
        <div x-show="houseModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="houseModalOpen = false"
                class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">

                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span
                            class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                            UPNR Verified Unit
                        </span>
                        <h3 class="text-sm font-black text-slate-800" x-text="activeHouse.title"></h3>
                    </div>
                    <button type="button" @click="houseModalOpen = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <!-- House Image Preview -->
                <div
                    class="h-44 bg-slate-100 rounded-xl overflow-hidden relative flex items-center justify-center border border-slate-100">
                    <template x-if="activeHouse.image">
                        <img :src="activeHouse.image" :alt="activeHouse.title" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!activeHouse.image">
                        <div class="text-center text-slate-400">
                            <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="text-xs font-semibold mt-1 block">Verified UiTM Accommodation</span>
                        </div>
                    </template>
                </div>

                <!-- Address -->
                <div class="text-xs">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Physical Address</span>
                    <p class="font-medium text-slate-700 mt-0.5" x-text="activeHouse.address"></p>
                </div>

                <!-- Financial Split & Basic Specs -->
                <div class="grid grid-cols-2 gap-3 p-3 bg-purple-50/60 border border-purple-100 rounded-xl text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-[#3b0764] uppercase block">Total House Rent</span>
                        <p class="text-base font-black text-[#3b0764] mt-0.5">
                            RM <span x-text="activeHouse.rent"></span><span
                                class="text-xs font-normal text-slate-500">/mo</span>
                        </p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-emerald-800 uppercase block">Est. Share Per
                            Person</span>
                        <p class="text-base font-black text-emerald-700 mt-0.5">
                            ~RM <span x-text="activeHouse.split"></span><span
                                class="text-xs font-normal text-slate-500">/head</span>
                        </p>
                    </div>
                </div>

                <!-- Key Specs Grid -->
                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Distance</span>
                        <p class="font-bold text-slate-800 mt-0.5"><span x-text="activeHouse.distance"></span> KM</p>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Bedrooms</span>
                        <p class="font-bold text-slate-800 mt-0.5"><span x-text="activeHouse.rooms"></span> Rooms</p>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Furnishing</span>
                        <p class="font-bold text-slate-800 mt-0.5 truncate" x-text="activeHouse.furnishing"></p>
                    </div>
                </div>

                <!-- Landlord Contact Details -->
                <div
                    class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold block">Authorized Landlord</span>
                        <span class="font-bold text-slate-800" x-text="activeHouse.landlord_name"></span>
                        <span class="text-[11px] text-slate-500 block" x-text="activeHouse.landlord_phone"></span>
                    </div>
                    <a :href="'{{ route('properties.directory') }}?search=' + encodeURIComponent(activeHouse.title)"
                        class="px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-lg transition">
                        View in Directory
                    </a>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="houseModalOpen = false"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Comprehensive 8-Vector Lifestyle Preference Modal -->
        <div x-show="modalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false"
                class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">

                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-sm font-black text-[#3b0764] uppercase tracking-wide">
                            Configure Compatibility Profile (8-Vector WSM)
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">UiTM Jasin Non-Resident Student Matching
                            Parameters</p>
                    </div>
                    <button type="button" @click="modalOpen = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('housemates.store') }}" class="space-y-5 text-xs">
                    @csrf

                    <!-- Section A: Demographics & Target Housing -->
                    <div>
                        <h4 class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-2.5">
                            Section A: Demographics & Target Accommodation
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Gender *</label>
                                <select name="gender" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                    <option value="male"
                                        {{ old('gender', $myProfile?->gender) === 'male' ? 'selected' : '' }}>Male
                                    </option>
                                    <option value="female"
                                        {{ old('gender', $myProfile?->gender) === 'female' ? 'selected' : '' }}>Female
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Course Code *</label>
                                <input type="text" name="course_code" required
                                    value="{{ old('course_code', $myProfile?->course_code ?? 'CS266') }}"
                                    placeholder="e.g. CS266, CDCS240"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Current Part / Semester
                                    *</label>
                                <input type="number" name="part_number" min="1" max="10" required
                                    value="{{ old('part_number', $myProfile?->part_number ?? 5) }}"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Roommates Needed *</label>
                                <input type="number" name="roommates_needed" min="1" max="10" required
                                    value="{{ old('roommates_needed', $myProfile?->roommates_needed ?? 1) }}"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>

                            <!-- Target Accommodation from Verified Properties -->
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-700 uppercase mb-1">Select Verified
                                    Accommodation (Or Custom Area) *</label>
                                <select name="property_id"
                                    @change="if($el.value) { $refs.targetInput.value = $el.options[$el.selectedIndex].dataset.title; }"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 mb-2">
                                    <option value="">-- Choose from Verified Listings (Optional) --</option>
                                    @foreach ($verifiedProperties as $vp)
                                        <option value="{{ $vp->id }}" data-title="{{ $vp->title }}"
                                            {{ old('property_id', $myProfile?->property_id) == $vp->id ? 'selected' : '' }}>
                                            {{ $vp->title }} &bull; RM {{ number_format($vp->monthly_rent, 0) }}/mo
                                            ({{ $vp->distance_km }} KM to campus)
                                        </option>
                                    @endforeach
                                </select>
                                <input type="text" x-ref="targetInput" name="target_unit" required
                                    value="{{ old('target_unit', $myProfile?->target_unit ?? 'Taman Seri Jasin') }}"
                                    placeholder="Target area (e.g. Taman Seri Jasin, Taman Maju)"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Section B: 8 Lifestyle Matching Vectors -->
                    <div class="space-y-4">
                        <h4 class="text-[11px] font-black uppercase tracking-wider text-slate-400">
                            Section B: Lifestyle & Living Compatibility Questions
                        </h4>

                        <!-- 1. Sleeping Routine -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">1. Sleeping Routine / Rest Schedule
                                (15% Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="sleeping_routine" value="early_bird" required
                                        {{ old('sleeping_routine', $myProfile?->sleeping_routine ?? 'early_bird') === 'early_bird' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Early Bird (Before 12 AM)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="sleeping_routine" value="night_owl"
                                        {{ old('sleeping_routine', $myProfile?->sleeping_routine) === 'night_owl' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Night Owl (After 12 AM)</span>
                                </label>
                            </div>
                        </div>

                        <!-- 2. Cleanliness -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">2. Cleanliness Tolerance & Shared
                                Spaces (15% Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cleanliness_level" value="strict" required
                                        {{ old('cleanliness_level', $myProfile?->cleanliness_level ?? 'strict') === 'strict' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Strict (Organised & Daily Clean)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cleanliness_level" value="moderate"
                                        {{ old('cleanliness_level', $myProfile?->cleanliness_level) === 'moderate' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Moderate (Relaxed Schedule)</span>
                                </label>
                            </div>
                        </div>

                        <!-- 3. Smoking/Vaping -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">3. Smoking or Vaping Habits (20%
                                Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="smoking_vaping" value="strictly_no" required
                                        {{ old('smoking_vaping', $myProfile?->smoking_vaping ?? 'strictly_no') === 'strictly_no' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Strictly Non-Smoker</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="smoking_vaping" value="yes"
                                        {{ old('smoking_vaping', $myProfile?->smoking_vaping) === 'yes' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Smoker / Vaper</span>
                                </label>
                            </div>
                        </div>

                        <!-- 4. Study Environment -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">4. Study Environment & Noise Tolerance
                                (15% Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="study_environment" value="silent" required
                                        {{ old('study_environment', $myProfile?->study_environment ?? 'silent') === 'silent' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Silent / Strict Focus</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="study_environment" value="moderate"
                                        {{ old('study_environment', $myProfile?->study_environment) === 'moderate' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Ambient / Music OK</span>
                                </label>
                            </div>
                        </div>

                        <!-- 5. Air-Cond / Electricity -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">5. Air Conditioner & TNB Bill Sharing
                                (10% Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="ac_usage" value="aircond_shared" required
                                        {{ old('ac_usage', $myProfile?->ac_usage ?? 'fan_minimal') === 'aircond_shared' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Air-Cond (Split High Bill)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="ac_usage" value="fan_minimal"
                                        {{ old('ac_usage', $myProfile?->ac_usage ?? 'fan_minimal') === 'fan_minimal' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Fan Only (Energy Saver)</span>
                                </label>
                            </div>
                        </div>

                        <!-- 6. Guest Policy -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">6. Room Guest Policy Preference (10%
                                Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="guest_policy" value="same_gender" required
                                        {{ old('guest_policy', $myProfile?->guest_policy ?? 'same_gender') === 'same_gender' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Same-Gender Guests Allowed</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="guest_policy" value="no_guests"
                                        {{ old('guest_policy', $myProfile?->guest_policy) === 'no_guests' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">No Guests Policy</span>
                                </label>
                            </div>
                        </div>

                        <!-- 7. Cooking Habits -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">7. Cooking & Kitchen Sharing (10%
                                Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cooking_habit" value="frequent" required
                                        {{ old('cooking_habit', $myProfile?->cooking_habit ?? 'light_dining_out') === 'frequent' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Cooks Regularly (Shared Kitchen)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="cooking_habit" value="light_dining_out"
                                        {{ old('cooking_habit', $myProfile?->cooking_habit ?? 'light_dining_out') === 'light_dining_out' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Light / Dines Outside</span>
                                </label>
                            </div>
                        </div>

                        <!-- 8. Transportation -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">8. Daily Campus Transportation (5%
                                Weight)</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="transport_mode" value="own_transport" required
                                        {{ old('transport_mode', $myProfile?->transport_mode ?? 'own_transport') === 'own_transport' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Own Vehicle (Car / Motorbike)</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:border-purple-300 cursor-pointer transition">
                                    <input type="radio" name="transport_mode" value="need_carpool"
                                        {{ old('transport_mode', $myProfile?->transport_mode) === 'need_carpool' ? 'checked' : '' }}
                                        class="text-purple-600 focus:ring-purple-500">
                                    <span class="font-medium text-slate-700">Needs Carpooling / Tumpang</span>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                        <button type="button" @click="modalOpen = false"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl font-bold shadow-sm transition">
                            Save & Compute Compatibility
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
