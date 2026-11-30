<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">

            <!-- Breadcrumb Navigation -->
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-800 transition">Admin Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.landlord-reports.index') }}" class="hover:text-slate-800 transition">Landlord Reports</a>
                <span>/</span>
                <span class="text-slate-900 font-medium">Report Audit</span>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Main Audit Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ $report->reference }}</span>
                            @if($report->status === 'submitted')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Submitted</span>
                            @elseif($report->status === 'under_review')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Under Review</span>
                            @elseif($report->status === 'resolved')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Resolved</span>
                            @elseif($report->status === 'dismissed')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800">Dismissed</span>
                            @endif
                        </div>
                        <h1 class="text-xl font-black text-slate-900">{{ ucwords(str_replace('_', ' ', $report->category)) }}</h1>
                        <p class="text-xs text-slate-500">Lodged on {{ $report->submitted_at ? $report->submitted_at->format('d F Y, h:i A') : '-' }}</p>
                    </div>

                    <!-- Target Landlord Profile Link -->
                    @if($report->landlord)
                        <div class="text-right">
                            <span class="text-xs text-slate-400 block font-semibold uppercase">Target Landlord</span>
                            <span class="text-sm font-bold text-slate-900">{{ $report->landlord->name }}</span>
                            <span class="text-xs text-slate-500 block">{{ $report->landlord->email }}</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $report->landlord->isSuspended() ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ ucfirst($report->landlord->status) }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Reporter and Property Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-xs text-slate-400 uppercase font-bold tracking-wider">Reporting Student</span>
                        <p class="font-bold text-slate-900 mt-1">{{ $report->reporter->name ?? 'Unknown Student' }}</p>
                        <p class="text-xs text-slate-600">{{ $report->reporter->email ?? '' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Student ID: {{ $report->reporter->student_id ?? 'N/A' }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-xs text-slate-400 uppercase font-bold tracking-wider">Associated Property</span>
                        <p class="font-bold text-slate-900 mt-1">{{ $report->property->title ?? 'General Landlord Complaint' }}</p>
                        @if($report->property)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $report->property->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Incident Description -->
                <div>
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-2">Student Incident Statement</h3>
                    <div class="p-4 bg-slate-50 rounded-xl text-sm text-slate-800 leading-relaxed whitespace-pre-line border border-slate-200">
                        {{ $report->incident_description }}
                    </div>
                </div>

                <!-- Supporting Evidence -->
                <div>
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-2">Confidential Supporting Evidence</h3>
                    @if($report->evidence->isEmpty())
                        <p class="text-xs text-slate-500 italic p-3 bg-slate-50 rounded-xl">No evidence files attached by reporting student.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($report->evidence as $file)
                                <div class="flex items-center justify-between p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs uppercase">
                                            {{ pathinfo($file->original_name, PATHINFO_EXTENSION) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-xs">{{ $file->original_name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ number_format($file->size_bytes / 1024, 1) }} KB &bull; SHA256: {{ substr($file->sha256, 0, 12) }}...</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('landlord-reports.evidence.download', $file) }}" class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg text-xs font-bold text-slate-700 shadow-2xs transition">
                                        Download Evidence
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Administrative Decision & Status Form -->
                <div class="pt-6 border-t border-slate-200 space-y-4">
                    <h3 class="text-sm font-bold text-slate-900">URHP Administrative Moderation Action</h3>

                    <form action="{{ route('admin.landlord-reports.status', $report) }}" method="POST" class="space-y-4 p-5 bg-slate-50 border border-slate-200 rounded-2xl">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Investigation Status</label>
                                <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:ring-indigo-600 focus:border-indigo-600">
                                    <option value="submitted" {{ $report->status === 'submitted' ? 'selected' : '' }}>Submitted (Pending Review)</option>
                                    <option value="under_review" {{ $report->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Dismissed (Unsubstantiated)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Resolution Outcome Action</label>
                                <select name="resolution_action" class="w-full text-xs rounded-xl border-slate-300 focus:ring-indigo-600 focus:border-indigo-600">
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
                            <label class="block text-xs font-bold text-slate-700 mb-1">Administrative Notes & Justification</label>
                            <textarea name="resolution_reason" rows="3" placeholder="Provide administrative findings and notes on action taken..." class="w-full text-xs rounded-xl border-slate-300 focus:ring-indigo-600 focus:border-indigo-600">{{ old('resolution_reason', $report->resolution_reason) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end pt-2">
                            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition">
                                Save Report Decision
                            </button>
                        </div>
                    </form>

                    @if($report->landlord && !$report->landlord->isSuspended())
                        <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-xl flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-red-900">Enforce Platform Disciplinary Action</h4>
                                <p class="text-[11px] text-red-600">Suspend this landlord account immediately pursuant to this complaint (UC012.2).</p>
                            </div>
                            <form action="{{ route('admin.landlords.suspend', $report->landlord->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="report_id" value="{{ $report->id }}">
                                <input type="hidden" name="reason" value="Suspended pursuant to student incident report {{ $report->reference }} ({{ ucwords(str_replace('_', ' ', $report->category)) }})">
                                <button type="submit" onclick="return confirm('Suspend this landlord account immediately? This will hide all their property listings.')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition">
                                    Suspend Landlord &rarr;
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
