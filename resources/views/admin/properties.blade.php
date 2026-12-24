<x-app-layout>
    <div x-data="{ rejectModalOpen: false, rejectUrl: '', propertyTitle: '' }" class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-6">

            <!-- Standardized Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>🛡️</span>
                        <span class="tracking-wide uppercase">Official Management Pipeline</span>
                        <span class="text-purple-300 font-normal">&bull; UiTM Cawangan Melaka Kampus Jasin</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        UPNR Accommodation Verification Portal
                    </h1>
                </div>
                <div
                    class="text-xs bg-white/10 border border-white/15 px-3.5 py-2 rounded-xl font-semibold flex items-center gap-2 self-start md:self-auto shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Admin: {{ Auth::user()->name }}</span>
                </div>
            </div>

            <!-- Flash Status Messages (Disappears after 3 seconds) -->
            @if (session('success'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold text-rose-800">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Summary Statistic Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Awaiting
                        Verification</span>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pendingProperties->count() }} <span
                            class="text-xs font-medium text-slate-400">Unit(s)</span></p>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Active Verified
                        Properties</span>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $verifiedProperties->count() }} <span
                            class="text-xs font-medium text-slate-400">Unit(s)</span></p>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-bold text-rose-600 uppercase tracking-wider">Rejected Listings</span>
                    <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $rejectedProperties->count() }} <span
                            class="text-xs font-medium text-slate-400">Unit(s)</span></p>
                </div>
            </div>

            <!-- Priority Section: Pending Verification Queue -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-amber-50/40">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                            <span>⏳</span> Pending Ownership Validation Queue
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Examine uploaded utility bills to verify legitimate
                            ownership before making live to students</p>
                    </div>
                </div>

                @if ($pendingProperties->isEmpty())
                    <div class="p-8 text-center text-slate-400 text-xs">
                        <p>No listings currently awaiting review.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Property Details</th>
                                    <th class="py-3 px-4 font-bold">Landlord Info</th>
                                    <th class="py-3 px-4 font-bold">Rent / Info</th>
                                    <th class="py-3 px-4 font-bold">Utility Bill Proof</th>
                                    <th class="py-3 px-4 font-bold text-right">Verification Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-600">
                                @foreach ($pendingProperties as $prop)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <!-- Property Details -->
                                        <td class="py-3.5 px-4">
                                            <p class="font-bold text-slate-800">{{ $prop->title }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ $prop->address }}</p>
                                        </td>

                                        <!-- Landlord Info (Clean typography without awkward button) -->
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-slate-800">{{ $prop->landlord->name }}</p>
                                            <p class="text-slate-500 text-[10px] mt-0.5">
                                                {{ $prop->landlord->phone_number }} &bull; {{ $prop->landlord->email }}
                                            </p>
                                        </td>

                                        <!-- Rent & Distance Info -->
                                        <td class="py-3.5 px-4">
                                            <p class="font-bold text-[#3b0764]">RM
                                                {{ number_format($prop->monthly_rent, 0) }}/mo</p>
                                            <p class="text-slate-400 text-[10px]">{{ $prop->room_count }} Rooms &bull;
                                                {{ $prop->distance_km }} KM</p>
                                        </td>

                                        <!-- Utility Bill Document -->
                                        <td class="py-3.5 px-4">
                                            @if ($prop->verification_document)
                                                <a href="{{ asset('storage/' . $prop->verification_document) }}"
                                                    target="_blank"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-[11px] font-bold hover:bg-indigo-100 transition">
                                                    <span>📄</span> View Document
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-[11px]">No file attached</span>
                                            @endif
                                        </td>

                                        <!-- Verification Actions (Grouped cleanly together) -->
                                        <td class="py-3.5 px-4 text-right">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <!-- Chat Action -->
                                                <a href="{{ route('chat.start', ['receiverId' => $prop->user_id, 'type' => 'property', 'ref_id' => $prop->id]) }}"
                                                    title="Message Landlord regarding this listing"
                                                    class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                                                    <span>💬</span> Chat
                                                </a>

                                                <!-- Approve Action -->
                                                <form action="{{ route('admin.properties.approve', $prop->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                                                        Approve
                                                    </button>
                                                </form>

                                                <!-- Reject Action -->
                                                <button type="button"
                                                    @click="rejectModalOpen = true; rejectUrl = '{{ route('admin.properties.reject', $prop->id) }}'; propertyTitle = '{{ addslashes($prop->title) }}'"
                                                    class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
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
            </div>

            <!-- Rejected Listings Archive Table -->
            @if ($rejectedProperties->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-slate-100 bg-rose-50/30">
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                            <span>🚫</span> Rejected Listings History
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Property</th>
                                    <th class="py-3 px-4 font-bold">Landlord</th>
                                    <th class="py-3 px-4 font-bold">Stated Rejection Reason</th>
                                    <th class="py-3 px-4 font-bold text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-600">
                                @foreach ($rejectedProperties as $rejected)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $rejected->title }}</td>
                                        <td class="py-3 px-4">{{ $rejected->landlord->name }}</td>
                                        <td class="py-3 px-4 text-rose-700 font-medium">
                                            {{ $rejected->rejection_reason ?? 'No specific reason stated.' }}
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <a href="{{ route('chat.start', ['receiverId' => $rejected->user_id, 'type' => 'property', 'ref_id' => $rejected->id]) }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-lg text-[11px] font-bold hover:bg-purple-100 transition">
                                                <span>💬</span> Message Landlord
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>

        <!-- Rejection Reason Modal Popup (Alpine.js) -->
        <div x-show="rejectModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="rejectModalOpen = false"
                class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-rose-700 uppercase tracking-wide flex items-center gap-1.5">
                        <span>⚠️</span> Reject Listing Verification
                    </h3>
                    <button type="button" @click="rejectModalOpen = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <p class="text-xs text-slate-600">
                    You are rejecting listing: <b x-text="propertyTitle" class="text-slate-800"></b>. Please state the
                    rejection reason below so the landlord knows what to rectify:
                </p>

                <form :action="rejectUrl" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Reason for Rejection
                            *</label>
                        <textarea name="rejection_reason" rows="4" required
                            placeholder="e.g. Utility bill image is blurry, or the name on the TNB/Water bill does not match landlord identity."
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-rose-500 focus:border-rose-500 p-3"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="rejectModalOpen = false"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow transition">
                            Confirm Rejection
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
