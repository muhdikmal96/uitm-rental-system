<x-app-layout>
    <div x-data="{ landlordModal: false, activeLandlord: {}, activeProps: [], suspendModal: false, suspendLandlordId: null, suspendReason: '' }" class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 space-y-6">

            <!-- Standardized Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>👥</span>
                        <span class="tracking-wide uppercase">Authorized Property Owners</span>
                        <span class="text-purple-300 font-normal">&bull; UiTM Cawangan Melaka Kampus Jasin</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        Registered Landlords Directory
                    </h1>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.landlord-reports.index') }}" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-2 rounded-xl font-bold shadow-sm transition">
                        🛡️ Incident Reports (UC027)
                    </a>
                    <div class="text-xs bg-white/10 border border-white/15 px-3.5 py-2 rounded-xl font-semibold self-start md:self-auto shadow-2xs">
                        Total Landlords: {{ $landlords->total() }} Users
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <form method="GET" action="{{ route('admin.landlords') }}"
                    class="flex items-center gap-3 w-full sm:w-96">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search landlord by name, email, or phone..."
                        class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                    <button type="submit"
                        class="px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-xl text-xs font-bold transition">
                        Search
                    </button>
                    @if (request('search'))
                        <a href="{{ route('admin.landlords') }}"
                            class="text-xs text-slate-500 hover:text-slate-800 font-semibold underline">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Landlords Master Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Landlord Information</th>
                                <th class="py-3.5 px-4 font-bold">Account Status</th>
                                <th class="py-3.5 px-4 font-bold">Contact Number</th>
                                <th class="py-3.5 px-4 font-bold">Registered Date</th>
                                <th class="py-3.5 px-4 font-bold">Properties Portfolio</th>
                                <th class="py-3.5 px-4 font-bold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-600">
                            @forelse($landlords as $landlord)
                                @php
                                    $verifiedCount = $landlord->properties->where('status', 'verified')->count();
                                    $pendingCount = $landlord->properties->where('status', 'pending')->count();
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-purple-100 text-purple-800 font-bold flex items-center justify-center text-xs">
                                                {{ strtoupper(substr($landlord->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $landlord->name }}</p>
                                                <p class="text-slate-400 text-[11px]">{{ $landlord->email }}</p>
                                                @php
                                                    $openReportsCount = \App\Models\LandlordReport::where('landlord_id', $landlord->id)->whereIn('status', ['submitted', 'under_review'])->count();
                                                @endphp
                                                @if($openReportsCount > 0)
                                                    <a href="{{ route('admin.landlord-reports.index', ['landlord_id' => $landlord->id]) }}" class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 hover:bg-amber-200 transition">
                                                        ⚠️ {{ $openReportsCount }} Open Complaint(s)
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold">
                                        @if($landlord->isSuspended())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-rose-100 text-rose-800 border border-rose-200" title="{{ $landlord->suspension_reason }}">
                                                &bull; Suspended
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                ✓ Active
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-700">
                                        {{ $landlord->phone_number ?? 'Not Provided' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500">
                                        {{ $landlord->created_at->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-1.5">
                                            <span
                                                class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded font-bold text-[10px]">
                                                {{ $verifiedCount }} Verified
                                            </span>
                                            @if ($pendingCount > 0)
                                                <span
                                                    class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-bold text-[10px]">
                                                    {{ $pendingCount }} Pending
                                                </span>
                                            @endif
                                            <span
                                                class="text-slate-400 text-[11px]">({{ $landlord->properties->count() }}
                                                Total)</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <!-- View Properties Portfolio Modal -->
                                            <button type="button"
                                                @click="activeLandlord = {{ json_encode($landlord) }}; activeProps = {{ json_encode($landlord->properties) }}; landlordModal = true"
                                                class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded-lg font-bold text-xs transition">
                                                Portfolio Details
                                            </button>

                                            <!-- Direct Chat -->
                                            <a href="{{ route('chat.start', $landlord->id) }}"
                                                class="px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white rounded-lg font-bold text-xs transition inline-flex items-center gap-1">
                                                <span>💬</span> Message
                                            </a>

                                            <!-- URHP Governance: Suspend / Reinstate -->
                                            @if($landlord->isSuspended())
                                                <form method="POST" action="{{ route('admin.landlords.reinstate', $landlord->id) }}" onsubmit="return confirm('Reinstate this landlord account?');" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="reason" value="Administrative compliance review passed.">
                                                    <button type="submit" class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs transition">
                                                        Reinstate
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" @click="suspendLandlordId = {{ $landlord->id }}; suspendModal = true"
                                                    class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg font-bold text-xs transition">
                                                    Suspend
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-400">
                                        No registered landlords found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $landlords->links() }}
                </div>
            </div>

        </div>

        <!-- Landlord Properties Portfolio Modal -->
        <div x-show="landlordModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="landlordModal = false"
                class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-[#3b0764] uppercase tracking-wider">Landlord Profile & Listings
                    </h3>
                    <button type="button" @click="landlordModal = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <!-- Landlord Summary Bar -->
                <div class="bg-purple-50 border border-purple-100 rounded-xl p-4">
                    <h4 class="text-sm font-extrabold text-slate-800" x-text="activeLandlord.name"></h4>
                    <p class="text-xs text-slate-600 mt-1 flex items-center gap-3">
                        <span x-text="'📞 ' + (activeLandlord.phone_number || 'N/A')"></span>
                        <span x-text="'✉️ ' + activeLandlord.email"></span>
                    </p>
                </div>

                <!-- Properties Listed -->
                <div>
                    <h5 class="text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">Properties Listed Under
                        This Owner:</h5>
                    <div class="space-y-2">
                        <template x-for="p in activeProps" :key="p.id">
                            <div
                                class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                                <div>
                                    <p class="font-bold text-slate-800" x-text="p.title"></p>
                                    <p class="text-[11px] text-slate-400"
                                        x-text="'RM ' + p.monthly_rent + '/mo • ' + p.room_count + ' Bedrooms'"></p>
                                </div>
                                <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full uppercase"
                                    :class="{
                                        'bg-emerald-100 text-emerald-800': p.status === 'verified',
                                        'bg-amber-100 text-amber-800': p.status === 'pending',
                                        'bg-rose-100 text-rose-800': p.status === 'rejected'
                                    }"
                                    x-text="p.status"></span>
                            </div>
                        </template>
                        <template x-if="activeProps.length === 0">
                            <p class="text-xs text-slate-400 text-center py-4">No properties listed yet.</p>
                        </template>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="button" @click="landlordModal = false"
                        class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Suspend Landlord Modal -->
        <div x-show="suspendModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="suspendModal = false"
                class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-rose-700 uppercase tracking-wider">
                        Suspend Landlord Account (UC012)
                    </h3>
                    <button type="button" @click="suspendModal = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>
                <form :action="'/upnr/landlords/' + suspendLandlordId + '/suspend'" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Reason for Suspension *</label>
                        <textarea name="reason" rows="3" required placeholder="Specify administrative reason (e.g. fraudulent ownership proof, student safety complaint, policy violation)..."
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-rose-600 focus:border-rose-600"></textarea>
                    </div>
                    <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl text-[11px] text-rose-900">
                        <strong>Warning:</strong> Suspending this landlord immediately hides all their verified listings from the student directory and blocks account access.
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="suspendModal = false"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs">
                            Confirm Suspension
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
