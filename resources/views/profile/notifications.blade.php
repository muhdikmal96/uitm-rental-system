<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation & Top Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-xs text-[var(--to-ink-muted)] font-medium mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-[var(--to-deep)] transition-colors">Dashboard</a>
                        <span class="text-[var(--to-border-strong)]">/</span>
                        <a href="{{ route('profile.edit') }}" class="hover:text-[var(--to-deep)] transition-colors">Profile</a>
                        <span class="text-[var(--to-border-strong)]">/</span>
                        <span class="text-[var(--to-ink)] font-bold">Notification Settings</span>
                    </nav>
                    <h1 class="text-2xl font-extrabold text-[var(--to-ink)] tracking-tight">Notification &amp; Email Preferences</h1>
                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">
                        Choose which events trigger real-time email alerts and manage your in-app communication channels.
                    </p>
                </div>

                <!-- Back to Profile Button -->
                <a href="{{ route('profile.edit') }}"
                    class="btn-clay-soft inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold self-start sm:self-auto">
                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>My Profile</span>
                </a>
            </div>

            <!-- Teal Ocean Role Banner -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 text-white">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[var(--to-bright)] text-[#062C30]">
                            {{ ucfirst($user->role) }} Mode
                        </span>
                        <span class="text-xs text-[var(--to-ice)] font-medium">Recipient: {{ $user->email }}</span>
                    </div>
                    <h2 class="text-sm sm:text-base font-extrabold text-white">
                        Delivery routing tailored for UiTM {{ ucfirst($user->role) }}s
                    </h2>
                    <p class="text-xs text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        In-app bell notifications are always kept active. Use these toggles to control whether a copy is forwarded directly to your registered email address.
                    </p>
                </div>
            </section>

            <!-- Main Preferences Form -->
            <form method="POST" action="{{ route('notifications.updatePreferences') }}" class="space-y-6">
                @csrf

                <!-- Section 1: Chat & Messaging (All Users) -->
                <section class="card-clay animate-enter animate-enter-delay-1 overflow-hidden">
                    <div class="px-6 py-4 bg-[var(--to-surface-tint)] border-b border-[var(--to-border)] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-[var(--to-ink)]">Direct Chat &amp; Communication</h3>
                                <p class="text-xs text-[var(--to-ink-muted)]">Alerts regarding student inquiries, landlord dialogues, and support messages.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 divide-y divide-[var(--to-border)]/70">
                        <!-- Direct Chat Messages -->
                        <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="pr-4">
                                <label for="email_chat_message" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                    Direct Chat Messages
                                </label>
                                <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                    Receive immediate email notification with a snippet preview when someone sends you a message in the chat portal.
                                </p>
                            </div>
                            <div class="shrink-0">
                                <input type="hidden" name="pref_keys[email_chat_message]" value="1">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="email_chat_message" name="preferences[email_chat_message]" value="1"
                                        class="sr-only peer" {{ $user->wantsEmailFor('email_chat_message') ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Unread Chat 24h Reminders -->
                        <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="pr-4">
                                <label for="email_chat_reminder" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                    Unread Message Reminders (24h Digest)
                                </label>
                                <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                    Get an automated reminder if you have pending unread conversations that remain unopened for over 24 hours.
                                </p>
                            </div>
                            <div class="shrink-0">
                                <input type="hidden" name="pref_keys[email_chat_reminder]" value="1">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="email_chat_reminder" name="preferences[email_chat_reminder]" value="1"
                                        class="sr-only peer" {{ $user->wantsEmailFor('email_chat_reminder') ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Tenancy & Rental Applications (Landlord Only) -->
                @if ($user->role === 'landlord')
                    <section class="card-clay animate-enter animate-enter-delay-2 overflow-hidden">
                        <div class="px-6 py-4 bg-[var(--to-surface-tint)] border-b border-[var(--to-border)] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-[var(--to-ink)]">Rental Listings &amp; Verification</h3>
                                    <p class="text-xs text-[var(--to-ink-muted)]">Notifications specifically for property management and student tenancy requests.</p>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 shrink-0">Landlord</span>
                        </div>

                        <div class="p-6 divide-y divide-[var(--to-border)]/70">
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_rental_application" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        New Student Room Applications
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Get instant email notifications whenever a student applies to book an available room slot in your properties.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_rental_application]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_rental_application" name="preferences[email_rental_application]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_rental_application') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>

                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_property_verification" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        URHP Verification Outcomes
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Receive email notifications when UiTM URHP officers officially verify or request document updates for your property submissions.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_property_verification]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_property_verification" name="preferences[email_property_verification]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_property_verification') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                @if ($user->role === 'admin')
                    <!-- Section 2B: URHP Admin Governance & Verification Alerts -->
                    <section class="card-clay animate-enter animate-enter-delay-2 overflow-hidden">
                        <div class="px-6 py-4 bg-[var(--to-surface-tint)] border-b border-[var(--to-border)] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[var(--to-deepest)] text-[var(--to-aqua)] border border-[var(--to-deep)] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-[var(--to-ink)]">URHP Verification &amp; Governance</h3>
                                    <p class="text-xs text-[var(--to-ink-muted)]">Administrative alerts for incoming property submissions and student incident reports.</p>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-[var(--to-deepest)] text-[var(--to-aqua)] border border-[var(--to-deep)] shrink-0">Admin</span>
                        </div>

                        <div class="p-6 divide-y divide-[var(--to-border)]/70">
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_property_verification" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        New Property Submissions &amp; Resubmissions
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Receive email alerts whenever a landlord submits or resubmits a rental listing for URHP verification.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_property_verification]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_property_verification" name="preferences[email_property_verification]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_property_verification') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>

                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_landlord_report" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        Student Incident Reports
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Get notified by email when a student lodges a confidential incident report against a landlord.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_landlord_report]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_landlord_report" name="preferences[email_landlord_report]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_landlord_report') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                @if ($user->role === 'student')
                    <!-- Student Tenancy Application Status Section -->
                    <section class="card-clay animate-enter animate-enter-delay-2 overflow-hidden">
                        <div class="px-6 py-4 bg-[var(--to-surface-tint)] border-b border-[var(--to-border)] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-[var(--to-ink)]">Rental Application Updates</h3>
                                    <p class="text-xs text-[var(--to-ink-muted)]">Track your submitted house and room rental applications.</p>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] shrink-0">Student</span>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_application_status" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        Application Approval / Rejection Status
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Get instant email confirmation as soon as a landlord approves your application or provides feedback on room availability.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_application_status]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_application_status" name="preferences[email_application_status]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_application_status') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section 3: Housemate Network (Student Only) -->
                    <section class="card-clay animate-enter animate-enter-delay-3 overflow-hidden">
                        <div class="px-6 py-4 bg-[var(--to-surface-tint)] border-b border-[var(--to-border)] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-[var(--to-ink)]">Housemate Matching &amp; Suggestions</h3>
                                    <p class="text-xs text-[var(--to-ink-muted)]">Connect with fellow UiTM students sharing compatible living routines.</p>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] shrink-0">Student</span>
                        </div>

                        <div class="p-6 divide-y divide-[var(--to-border)]/70">
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_housemate_request" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        Housemate Connect Invitations
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Receive an email when another student invites you to form a housemate group for shared off-campus housing.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_housemate_request]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_housemate_request" name="preferences[email_housemate_request]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_housemate_request') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>

                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_housemate_match" class="text-xs font-bold text-[var(--to-ink)] cursor-pointer">
                                        High-Compatibility Lifestyle Match Alerts
                                    </label>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5 leading-relaxed">
                                        Receive periodic recommendations when new student profiles register that score 85%+ compatibility with your living habits.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <input type="hidden" name="pref_keys[email_housemate_match]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_housemate_match" name="preferences[email_housemate_match]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_housemate_match') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-[#C5E4E0] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[var(--to-border-strong)] after:border after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:bg-[var(--to-primary)]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                <!-- Action Bar -->
                <div class="card-clay p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-[var(--to-ink-muted)]">
                        <svg class="w-4 h-4 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Preferences take effect instantly upon saving.</span>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <a href="{{ route('profile.edit') }}"
                            class="btn-clay-soft w-full sm:w-auto px-4 py-2.5 text-center text-xs font-bold rounded-xl">
                            Cancel
                        </a>
                        <button type="submit"
                            class="btn-clay-primary w-full sm:w-auto px-6 py-2.5 text-xs font-bold rounded-xl flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Save Preferences</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
