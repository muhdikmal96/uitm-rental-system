<x-app-layout>
    <div x-data="{ detailModal: false, activeHouse: {} }" class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 space-y-6">

            <!-- Standardized Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>🏘️</span>
                        <span class="tracking-wide uppercase">Property Master Database</span>
                        <span class="text-purple-300 font-normal">&bull; UiTM Jasin</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        All Accommodation Properties
                    </h1>
                </div>
                <div class="text-xs bg-white/10 border border-white/15 px-3.5 py-2 rounded-xl font-semibold self-start md:self-auto shadow-2xs">
                    Total Listings: {{ $properties->total() }} Units
                </div>
            </div>

            <!-- Search & Status Filters -->
            <div
                class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
                <form method="GET" action="{{ route('admin.properties.all') }}"
                    class="flex-1 flex flex-col sm:flex-row items-center gap-3 w-full">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by title, location (e.g. Taman Seri Jasin, Merlimau)..."
                        class="w-full sm:w-80 text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">

                    <select name="status"
                        class="w-full sm:w-48 text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        <option value="">All Statuses</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified Only
                        </option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review
                            Only</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected Only
                        </option>
                    </select>

                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl text-xs font-bold transition">
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.properties.all') }}"
                            class="text-xs text-slate-500 hover:text-slate-800 font-semibold underline">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Properties Master Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Property Details</th>
                                <th class="py-3.5 px-4 font-bold">Landlord</th>
                                <th class="py-3.5 px-4 font-bold">Monthly Rent</th>
                                <th class="py-3.5 px-4 font-bold">Distance & Rooms</th>
                                <th class="py-3.5 px-4 font-bold">Verification Status</th>
                                <th class="py-3.5 px-4 font-bold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-600">
                            @forelse($properties as $property)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4">
                                        <p class="font-bold text-slate-800 text-sm">{{ $property->title }}</p>
                                        <p class="text-slate-400 text-[11px] line-clamp-1">{{ $property->address }}</p>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-bold text-slate-800">{{ $property->landlord->name }}</p>
                                        <p class="text-slate-400 text-[11px]">{{ $property->landlord->phone_number }}
                                        </p>
                                    </td>
                                    <td class="py-3.5 px-4 font-extrabold text-[#3b0764] text-sm">
                                        RM {{ number_format($property->monthly_rent, 0) }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-semibold text-slate-700">{{ $property->room_count }} Bedrooms
                                            ({{ $property->furnishing }})</p>
                                        <p class="text-slate-400 text-[11px]">{{ $property->distance_km }} KM to Campus
                                        </p>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if ($property->status === 'verified')
                                            <span
                                                class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full">
                                                ✓ Verified
                                            </span>
                                        @elseif($property->status === 'pending')
                                            <span
                                                class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full">
                                                ⏳ Pending
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 bg-rose-100 text-rose-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full">
                                                ✕ Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <!-- Open Details Modal Button -->
                                        <button type="button"
                                            @click="activeHouse = {{ json_encode($property) }}; detailModal = true"
                                            class="px-3 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 rounded-lg font-bold text-xs transition inline-flex items-center gap-1">
                                            <span>🔍</span> View Details
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-400">
                                        No properties found matching your filter criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $properties->links() }}
                </div>
            </div>

        </div>

        <!-- Full House Details Modal Popup -->
        <div x-show="detailModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="detailModal = false"
                class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-[#3b0764] uppercase tracking-wider">Property Comprehensive Details
                    </h3>
                    <button type="button" @click="detailModal = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <!-- House Images / Header -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-800" x-text="activeHouse.title"></h2>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="activeHouse.address"></p>
                        </div>
                        <span class="text-xs font-black px-2.5 py-1 rounded-full uppercase"
                            :class="{
                                'bg-emerald-100 text-emerald-800': activeHouse.status === 'verified',
                                'bg-amber-100 text-amber-800': activeHouse.status === 'pending',
                                'bg-rose-100 text-rose-800': activeHouse.status === 'rejected'
                            }"
                            x-text="activeHouse.status"></span>
                    </div>
                </div>

                <!-- Information Grid -->
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 font-semibold block text-[10px] uppercase">Monthly Rent</span>
                        <p class="text-sm font-extrabold text-[#3b0764] mt-0.5"
                            x-text="'RM ' + activeHouse.monthly_rent"></p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 font-semibold block text-[10px] uppercase">Distance to Campus</span>
                        <p class="text-sm font-bold text-slate-700 mt-0.5" x-text="activeHouse.distance_km + ' KM'"></p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 font-semibold block text-[10px] uppercase">Bedrooms &
                            Furnishing</span>
                        <p class="text-xs font-bold text-slate-700 mt-0.5"
                            x-text="activeHouse.room_count + ' Rooms • ' + activeHouse.furnishing"></p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 font-semibold block text-[10px] uppercase">Owner / Landlord</span>
                        <p class="text-xs font-bold text-slate-700 mt-0.5"
                            x-text="activeHouse.landlord?.name + ' (' + activeHouse.landlord?.phone_number + ')'"></p>
                    </div>
                </div>

                <!-- Amenities List -->
                <template x-if="activeHouse.amenities && activeHouse.amenities.length > 0">
                    <div class="text-xs">
                        <p class="font-bold text-slate-700 mb-1.5 uppercase text-[10px]">Included Amenities /
                            Facilities:</p>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="item in activeHouse.amenities">
                                <span
                                    class="bg-purple-50 text-purple-700 border border-purple-200 px-2 py-0.5 rounded text-[11px] font-semibold"
                                    x-text="item"></span>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Utility Proof Document Link -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <template x-if="activeHouse.verification_document">
                        <a :href="'/storage/' + activeHouse.verification_document" target="_blank"
                            class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-xl font-bold hover:bg-indigo-100 transition">
                            <span>📄</span> View Uploaded Utility Bill
                        </a>
                    </template>
                    <button type="button" @click="detailModal = false"
                        class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl">
                        Close
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
