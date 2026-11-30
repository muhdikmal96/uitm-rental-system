<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('landlord-reports.index') }}" class="hover:text-slate-800 transition">My Reports</a>
                <span>/</span>
                <span class="text-slate-900 font-medium">Report Details</span>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Main Status Card -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ $report->reference }}</span>
                            @if($report->status === 'submitted')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Submitted</span>
                            @elseif($report->status === 'under_review')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Under Review</span>
                            @elseif($report->status === 'resolved')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Resolved</span>
                            @elseif($report->status === 'dismissed')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">Dismissed</span>
                            @endif
                        </div>
                        <h1 class="text-xl font-bold text-slate-900">{{ ucwords(str_replace('_', ' ', $report->category)) }}</h1>
                        <p class="text-xs text-slate-500">Submitted on {{ $report->submitted_at ? $report->submitted_at->format('d F Y, h:i A') : '-' }}</p>
                    </div>
                </div>

                <!-- Incident Information -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <span class="text-xs text-slate-400 uppercase font-semibold">Reported Landlord</span>
                        <p class="font-medium text-slate-900 mt-0.5">{{ $report->landlord->name ?? 'Unknown' }}</p>
                        <p class="text-xs text-slate-500">{{ $report->landlord->email ?? '' }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <span class="text-xs text-slate-400 uppercase font-semibold">Related Property</span>
                        <p class="font-medium text-slate-900 mt-0.5">{{ $report->property->title ?? 'None specified' }}</p>
                        @if($report->property)
                            <p class="text-xs text-slate-500">{{ $report->property->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">Incident Statement</h3>
                    <div class="p-4 bg-slate-50 rounded-lg text-sm text-slate-800 leading-relaxed whitespace-pre-line border border-slate-100">
                        {{ $report->incident_description }}
                    </div>
                </div>

                <!-- Supporting Evidence -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">Attached Supporting Evidence</h3>
                    @if($report->evidence->isEmpty())
                        <p class="text-xs text-slate-500 italic">No supporting evidence documents were attached.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($report->evidence as $file)
                                <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-200 rounded-lg text-sm">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        <span class="font-medium text-slate-800">{{ $file->original_name }}</span>
                                        <span class="text-xs text-slate-400">({{ number_format($file->size_bytes / 1024, 1) }} KB)</span>
                                    </div>
                                    <a href="{{ route('landlord-reports.evidence.download', $file) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                        Download
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Resolution details if resolved/dismissed -->
                @if($report->resolution_reason)
                    <div class="p-4 bg-slate-50 border-l-4 border-slate-400 rounded-r-lg space-y-1">
                        <span class="text-xs font-bold text-slate-700 uppercase">Administrative Feedback</span>
                        <p class="text-sm text-slate-800">{{ $report->resolution_reason }}</p>
                        @if($report->resolved_at)
                            <p class="text-xs text-slate-500">Concluded on {{ $report->resolved_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
