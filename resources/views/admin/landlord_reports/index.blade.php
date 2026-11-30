<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 space-y-6">

            <!-- Portal Header -->
            <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-purple-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-indigo-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>🛡️</span>
                        <span class="tracking-wide uppercase">URHP Compliance & Dispute Governance (UC012.1 / UC027)</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        Landlord Incident Reports
                    </h1>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.landlords') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white text-xs font-semibold rounded-xl border border-white/20 transition">
                        &larr; Return to Landlord Directory
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center gap-4">
                <form method="GET" action="{{ route('admin.landlord-reports.index') }}" class="flex flex-wrap items-center gap-3 w-full">
                    <div class="flex-1 min-w-[200px]">
                        <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="">All Statuses</option>
                            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted (Pending Review)</option>
                            <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="dismissed" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                        </select>
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <select name="category" class="w-full text-xs rounded-xl border-slate-300 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="">All Categories</option>
                            <option value="fraud_misrepresentation" {{ request('category') === 'fraud_misrepresentation' ? 'selected' : '' }}>Fraud or Misrepresentation</option>
                            <option value="safety_concern" {{ request('category') === 'safety_concern' ? 'selected' : '' }}>Safety Concern</option>
                            <option value="harassment" {{ request('category') === 'harassment' ? 'selected' : '' }}>Harassment</option>
                            <option value="payment_deposit_dispute" {{ request('category') === 'payment_deposit_dispute' ? 'selected' : '' }}>Payment / Deposit Dispute</option>
                            <option value="unauthorized_listing" {{ request('category') === 'unauthorized_listing' ? 'selected' : '' }}>Unauthorized Listing</option>
                            <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition">
                        Filter Reports
                    </button>
                    @if(request('status') || request('category'))
                        <a href="{{ route('admin.landlord-reports.index') }}" class="text-xs text-slate-500 hover:text-slate-800 font-semibold underline">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Reports Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @if($reports->isEmpty())
                    <div class="p-12 text-center text-slate-500">
                        <p class="font-semibold text-slate-700">No incident reports match criteria.</p>
                        <p class="text-xs mt-1">New student reports submitted via UC027 will appear here.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm divide-y divide-slate-100">
                            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                                <tr>
                                    <th class="px-6 py-3.5">Reference</th>
                                    <th class="px-6 py-3.5">Target Landlord</th>
                                    <th class="px-6 py-3.5">Reporting Student</th>
                                    <th class="px-6 py-3.5">Category</th>
                                    <th class="px-6 py-3.5">Evidence</th>
                                    <th class="px-6 py-3.5">Status</th>
                                    <th class="px-6 py-3.5">Submitted</th>
                                    <th class="px-6 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($reports as $report)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="px-6 py-4 font-mono text-xs text-slate-600 font-bold">
                                            {{ substr($report->reference, 0, 8) }}...
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-slate-900 text-xs">
                                            {{ $report->landlord->name ?? 'Unknown Landlord' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-700">
                                            {{ $report->reporter->name ?? 'Unknown Student' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs font-medium text-slate-600">
                                            {{ ucwords(str_replace('_', ' ', $report->category)) }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-500">
                                            {{ $report->evidence->count() }} file(s)
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($report->status === 'submitted')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Submitted</span>
                                            @elseif($report->status === 'under_review')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-blue-100 text-blue-800">Under Review</span>
                                            @elseif($report->status === 'resolved')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">Resolved</span>
                                            @elseif($report->status === 'dismissed')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800">Dismissed</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-500">
                                            {{ $report->submitted_at ? $report->submitted_at->format('d/m/Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.landlord-reports.show', $report) }}" class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold transition">
                                                Inspect &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($reports->hasPages())
                        <div class="p-4 border-t border-slate-100">
                            {{ $reports->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
