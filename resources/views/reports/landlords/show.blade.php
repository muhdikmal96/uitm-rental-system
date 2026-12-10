<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-xs text-[var(--to-ink-muted)] font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--to-deep)] transition-colors">Dashboard</a>
                <span class="text-[var(--to-border-strong)]">/</span>
                <a href="{{ route('landlord-reports.index') }}" class="hover:text-[var(--to-deep)] transition-colors">Landlord Reports</a>
                <span class="text-[var(--to-border-strong)]">/</span>
                <span class="text-[var(--to-ink)] font-bold">Report Details</span>
            </nav>

            <!-- Main Status Card -->
            <section class="card-clay animate-enter p-6 sm:p-7 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-[var(--to-border)]">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                            <span class="text-xs font-mono px-2.5 py-0.5 rounded-lg bg-[var(--to-well)] text-[var(--to-deepest)] border border-[var(--to-border)] font-bold tabular-nums">{{ $report->reference }}</span>
                            @if($report->status === 'submitted')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">Submitted</span>
                            @elseif($report->status === 'under_review')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)]">Under Review</span>
                            @elseif($report->status === 'resolved')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-900 border border-emerald-200">Resolved</span>
                            @elseif($report->status === 'dismissed')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)]">Dismissed</span>
                            @endif
                        </div>
                        <h1 class="text-xl font-extrabold text-[var(--to-ink)]">{{ ucwords(str_replace('_', ' ', $report->category)) }}</h1>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 tabular-nums">Submitted on {{ $report->submitted_at ? $report->submitted_at->format('d F Y, h:i A') : '-' }}</p>
                    </div>
                </div>

                <!-- Incident Information (Recessed Skeuo Well) -->
                <div class="skeuo-well grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-[var(--to-border)] rounded-2xl text-sm">
                    <div class="p-4">
                        <span class="text-xs text-[var(--to-ink-muted)] font-semibold block">Reported Landlord</span>
                        <p class="font-bold text-[var(--to-ink)] mt-0.5">{{ $report->landlord->name ?? 'Unknown' }}</p>
                        <p class="text-xs text-[var(--to-ink-muted)]">{{ $report->landlord->email ?? '' }}</p>
                    </div>
                    <div class="p-4">
                        <span class="text-xs text-[var(--to-ink-muted)] font-semibold block">Related Property</span>
                        <p class="font-bold text-[var(--to-ink)] mt-0.5">{{ $report->property->title ?? 'None specified' }}</p>
                        @if($report->property)
                            <p class="text-xs text-[var(--to-ink-muted)]">{{ $report->property->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h2 class="text-sm font-extrabold text-[var(--to-ink)] mb-2">Incident Statement</h2>
                    <div class="skeuo-well p-4 rounded-2xl text-sm text-[var(--to-ink-secondary)] leading-relaxed whitespace-pre-line">
                        {{ $report->incident_description }}
                    </div>
                </div>

                <!-- Supporting Evidence -->
                <div>
                    <h2 class="text-sm font-extrabold text-[var(--to-ink)] mb-2">Attached Supporting Evidence</h2>
                    @if($report->evidence->isEmpty())
                        <p class="text-xs text-[var(--to-ink-muted)]">No supporting evidence documents were attached.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($report->evidence as $file)
                                <div class="flex items-center justify-between gap-3 p-3.5 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-xl text-sm">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <svg class="w-4 h-4 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                        <span class="font-semibold text-[var(--to-ink)] truncate">{{ $file->original_name }}</span>
                                        <span class="text-xs text-[var(--to-ink-muted)] shrink-0 tabular-nums">({{ number_format($file->size_bytes / 1024, 1) }} KB)</span>
                                    </div>
                                    <a href="{{ route('landlord-reports.evidence.download', $file) }}"
                                        onclick="event.preventDefault(); window.openMediaModal(this.href, {{ json_encode($file->original_name) }})"
                                        class="btn-clay-soft px-3 py-1.5 text-xs font-bold rounded-lg shrink-0 cursor-pointer">
                                        View Evidence
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Status Timeline -->
                <div>
                    <h2 class="text-sm font-extrabold text-[var(--to-ink)] mb-2">Investigation Timeline</h2>
                    <div class="skeuo-well grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[var(--to-border)] rounded-2xl text-xs">
                        <div class="p-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800 block">1. Submitted</span>
                            <p class="font-semibold text-[var(--to-ink)] mt-1 tabular-nums">
                                {{ $report->submitted_at ? $report->submitted_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') : '-' }}
                            </p>
                        </div>
                        <div class="p-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider {{ $report->reviewed_at ? 'text-[var(--to-deep)]' : 'text-[var(--to-ink-muted)]' }} block">2. Under Review</span>
                            <p class="font-semibold {{ $report->reviewed_at ? 'text-[var(--to-ink)]' : 'text-[var(--to-ink-muted)]' }} mt-1 tabular-nums">
                                {{ $report->reviewed_at ? $report->reviewed_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') : 'Pending review' }}
                            </p>
                        </div>
                        <div class="p-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider {{ $report->resolved_at ? ($report->status === 'dismissed' ? 'text-[var(--to-ink-secondary)]' : 'text-emerald-700') : 'text-[var(--to-ink-muted)]' }} block">
                                3. {{ $report->status === 'dismissed' ? 'Dismissed' : 'Resolved' }}
                            </span>
                            <p class="font-semibold {{ $report->resolved_at ? 'text-[var(--to-ink)]' : 'text-[var(--to-ink-muted)]' }} mt-1 tabular-nums">
                                {{ $report->resolved_at ? $report->resolved_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') : 'Pending conclusion' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Resolution details if resolved/dismissed -->
                @if($report->resolution_reason || $report->resolution_action || $report->resolved_at)
                    <div class="p-4 bg-[var(--to-ice)]/65 border border-[var(--to-border-strong)] border-l-4 border-l-[var(--to-primary)] rounded-2xl space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-[var(--to-deepest)]">Administrative Feedback</span>
                            @if($report->resolution_action)
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white border border-[var(--to-border-strong)] text-[var(--to-deepest)]">
                                    {{ ucwords(str_replace('_', ' ', $report->resolution_action)) }}
                                </span>
                            @endif
                        </div>
                        @if($report->resolution_reason)
                            <p class="text-sm text-[var(--to-ink)]">{{ $report->resolution_reason }}</p>
                        @endif
                        @if($report->resolved_at)
                            <p class="text-xs text-[var(--to-ink-muted)] tabular-nums">Concluded on {{ $report->resolved_at->setTimezone('Asia/Kuala_Lumpur')->format('d/m/Y h:i A') }}</p>
                        @endif
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
