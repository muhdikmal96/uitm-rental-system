<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-900 font-medium">My Landlord Reports</span>
            </div>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">My Submitted Reports (UC027)</h1>
                    <p class="text-sm text-slate-500">Track the review status and investigation outcomes of your confidential reports.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Reports Table -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                @if($reports->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-slate-900">No reports filed</h3>
                        <p class="text-sm text-slate-500 mt-1">You have not submitted any complaints against landlords.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                                <tr>
                                    <th class="px-6 py-3">Reference</th>
                                    <th class="px-6 py-3">Reported Landlord</th>
                                    <th class="px-6 py-3">Category</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Submitted At</th>
                                    <th class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @foreach($reports as $report)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="px-6 py-4 font-mono text-xs text-slate-500">
                                            {{ substr($report->reference, 0, 8) }}...
                                        </td>
                                        <td class="px-6 py-4 font-medium text-slate-900">
                                            {{ $report->landlord->name ?? 'Unknown Landlord' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs font-medium text-slate-600">
                                            {{ ucwords(str_replace('_', ' ', $report->category)) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($report->status === 'submitted')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Submitted</span>
                                            @elseif($report->status === 'under_review')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Under Review</span>
                                            @elseif($report->status === 'resolved')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Resolved</span>
                                            @elseif($report->status === 'dismissed')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">Dismissed</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-500">
                                            {{ $report->submitted_at ? $report->submitted_at->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('landlord-reports.show', $report) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900">View Details &rarr;</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($reports->hasPages())
                        <div class="p-4 border-t border-slate-200">
                            {{ $reports->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
