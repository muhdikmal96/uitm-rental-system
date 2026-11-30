<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('landlord-reports.index') }}" class="hover:text-slate-800 transition">Reports</a>
                <span>/</span>
                <span class="text-slate-900 font-medium">Report Landlord</span>
            </div>

            <!-- Header Card -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center text-red-600 font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">Report Landlord (UC027)</h1>
                        <p class="text-sm text-slate-500">Submit a confidential report regarding landlord misconduct, fraud, safety issues, or tenancy non-compliance.</p>
                    </div>
                </div>

                <!-- Confidentiality Notice Banner -->
                <div class="mt-4 p-4 rounded-lg bg-blue-50 border border-blue-200 text-xs text-blue-800 leading-relaxed">
                    <strong>Confidentiality Guarantee:</strong> Your report is submitted directly to the URHP Administration. The reported landlord will not have access to your personal identity or private evidence files. Submitting a report initiates an administrative compliance review; landlords are not suspended automatically without investigation.
                </div>

                @if(!empty($existingOpenReportsCount) && $existingOpenReportsCount > 0)
                    <div class="mt-3 p-4 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                        <strong>Active Investigation Notice (A3):</strong> This landlord already has {{ $existingOpenReportsCount }} open report(s) currently under URHP administrative review. You may still submit your own incident report and evidence if you experienced a separate issue.
                    </div>
                @endif
            </div>

            <!-- Report Submission Form -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                @if (session('error'))
                    <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-xs font-semibold text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('landlord-reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Target Landlord -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Target Landlord <span class="text-red-500">*</span></label>
                        @if($landlord)
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $landlord->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $landlord->email }}</p>
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-200 text-slate-700">Landlord</span>
                            </div>
                            <input type="hidden" name="landlord_id" value="{{ $landlord->id }}">
                        @else
                            <input type="number" name="landlord_id" value="{{ old('landlord_id') }}" required placeholder="Enter Landlord User ID" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @endif
                        @error('landlord_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Related Property (Optional) -->
                    @if($property)
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Related Property</label>
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg">
                                <p class="text-sm font-medium text-slate-900">{{ $property->title }}</p>
                                <p class="text-xs text-slate-500">{{ $property->address }}</p>
                            </div>
                            <input type="hidden" name="property_id" value="{{ $property->id }}">
                            @error('property_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        @error('property_id')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif

                    <!-- Incident Category -->
                    <div>
                        <label for="category" class="block text-sm font-semibold text-slate-700 mb-1">Incident Category <span class="text-red-500">*</span></label>
                        <select name="category" id="category" required class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Select Incident Category --</option>
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}" {{ old('category') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Incident Description -->
                    <div>
                        <label for="incident_description" class="block text-sm font-semibold text-slate-700 mb-1">Detailed Incident Description <span class="text-red-500">*</span></label>
                        <textarea name="incident_description" id="incident_description" rows="5" required minlength="15" maxlength="3000" placeholder="Please provide specific details regarding the incident, dates, agreements, messages, or safety concerns..." class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('incident_description') }}</textarea>
                        <p class="mt-1 text-xs text-slate-400">Minimum 15 characters, maximum 3,000 characters.</p>
                        @error('incident_description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supporting Evidence Upload -->
                    <div>
                        <label for="evidence" class="block text-sm font-semibold text-slate-700 mb-1">Supporting Evidence (Optional)</label>
                        <input type="file" name="evidence[]" id="evidence" multiple accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="mt-1 text-xs text-slate-400">Attach up to 5 files (PDF, JPG, JPEG, PNG, max 5MB per file). Files are stored privately for URHP administrative review only.</p>
                        @error('evidence')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('landlord-reports.index') }}" class="px-4 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 transition">Cancel</a>
                        <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                            Submit Confidential Report
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
