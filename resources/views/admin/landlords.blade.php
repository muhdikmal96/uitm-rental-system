<x-app-layout>
    <style>
        @media print {
            .kyc-protected-zone {
                display: none !important;
                visibility: hidden !important;
            }
        }
    </style>

    <div x-data="{ landlordModal: false, activeLandlord: {}, activeProps: [], suspendModal: false, suspendLandlordId: null, suspendReason: '' }"
        @keydown.escape.window="landlordModal = false; suspendModal = false"
        class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Clean Portal Header (No redundant sidebar shortcuts) -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Registered Landlords
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Manage landlord accounts, review manual e-KYC submissions, and monitor account standing.
                    </p>
                </div>
                <div class="shrink-0 self-start md:self-center">
                    <div class="text-xs bg-white/10 border border-[var(--to-aqua)]/25 px-4 py-2.5 rounded-2xl font-semibold backdrop-blur-sm">
                        Total Landlords: <span class="font-extrabold text-[var(--to-aqua)]">{{ $landlords->total() }}</span>
                    </div>
                </div>
            </section>

            @if($pendingManualKycCount > 0)
                <div class="px-4 py-3.5 rounded-2xl bg-amber-50/90 border border-amber-200 flex items-center gap-3 text-xs text-amber-950 animate-enter">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                    <p>
                        <strong>{{ $pendingManualKycCount }} landlord(s)</strong> awaiting manual identity verification. Click <strong>Review e-KYC</strong> in the table below to inspect.
                    </p>
                </div>
            @endif

            <!-- Clean Search Bar -->
            <div class="card-clay rounded-2xl p-3.5 animate-enter">
                <form method="GET" action="{{ route('admin.landlords') }}" class="flex flex-col sm:flex-row items-center gap-2.5 w-full">
                    <div class="relative flex-1 w-full sm:max-w-md">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by name, email, or phone..."
                            class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                    </div>
                    <button type="submit" class="btn-clay-primary w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                        Search
                    </button>
                    @if (request('search'))
                        <a href="{{ route('admin.landlords') }}" class="btn-clay-soft px-4 py-2.5 rounded-xl text-xs font-bold text-[var(--to-ink-secondary)]">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Calm, High-Hierarchy Landlords Table -->
            <section class="card-clay rounded-3xl overflow-hidden animate-enter">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[var(--to-well)]/60 text-[var(--to-ink-muted)] border-b border-[var(--to-border)] text-[11px] uppercase tracking-wider">
                            <tr>
                                <th class="py-3.5 px-5 font-bold">Landlord</th>
                                <th class="py-3.5 px-4 font-bold">Contact</th>
                                <th class="py-3.5 px-4 font-bold">Status &amp; Identity</th>
                                <th class="py-3.5 px-4 font-bold">Listings</th>
                                <th class="py-3.5 px-5 font-bold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                            @forelse($landlords as $landlord)
                                @php
                                    $verifiedCount = $landlord->properties->where('status', 'verified')->count();
                                    $pendingCount = $landlord->properties->where('status', 'pending')->count();
                                    $totalProps = $landlord->properties->count();
                                    $openReportsCount = \App\Models\LandlordReport::where('landlord_id', $landlord->id)
                                        ->whereIn('status', ['submitted', 'under_review'])
                                        ->count();
                                    $isPendingManual = ($landlord->verification_status ?? '') === 'pending_manual_review';
                                    $kycPayload = [
                                        'id' => $landlord->id,
                                        'name' => $landlord->name,
                                        'email' => $landlord->email,
                                        'phone' => $landlord->phone_number ?? 'Not Provided',
                                        'mykad_name' => $landlord->mykad_name,
                                        'mykad_number' => $landlord->mykad_number,
                                        'identity_score' => $landlord->identity_score,
                                        'has_mykad' => !empty($landlord->identity_mykad_path),
                                    ];
                                @endphp
                                <tr class="hover:bg-[var(--to-surface-tint)]/70 transition-colors">
                                    <!-- Landlord -->
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] border border-[var(--to-border)] text-[var(--to-deepest)] font-extrabold flex items-center justify-center text-xs shrink-0">
                                                {{ strtoupper(substr($landlord->name, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <p class="font-bold text-[var(--to-deepest)] text-sm leading-tight">{{ $landlord->name }}</p>
                                                    @if($openReportsCount > 0)
                                                        <a href="{{ route('admin.landlord-reports.index', ['landlord_id' => $landlord->id]) }}"
                                                            class="text-[10px] font-bold text-rose-700 hover:underline whitespace-nowrap">
                                                            &middot; {{ $openReportsCount }} report(s)
                                                        </a>
                                                    @endif
                                                </div>
                                                <p class="text-[var(--to-ink-muted)] text-[11px] truncate">{{ $landlord->email }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Contact & Joined Date (merged cleanly) -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <p class="font-semibold text-[var(--to-deepest)]">{{ $landlord->phone_number ?? 'Not Provided' }}</p>
                                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5">Joined {{ $landlord->created_at->format('d M Y') }}</p>
                                    </td>

                                    <!-- Status & Identity (clean, non-cluttered) -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="space-y-1">
                                            <div class="inline-flex items-center gap-1.5 text-xs font-bold {{ $landlord->isSuspended() ? 'text-rose-700' : 'text-emerald-700' }}"
                                                title="{{ $landlord->isSuspended() ? $landlord->suspension_reason : 'Account Active' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $landlord->isSuspended() ? 'bg-rose-500' : 'bg-emerald-500' }}"></span>
                                                <span>{{ $landlord->isSuspended() ? 'Suspended' : 'Active' }}</span>
                                            </div>
                                            <div>
                                                @if($isPendingManual)
                                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                                        e-KYC Pending
                                                    </span>
                                                @elseif($landlord->is_identity_verified)
                                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-[var(--to-ice)] text-[var(--to-deepest)]">
                                                        e-KYC Verified
                                                    </span>
                                                @else
                                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600">
                                                        Unverified
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Listings (clean typography, no redundant pills) -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <p class="font-bold text-[var(--to-deepest)]">{{ $verifiedCount }} <span class="font-normal text-[var(--to-ink-muted)]">verified</span></p>
                                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5">
                                            {{ $totalProps }} total{{ $pendingCount > 0 ? " · {$pendingCount} pending" : '' }}
                                        </p>
                                    </td>

                                    <!-- Actions (calm visual hierarchy) -->
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            @if($isPendingManual)
                                                <button type="button"
                                                    onclick='openProtectedKycModal(@json($kycPayload))'
                                                    class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs cursor-pointer transition-colors">
                                                    Review e-KYC
                                                </button>
                                            @endif

                                            <button type="button"
                                                @click="activeLandlord = {{ json_encode($landlord) }}; activeProps = {{ json_encode($landlord->properties) }}; landlordModal = true"
                                                class="px-3 py-1.5 rounded-lg border border-[var(--to-border-strong)] bg-white hover:bg-[var(--to-surface-tint)] text-[var(--to-deepest)] font-semibold text-xs cursor-pointer transition-colors">
                                                Listings
                                            </button>

                                            <a href="{{ route('chat.start', $landlord->id) }}" title="Message landlord"
                                                class="p-1.5 rounded-lg border border-[var(--to-border-strong)] bg-white hover:bg-[var(--to-ice)] text-[var(--to-deep)] transition-colors inline-flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                            </a>

                                            @if($landlord->isSuspended())
                                                <form id="reinstate-form-{{ $landlord->id }}" method="POST" action="{{ route('admin.landlords.reinstate', $landlord->id) }}" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="reason" value="Administrative compliance review passed.">
                                                    <button type="button"
                                                        onclick="openConfirmDialog({
                                                            title: 'Reinstate Landlord Account',
                                                            message: 'Restore full portal access and visibility for {{ addslashes($landlord->name) }}?',
                                                            confirmText: 'Reinstate Account',
                                                            tone: 'emerald',
                                                            onConfirm: () => document.getElementById('reinstate-form-{{ $landlord->id }}').submit()
                                                        })"
                                                        class="px-2.5 py-1.5 rounded-lg text-emerald-700 hover:bg-emerald-50 font-bold text-xs cursor-pointer transition-colors">
                                                        Reinstate
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" @click="suspendLandlordId = {{ $landlord->id }}; suspendModal = true"
                                                    class="px-2.5 py-1.5 rounded-lg text-rose-700 hover:bg-rose-50 font-bold text-xs cursor-pointer transition-colors">
                                                    Suspend
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center text-[var(--to-ink-muted)]">
                                        No registered landlords found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($landlords->hasPages())
                    <div class="p-4 border-t border-[var(--to-border)]">
                        {{ $landlords->links() }}
                    </div>
                @endif
            </section>

        </div>

        <!-- Landlord Properties Portfolio Modal (Signature Claymorphism + Top Wash) -->
        <div x-show="landlordModal" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[75] flex items-center justify-center bg-[#062C30]/55 backdrop-blur-md p-4">
            <div @click.away="landlordModal = false"
                x-show="landlordModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative rounded-[1.75rem] max-w-lg w-full overflow-hidden shadow-2xl max-h-[85vh] flex flex-col">
                <!-- Teal Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(15, 163, 168, 0.14) 0%, rgba(15, 163, 168, 0.04) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="landlordModal = false" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative px-7 pt-7 pb-6 space-y-4 overflow-y-auto">
                    <div class="flex items-center gap-3.5 pr-8">
                        <div class="w-11 h-11 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deep)] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold tracking-tight text-[var(--to-ink)]">Landlord Profile &amp; Listings</h3>
                            <p class="text-xs text-[var(--to-ink-muted)]">Registered owner details and property portfolio</p>
                        </div>
                    </div>

                    <div class="skeuo-well rounded-2xl p-4">
                        <h4 class="text-sm font-extrabold text-[var(--to-deepest)]" x-text="activeLandlord.name"></h4>
                        <div class="text-xs text-[var(--to-ink-secondary)] mt-1.5 flex flex-wrap items-center gap-3">
                            <span x-text="activeLandlord.phone_number || 'N/A'"></span>
                            <span>&middot;</span>
                            <span x-text="activeLandlord.email"></span>
                        </div>
                    </div>

                    <div>
                        <h5 class="text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)] mb-2">Properties Listed Under This Owner</h5>
                        <div class="space-y-2">
                            <template x-for="p in activeProps" :key="p.id">
                                <div class="p-3.5 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl flex items-center justify-between text-xs">
                                    <div>
                                        <p class="font-bold text-[var(--to-deepest)]" x-text="p.title"></p>
                                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5"
                                            x-text="'RM ' + p.monthly_rent + '/mo · ' + p.room_count + ' Bedrooms'"></p>
                                    </div>
                                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800': p.status === 'verified',
                                            'bg-amber-100 text-amber-800': p.status === 'pending',
                                            'bg-rose-100 text-rose-800': p.status === 'rejected'
                                        }"
                                        x-text="p.status"></span>
                                </div>
                            </template>
                            <template x-if="activeProps.length === 0">
                                <p class="text-xs text-[var(--to-ink-muted)] text-center py-4">No properties listed yet.</p>
                            </template>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="button" @click="landlordModal = false"
                            class="btn-clay-soft px-6 py-2.5 rounded-xl text-[var(--to-ink-secondary)] font-bold text-xs cursor-pointer">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suspend Landlord Modal (Signature Claymorphism + Rose Top Wash) -->
        <div x-show="suspendModal" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[75] flex items-center justify-center bg-[#062C30]/55 backdrop-blur-md p-4">
            <div @click.away="suspendModal = false"
                x-show="suspendModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative rounded-[1.75rem] max-w-[420px] w-full overflow-hidden shadow-2xl max-h-[90vh] overflow-y-auto">
                <!-- Rose Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(244, 63, 94, 0.14) 0%, rgba(244, 63, 94, 0.04) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="suspendModal = false" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative px-7 pt-8 pb-7">
                    <!-- Centered Tinted Squircle Icon Badge -->
                    <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-600 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                    </div>

                    <div class="text-center">
                        <h3 class="text-lg font-extrabold tracking-tight text-[var(--to-ink)]">Suspend Landlord Account</h3>
                        <p class="mt-2 text-[13px] text-[var(--to-ink-secondary)] leading-relaxed">
                            Suspending this account immediately hides all verified listings from students and blocks portal access.
                        </p>
                    </div>

                    <form :action="'/urhp/landlords/' + suspendLandlordId + '/suspend'" method="POST" class="mt-5 space-y-5">
                        @csrf
                        <div class="text-left">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)] mb-1.5">
                                Reason for Suspension <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="reason" rows="3" required placeholder="Specify administrative reason..."
                                class="skeuo-well w-full text-xs rounded-2xl text-[var(--to-deepest)] placeholder:text-[var(--to-ink-muted)]/80 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 p-3.5 leading-relaxed"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <button type="button" @click="suspendModal = false"
                                class="btn-clay-soft py-2.5 px-4 rounded-xl text-[var(--to-ink-secondary)] font-bold text-xs cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit" class="btn-clay-rose py-2.5 px-4 rounded-xl font-bold text-xs cursor-pointer">
                                Confirm Suspension
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Protected Manual e-KYC Review Modal (Hold-to-View Watermarked Canvas) -->
        <div id="kyc-review-modal" class="kyc-protected-zone hidden fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/80 backdrop-blur-sm p-4 select-none"
            oncontextmenu="return false;" ondragstart="return false;">
            <div class="card-clay rounded-3xl max-w-2xl w-full p-5 shadow-2xl space-y-3.5 max-h-[94vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-2.5">
                    <div>
                        <h3 class="text-sm font-extrabold text-[var(--to-deepest)]">Manual e-KYC Inspection</h3>
                        <p class="text-[11px] text-[var(--to-ink-muted)]">Hold-to-view watermarked canvas &middot; Photos are permanently deleted after decision</p>
                    </div>
                    <button type="button" onclick="closeProtectedKycModal()"
                        class="w-8 h-8 rounded-lg hover:bg-[var(--to-well)] text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center text-lg font-bold cursor-pointer">&times;</button>
                </div>

                <!-- Landlord Metadata Bar (Clean 2-Column: Name & AI/OCR Context only) -->
                <div class="skeuo-well rounded-2xl p-3 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-[var(--to-ink-muted)]">Registered Name</span>
                        <p id="kyc-meta-name" class="font-extrabold text-[var(--to-deepest)]">-</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-[var(--to-ink-muted)]">AI Score / OCR Info</span>
                        <p id="kyc-meta-ai" class="font-semibold text-[var(--to-deep)]">-</p>
                    </div>
                </div>

                <!-- Evidence Switcher Tabs -->
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="skeuo-well p-1 rounded-xl inline-flex gap-1 text-xs font-bold">
                        <button type="button" id="kyc-tab-holding" onclick="loadProtectedEvidence('holding')"
                            class="px-3.5 py-1.5 rounded-lg bg-white text-[var(--to-deepest)] shadow-xs cursor-pointer">
                            Selfie Holding MyKad
                        </button>
                        <button type="button" id="kyc-tab-mykad" onclick="loadProtectedEvidence('mykad')"
                            class="hidden px-3.5 py-1.5 rounded-lg text-[var(--to-ink-muted)] hover:text-[var(--to-ink)] cursor-pointer">
                            MyKad Close-Up
                        </button>
                    </div>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)]">
                        View-Only &middot; Watermarked
                    </span>
                </div>

                <!-- Hold-to-Inspect Protected Canvas Container (Hidden by default!) -->
                <div class="relative rounded-2xl overflow-hidden bg-[#062C30] border border-[var(--to-border-strong)] min-h-[250px] flex items-center justify-center">
                    <canvas id="kyc-protected-canvas" class="max-w-full max-h-[300px] object-contain pointer-events-none select-none opacity-0 transition-opacity duration-75"></canvas>

                    <div id="kyc-loading-overlay" class="absolute inset-0 bg-[#062C30]/95 flex items-center justify-center text-xs font-bold text-white z-20">
                        Preparing watermarked evidence...
                    </div>

                    <!-- Default Privacy Curtain (Covers canvas unless Admin is actively holding the button) -->
                    <div id="kyc-privacy-shield" class="absolute inset-0 bg-[#062C30] flex flex-col items-center justify-center p-6 text-center space-y-2 z-10">
                        <svg class="w-9 h-9 text-[var(--to-bright)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <p class="text-sm font-extrabold text-white">Protected View Hidden</p>
                        <p id="kyc-shield-reason" class="text-xs text-[var(--to-ice)]/80 max-w-xs">
                            Press and hold the button below to inspect. Releasing or pressing any shortcut key hides the image immediately.
                        </p>
                    </div>
                </div>

                <!-- Hold-to-View Control Button -->
                <button type="button" id="btn-hold-to-view"
                    onpointerdown="revealProtectedCanvas()"
                    onpointerup="hideProtectedCanvas()"
                    onpointerleave="hideProtectedCanvas()"
                    onpointercancel="hideProtectedCanvas()"
                    class="w-full py-2.5 rounded-2xl bg-[var(--to-deepest)] hover:bg-[var(--to-deep)] active:scale-[0.99] text-white font-bold text-xs cursor-pointer select-none transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-[var(--to-bright)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>Press &amp; Hold to Inspect Photo</span>
                </button>

                <!-- Decision Forms (Both Auto-Delete Images on Submit) -->
                <div class="pt-2.5 border-t border-[var(--to-border)]">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
                        <form id="kyc-reject-form" method="POST" action="" class="flex-1 flex items-center gap-2">
                            @csrf
                            <input type="text" name="reason" placeholder="Optional rejection reason..."
                                class="flex-1 text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] px-3 py-2 text-[var(--to-deepest)]">
                            <button type="button"
                                onclick="openConfirmDialog({
                                    title: 'Reject Identity Verification',
                                    message: 'This will reject the manual e-KYC submission and permanently delete all verification photos.',
                                    confirmText: 'Confirm Reject',
                                    tone: 'rose',
                                    onConfirm: () => document.getElementById('kyc-reject-form').submit()
                                })"
                                class="btn-clay-rose px-5 py-2.5 rounded-xl font-bold text-xs cursor-pointer whitespace-nowrap">
                                Reject
                            </button>
                        </form>

                        <form id="kyc-approve-form" method="POST" action="">
                            @csrf
                            <button type="button"
                                onclick="openConfirmDialog({
                                    title: 'Approve Landlord Identity',
                                    message: 'Mark this landlord as verified, unlock listing privileges, and permanently delete the verification photos.',
                                    confirmText: 'Confirm Approval',
                                    tone: 'emerald',
                                    onConfirm: () => document.getElementById('kyc-approve-form').submit()
                                })"
                                class="btn-clay-emerald w-full sm:w-auto px-5 py-2.5 rounded-xl font-bold text-xs cursor-pointer whitespace-nowrap">
                                Approve
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        const ADMIN_WATERMARK_ID = @json(auth()->user()->email ?? 'ADMIN');
        let activeKycLandlord = null;
        let kycModalOpen = false;
        let kycImageLoaded = false;

        function openProtectedKycModal(landlord) {
            activeKycLandlord = landlord;
            kycModalOpen = true;
            kycImageLoaded = false;

            document.getElementById('kyc-meta-name').innerText = landlord.name || '-';
            const scoreText = landlord.identity_score !== null && landlord.identity_score !== undefined
                ? `AI Score: ${Number(landlord.identity_score).toFixed(1)}%`
                : 'AI Score: N/A';
            const ocrText = landlord.mykad_number ? ` · IC: ${landlord.mykad_number}` : '';
            document.getElementById('kyc-meta-ai').innerText = scoreText + ocrText;

            document.getElementById('kyc-approve-form').action = `/urhp/landlords/${landlord.id}/kyc-approve`;
            document.getElementById('kyc-reject-form').action = `/urhp/landlords/${landlord.id}/kyc-reject`;

            const mykadTab = document.getElementById('kyc-tab-mykad');
            if (mykadTab) mykadTab.classList.toggle('hidden', !landlord.has_mykad);

            hideProtectedCanvas('Press and hold the button below to inspect. Releasing or pressing any shortcut key hides the image immediately.');
            document.getElementById('kyc-review-modal').classList.remove('hidden');

            loadProtectedEvidence('holding');
        }

        function closeProtectedKycModal() {
            kycModalOpen = false;
            kycImageLoaded = false;
            activeKycLandlord = null;
            hideProtectedCanvas();
            const canvas = document.getElementById('kyc-protected-canvas');
            if (canvas) {
                canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
            }
            document.getElementById('kyc-review-modal').classList.add('hidden');
        }

        function revealProtectedCanvas() {
            if (!kycModalOpen || !kycImageLoaded) return;
            document.getElementById('kyc-privacy-shield').classList.add('hidden');
            document.getElementById('kyc-protected-canvas').classList.remove('opacity-0');
        }

        function hideProtectedCanvas(reason) {
            const canvas = document.getElementById('kyc-protected-canvas');
            const shield = document.getElementById('kyc-privacy-shield');
            const text = document.getElementById('kyc-shield-reason');
            if (canvas) canvas.classList.add('opacity-0');
            if (shield) shield.classList.remove('hidden');
            if (text && reason) text.innerText = reason;
        }

        async function loadProtectedEvidence(type) {
            if (!activeKycLandlord) return;
            kycImageLoaded = false;
            hideProtectedCanvas('Press and hold the button below to inspect. Releasing or pressing any shortcut key hides the image immediately.');

            const tabHolding = document.getElementById('kyc-tab-holding');
            const tabMykad = document.getElementById('kyc-tab-mykad');
            if (type === 'holding') {
                tabHolding.className = 'px-3.5 py-1.5 rounded-lg bg-white text-[var(--to-deepest)] shadow-xs cursor-pointer';
                if (tabMykad && !tabMykad.classList.contains('hidden')) {
                    tabMykad.className = 'px-3.5 py-1.5 rounded-lg text-[var(--to-ink-muted)] hover:text-[var(--to-ink)] cursor-pointer';
                }
            } else {
                tabHolding.className = 'px-3.5 py-1.5 rounded-lg text-[var(--to-ink-muted)] hover:text-[var(--to-ink)] cursor-pointer';
                if (tabMykad) tabMykad.className = 'px-3.5 py-1.5 rounded-lg bg-white text-[var(--to-deepest)] shadow-xs cursor-pointer';
            }

            const loading = document.getElementById('kyc-loading-overlay');
            loading.innerText = 'Preparing watermarked evidence...';
            loading.classList.remove('hidden');

            try {
                const response = await fetch(`/urhp/landlords/${activeKycLandlord.id}/kyc-evidence/${type}`, {
                    credentials: 'same-origin',
                    cache: 'no-store'
                });
                if (!response.ok) {
                    throw new Error('Evidence not available or already purged.');
                }

                const blob = await response.blob();
                const objectUrl = URL.createObjectURL(blob);
                const img = new Image();
                img.onload = () => {
                    const canvas = document.getElementById('kyc-protected-canvas');
                    const maxW = 760;
                    const scale = img.width > maxW ? (maxW / img.width) : 1;
                    canvas.width = Math.round(img.width * scale);
                    canvas.height = Math.round(img.height * scale);

                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                    // Stamp traceable diagonal anti-leak watermark directly onto canvas pixels
                    const stamp = `CONFIDENTIAL · ADMIN REVIEW ONLY · ${ADMIN_WATERMARK_ID} · ${new Date().toLocaleString()}`;
                    ctx.save();
                    ctx.globalAlpha = 0.28;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.strokeStyle = '#062C30';
                    ctx.lineWidth = 2;
                    ctx.font = 'bold 14px sans-serif';
                    ctx.translate(canvas.width / 2, canvas.height / 2);
                    ctx.rotate(-Math.PI / 6);
                    for (let y = -canvas.height; y <= canvas.height; y += 68) {
                        ctx.strokeText(stamp, -canvas.width * 0.7, y);
                        ctx.fillText(stamp, -canvas.width * 0.7, y);
                    }
                    ctx.restore();

                    URL.revokeObjectURL(objectUrl);
                    kycImageLoaded = true;
                    loading.classList.add('hidden');
                };
                img.onerror = () => {
                    URL.revokeObjectURL(objectUrl);
                    loading.innerText = 'Unable to render evidence image.';
                };
                img.src = objectUrl;
            } catch (err) {
                loading.innerText = err.message;
            }
        }

        // Immediately hide canvas if ANY modifier/shortcut key is pressed (beats Win+Shift+S before it completes!)
        window.addEventListener('keydown', (e) => {
            if (!kycModalOpen) return;
            const key = (e.key || '').toLowerCase();
            if (['meta', 'os', 'shift', 'control', 'alt', 'printscreen', 'f12'].includes(key) || e.metaKey || e.ctrlKey || e.altKey) {
                hideProtectedCanvas('Shortcut or capture key detected. Photo hidden immediately.');
                if (key === 'printscreen' || (e.ctrlKey && ['s', 'p', 'u'].includes(key))) {
                    e.preventDefault();
                }
            }
        }, true);

        window.addEventListener('blur', () => {
            if (kycModalOpen) hideProtectedCanvas('Window focus lost. Photo hidden immediately.');
        });

        document.addEventListener('visibilitychange', () => {
            if (kycModalOpen && document.hidden) hideProtectedCanvas('Tab switched. Photo hidden immediately.');
        });
    </script>
</x-app-layout>
