<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-xs text-[var(--to-ink-muted)] font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--to-deep)] transition-colors">Dashboard</a>
                <span class="text-[var(--to-border-strong)]">/</span>
                <a href="{{ route('landlord-reports.index') }}" class="hover:text-[var(--to-deep)] transition-colors">Reports</a>
                <span class="text-[var(--to-border-strong)]">/</span>
                <span class="text-[var(--to-ink)] font-bold">Report Landlord</span>
            </nav>

            <!-- Teal Ocean Header Banner -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 text-white space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-rose-500/20 border border-rose-300/35 flex items-center justify-center text-rose-200 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Report Landlord</h1>
                        <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 mt-1 leading-relaxed">
                            Submit a confidential report regarding landlord misconduct, fraud, safety issues, or tenancy non-compliance.
                        </p>
                    </div>
                </div>

                <!-- Confidentiality Notice Banner -->
                <div class="p-3.5 rounded-2xl bg-white/10 border border-[var(--to-aqua)]/25 text-xs text-[var(--to-ice)] leading-relaxed">
                    <strong class="text-white">Confidentiality Guarantee:</strong> Your report is submitted directly to the URHP Administration. The reported landlord will not have access to your personal identity or private evidence files. Submitting a report initiates an administrative compliance review; landlords are not suspended automatically without investigation.
                </div>

                @if(!empty($existingOpenReportsCount) && $existingOpenReportsCount > 0)
                    <div class="p-3.5 rounded-2xl bg-amber-400/15 border border-amber-300/35 text-xs text-amber-100 leading-relaxed">
                        <strong class="text-amber-200">Active Investigation Notice:</strong> This landlord already has {{ $existingOpenReportsCount }} open report(s) currently under URHP administrative review. You may still submit your own incident report and evidence if you experienced a separate issue.
                    </div>
                @endif
            </section>

            <!-- Report Submission Form -->
            <section class="card-clay animate-enter animate-enter-delay-1 p-6 sm:p-7 space-y-5">
                <form action="{{ route('landlord-reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <!-- Target Landlord -->
                    <div>
                        <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Target Landlord <span class="text-rose-600">*</span></label>
                        @if($landlord)
                            <div class="skeuo-well p-3.5 rounded-xl flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[var(--to-ink)] truncate">{{ $landlord->name }}</p>
                                    <p class="text-xs text-[var(--to-ink-muted)] truncate">{{ $landlord->email }}</p>
                                </div>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-white border border-[var(--to-border)] text-[var(--to-deepest)] shrink-0">Landlord</span>
                            </div>
                            <input type="hidden" name="landlord_id" value="{{ $landlord->id }}">
                        @else
                            <select name="landlord_id" required
                                class="skeuo-well w-full appearance-none rounded-xl text-sm text-[var(--to-ink)] focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                                <option value="">-- Select Target Landlord --</option>
                                @foreach($landlords as $item)
                                    <option value="{{ $item->id }}" {{ (string) old('landlord_id') === (string) $item->id ? 'selected' : '' }}>
                                        {{ $item->name }} &mdash; {{ $item->email }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        @error('landlord_id')
                            <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Related Property (Optional) -->
                    @if($property)
                        <div>
                            <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Related Property</label>
                            <div class="skeuo-well p-3.5 rounded-xl">
                                <p class="text-sm font-bold text-[var(--to-ink)]">{{ $property->title }}</p>
                                <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">{{ $property->address }}</p>
                            </div>
                            <input type="hidden" name="property_id" value="{{ $property->id }}">
                            @error('property_id')
                                <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        @error('property_id')
                            <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    @endif

                    <!-- Incident Category -->
                    <div>
                        <label for="category" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Incident Category <span class="text-rose-600">*</span></label>
                        <select name="category" id="category" required
                            class="skeuo-well w-full appearance-none rounded-xl text-sm text-[var(--to-ink)] focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                            <option value="">-- Select Incident Category --</option>
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}" {{ old('category') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Incident Description -->
                    <div>
                        <label for="incident_description" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Detailed Incident Description <span class="text-rose-600">*</span></label>
                        <textarea name="incident_description" id="incident_description" rows="5" required minlength="15" maxlength="3000"
                            placeholder="Please provide specific details regarding the incident, dates, agreements, messages, or safety concerns..."
                            class="skeuo-well w-full rounded-xl text-sm text-[var(--to-ink)] placeholder:text-[var(--to-ink-muted)]/80 focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)]">{{ old('incident_description') }}</textarea>
                        <p class="mt-1.5 text-xs text-[var(--to-ink-muted)]">Minimum 15 characters, maximum 3,000 characters.</p>
                        @error('incident_description')
                            <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supporting Evidence Upload -->
                    <div>
                        <label for="evidence" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">Supporting Evidence (Optional)</label>
                        <input type="file" name="evidence[]" id="evidence" multiple accept=".pdf,.jpg,.jpeg,.png"
                            class="skeuo-well w-full text-xs text-[var(--to-ink-secondary)] rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] cursor-pointer">
                        <p class="mt-1.5 text-xs text-[var(--to-ink-muted)]">Attach up to 5 files (PDF, JPG, JPEG, PNG, max 5MB per file). Files are stored privately for URHP administrative review only.</p>
                        @error('evidence')
                            <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[var(--to-border)]">
                        <a href="{{ route('landlord-reports.index') }}" class="btn-clay-soft px-4 py-2.5 text-xs font-bold rounded-xl">Cancel</a>
                        <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-md transition-colors cursor-pointer">
                            Submit Confidential Report
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</x-app-layout>
