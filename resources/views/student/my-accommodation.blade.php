<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Banner Header -->
            <div
                class="bg-[#1e1b4b] rounded-2xl shadow-sm p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span
                        class="text-[10px] font-bold tracking-widest uppercase bg-purple-900/90 text-purple-200 px-2.5 py-0.5 rounded border border-purple-700/50">
                        Student Tenancy Portal
                    </span>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight mt-2">
                        My Accommodation
                    </h1>
                    <p class="text-xs text-indigo-200 mt-1">
                        View your assigned room, monthly rent calculation breakdown, verified housemates, and landlord
                        contact details.
                    </p>
                </div>

                @if ($property)
                    <div
                        class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400/30 px-3.5 py-1.5 rounded-full text-xs font-bold text-emerald-300 self-start md:self-auto">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Active Resident
                    </div>
                @endif
            </div>

            @if (!$property)
                <!-- Empty State: Student Not Yet Assigned to Any House -->
                <div class="bg-white rounded-2xl border border-slate-200 p-10 sm:p-14 text-center shadow-sm space-y-4">
                    <div
                        class="w-16 h-16 rounded-full bg-purple-50 text-[#3b0764] flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto space-y-1">
                        <h3 class="text-base font-black text-slate-800">No Active Accommodation Record</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            You are not currently assigned to any rental accommodation. Browse verified listings or
                            contact your landlord to assign your room.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('properties.directory') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition">
                            Explore Verified Directory
                        </a>
                    </div>
                </div>
            @else
                <!-- Active Tenancy Layout (Grid: Property & Room Details / Housemates) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- Left Column (8 Cols): Accommodation Details, Financial Breakdown & Photos -->
                    <div class="lg:col-span-8 space-y-6">

                        <!-- Main Accommodation Overview Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-4">
                                <div>
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                        Assigned Property
                                    </span>
                                    <h2 class="text-lg font-black text-slate-800 mt-1">{{ $property->title }}</h2>
                                    <p class="text-xs text-slate-500">{{ $property->address }}</p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Distance to
                                        Campus</span>
                                    <span class="text-xs font-bold text-slate-700">{{ $property->distance_km }} KM to
                                        UiTM Jasin</span>
                                </div>
                            </div>

                            <!-- Financial Breakdown Ledger -->
                            <div class="space-y-2">
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">Monthly Rent
                                    Split Ledger</h4>
                                <div
                                    class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 bg-purple-50/40 border border-purple-100 rounded-xl text-xs">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Total House
                                            Rent</span>
                                        <p class="text-sm font-black text-[#3b0764] mt-0.5">RM
                                            {{ number_format($financials['total_house_rent'], 0) }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Total Shares
                                            Pool</span>
                                        <p class="text-sm font-black text-slate-800 mt-0.5">
                                            {{ $financials['total_shares'] }} Shares</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Rate Per
                                            Share</span>
                                        <p class="text-sm font-bold text-slate-800 mt-0.5">~RM
                                            {{ number_format($financials['rent_per_share'], 0) }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-emerald-800 uppercase block">My Monthly
                                            Rent</span>
                                        <p class="text-base font-black text-emerald-700 mt-0.5">
                                            RM {{ number_format($financials['my_monthly_rent'], 0) }}
                                            <span
                                                class="text-[10px] font-normal text-slate-500">({{ $financials['my_shares'] }}
                                                {{ Str::plural('Share', $financials['my_shares']) }})</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Assigned Room Specifics -->
                            <div class="space-y-2">
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">My Assigned Room
                                </h4>
                                <div
                                    class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-[#3b0764] text-white flex items-center justify-center font-bold text-sm">
                                            {{ substr($myRoom->room_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h5 class="text-xs font-black text-slate-800">{{ $myRoom->room_name }}</h5>
                                            <p class="text-[11px] text-slate-500 mt-0.5">
                                                @if ($financials['is_private_room'])
                                                    <span class="text-amber-700 font-bold">Private Single
                                                        Occupancy</span> (Double Share)
                                                @else
                                                    Shared Room &bull; Capacity: {{ $myRoom->capacity }} Occupants
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="text-xs font-bold px-3 py-1 rounded-full {{ $financials['is_private_room'] ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-[#3b0764]' }}">
                                        {{ $financials['is_private_room'] ? 'Private' : 'Shared' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Action Buttons: Official Verification Letter / Proof Document -->
                            <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-2">
                                @if ($property->verification_document)
                                    <a href="{{ asset('storage/' . $property->verification_document) }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        View Proof of Tenancy Address (Utility Bill)
                                    </a>
                                @endif

                                <a href="{{ route('chat.start', ['receiverId' => $property->user_id, 'type' => 'property', 'ref_id' => $property->id]) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    Chat with Landlord
                                </a>
                            </div>

                        </div>

                    </div>

                    <!-- Right Column (4 Cols): Housemates & Landlord Profile Card -->
                    <div class="lg:col-span-4 space-y-6">

                        <!-- Landlord Info Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
                            <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">Landlord Details</h3>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-11 h-11 rounded-full bg-slate-100 border border-slate-200 text-[#3b0764] font-black text-sm flex items-center justify-center">
                                    {{ strtoupper(substr($property->landlord->name ?? 'L', 0, 2)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="text-xs font-bold text-slate-800 truncate">
                                        {{ $property->landlord->name ?? 'Landlord' }}</h4>
                                    <p class="text-[11px] text-slate-400 truncate">
                                        {{ $property->landlord->email ?? '-' }}</p>
                                    <p class="text-[11px] text-purple-700 font-semibold mt-0.5">
                                        {{ $property->landlord->phone_number ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Housemates List -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">Housemates</h3>
                                <span
                                    class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                    {{ $housemates->count() }} Others
                                </span>
                            </div>

                            <div class="space-y-3">
                                @forelse($housemates as $tenant)
                                    <div
                                        class="p-3 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-2.5 overflow-hidden">
                                            <div
                                                class="w-8 h-8 rounded-full bg-[#3b0764] text-white text-[10px] font-bold flex items-center justify-center flex-shrink-0">
                                                {{ strtoupper(substr($tenant->student->name, 0, 2)) }}
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="font-bold text-slate-800 truncate">
                                                    {{ $tenant->student->name }}</p>
                                                <p class="text-[10px] text-slate-400 truncate">
                                                    {{ $tenant->room->room_name }}</p>
                                            </div>
                                        </div>

                                        <a href="{{ route('chat.start', ['receiverId' => $tenant->student->id, 'type' => 'student', 'ref_id' => $property->id]) }}"
                                            class="px-2.5 py-1 text-[10px] font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition whitespace-nowrap">
                                            Chat
                                        </a>
                                    </div>
                                @empty
                                    <div
                                        class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-center text-slate-400 text-xs">
                                        No other housemates assigned yet.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>
