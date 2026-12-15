<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 animate-enter">

            <!-- Breadcrumb Navigation -->
            <div class="flex items-center gap-2 text-xs font-semibold text-[var(--to-ink-muted)]">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--to-deep)] transition">Admin Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.landlord-reports.index') }}" class="hover:text-[var(--to-deep)] transition">Landlord Reports</a>
                <span>/</span>
                <span class="text-[var(--to-deepest)] font-bold">Report Audit</span>
            </div>

            <!-- Main Audit Card -->
            <section class="card-clay rounded-3xl p-6 sm:p-7 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-[var(--to-border)]">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs font-mono px-2.5 py-0.5 rounded-full bg-[var(--to-well)] border border-[var(--to-border)] text-[var(--to-deep)] font-bold">{{ $report->reference }}</span>
                            @if($report->status === 'submitted')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">Submitted</span>
                            @elseif($report->status === 'under_review')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200">Under Review</span>
                            @elseif($report->status === 'resolved')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Resolved</span>
                            @elseif($report->status === 'dismissed')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-secondary)] border border-[var(--to-border)]">Dismissed</span>
                            @endif
                        </div>
                        <h1 class="text-2xl font-extrabold text-[var(--to-deepest)] tracking-tight">{{ ucwords(str_replace('_', ' ', $report->category)) }}</h1>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-1">Lodged on {{ $report->submitted_at ? $report->submitted_at->format('d F Y, h:i A') : '-' }}</p>
                    </div>

                    <!-- Target Landlord Profile Summary -->
                    @if($report->landlord)
                        <div class="sm:text-right">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block font-bold">Target Landlord</span>
                            <span class="text-sm font-extrabold text-[var(--to-deepest)]">{{ $report->landlord->name }}</span>
                            <span class="text-xs text-[var(--to-ink-muted)] block">{{ $report->landlord->email }}</span>
                            <span class="inline-block mt-1.5 text-xs font-bold px-2.5 py-0.5 rounded-full {{ $report->landlord->isSuspended() ? 'bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-100 text-emerald-700 border border-emerald-200' }}">
                                {{ ucfirst($report->landlord->status) }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Reporter and Property Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="skeuo-well p-4 rounded-2xl">
                        <span class="text-[11px] text-[var(--to-ink-muted)] font-bold">Reporting Student</span>
                        <p class="font-bold text-[var(--to-deepest)] mt-1">{{ $report->reporter->name ?? 'Unknown Student' }}</p>
                        <p class="text-xs text-[var(--to-ink-secondary)]">{{ $report->reporter->email ?? '' }}</p>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Student ID: {{ $report->reporter->student_id ?? 'N/A' }}</p>
                    </div>
                    <div class="skeuo-well p-4 rounded-2xl">
                        <span class="text-[11px] text-[var(--to-ink-muted)] font-bold">Associated Property</span>
                        <p class="font-bold text-[var(--to-deepest)] mt-1">{{ $report->property->title ?? 'General Landlord Complaint' }}</p>
                        @if($report->property)
                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">{{ $report->property->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Incident Description -->
                <div>
                    <h3 class="text-xs font-bold text-[var(--to-ink-muted)] mb-2">Student Incident Statement</h3>
                    <div class="skeuo-well p-4 rounded-2xl text-sm text-[var(--to-deepest)] leading-relaxed whitespace-pre-line">
                        {{ $report->incident_description }}
                    </div>
                </div>

                <!-- Supporting Evidence -->
                <div>
                    <h3 class="text-xs font-bold text-[var(--to-ink-muted)] mb-2">Confidential Supporting Evidence</h3>
                    @if($report->evidence->isEmpty())
                        <p class="text-xs text-[var(--to-ink-muted)] italic p-4 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl">No evidence files attached by reporting student.</p>
                    @else
                        <div class="space-y-2.5">
                            @foreach($report->evidence as $file)
                                <div class="flex items-center justify-between p-4 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl text-sm gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deep)] flex items-center justify-center font-extrabold text-xs uppercase shrink-0">
                                            {{ pathinfo($file->original_name, PATHINFO_EXTENSION) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[var(--to-deepest)] text-xs truncate">{{ $file->original_name }}</p>
                                            <p class="text-[11px] text-[var(--to-ink-muted)]">{{ number_format($file->size_bytes / 1024, 1) }} KB &bull; SHA256: {{ substr($file->sha256, 0, 12) }}...</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('landlord-reports.evidence.download', $file) }}"
                                        onclick="event.preventDefault(); window.openMediaModal(this.href, {{ json_encode($file->original_name) }})"
                                        class="btn-clay-soft px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deepest)] shrink-0 cursor-pointer">
                                        View Evidence
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Administrative Decision & Status Form -->
                <div class="pt-6 border-t border-[var(--to-border)] space-y-4">
                    <h3 class="text-sm font-extrabold text-[var(--to-deepest)]">URHP Administrative Moderation Action</h3>

                    @if ($report->auditLogs->isNotEmpty())
                        <details class="mb-4 text-sm">
                            <summary>Review history</summary>
                            @foreach ($report->auditLogs->sortByDesc('id') as $entry)
                                <p class="my-2 break-words">{{ $entry->created_at }} · {{ $entry->admin?->name }} · {{ $entry->reason }}</p>
                            @endforeach
                        </details>
                    @endif
                    <form action="{{ route('admin.landlord-reports.status', $report) }}" method="POST" class="skeuo-well space-y-4 p-5 rounded-2xl">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-[var(--to-deepest)] mb-1.5">Investigation Status</label>
                                <select name="status" class="w-full appearance-none text-xs rounded-xl border border-[var(--to-border-strong)] bg-white text-[var(--to-deepest)] py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                                    <option value="submitted" {{ $report->status === 'submitted' ? 'selected' : '' }}>Submitted (Pending Review)</option>
                                    <option value="under_review" {{ $report->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Dismissed (Unsubstantiated)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[var(--to-deepest)] mb-1.5">Resolution Outcome Action</label>
                                <select name="resolution_action" class="w-full appearance-none text-xs rounded-xl border border-[var(--to-border-strong)] bg-white text-[var(--to-deepest)] py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                                    <option value="">-- Select Action Outcome --</option>
                                    <option value="no_action" {{ $report->resolution_action === 'no_action' ? 'selected' : '' }}>No Action Required</option>
                                    <option value="warning_issued" {{ $report->resolution_action === 'warning_issued' ? 'selected' : '' }}>Formal Warning Issued</option>
                                    <option value="dispute_mediated" {{ $report->resolution_action === 'dispute_mediated' ? 'selected' : '' }}>Dispute Mediated</option>
                                    <option value="landlord_suspended" {{ $report->resolution_action === 'landlord_suspended' ? 'selected' : '' }}>Landlord Suspended (Disciplinary)</option>
                                    <option value="unsubstantiated" {{ $report->resolution_action === 'unsubstantiated' ? 'selected' : '' }}>Unsubstantiated / Dismissed</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[var(--to-deepest)] mb-1.5">Administrative Notes &amp; Justification</label>
                            <textarea name="resolution_reason" rows="3" placeholder="Provide administrative findings and notes on action taken..." class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-white text-[var(--to-deepest)] focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)] p-3">{{ old('resolution_reason', $report->resolution_reason) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end pt-2">
                            <button type="submit" class="btn-clay-primary px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                                Save Report Decision
                            </button>
                        </div>
                    </form>

                    @if($report->landlord && !$report->landlord->isSuspended())
                        <div class="mt-4 p-4 bg-rose-50 border border-rose-200 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h4 class="text-xs font-extrabold text-rose-900">Enforce Platform Disciplinary Action</h4>
                                <p class="text-[11px] text-rose-700 mt-0.5">Suspend this landlord account immediately pursuant to this complaint.</p>
                            </div>
                            <form action="{{ route('admin.landlords.suspend', $report->landlord->id) }}" method="POST"
                                data-confirm="Suspend this landlord account immediately? This will hide all their property listings."
                                data-confirm-title="Suspend Landlord Account"
                                data-confirm-text="Confirm Suspension"
                                data-confirm-tone="rose">
                                @csrf
                                <input type="hidden" name="report_id" value="{{ $report->id }}">
                                <input type="hidden" name="reason" value="Suspended pursuant to student incident report {{ $report->reference }} ({{ ucwords(str_replace('_', ' ', $report->category)) }})">
                                <button type="submit" class="btn-clay-rose px-4 py-2.5 rounded-xl text-xs font-bold cursor-pointer whitespace-nowrap">
                                    Suspend Landlord &rarr;
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
