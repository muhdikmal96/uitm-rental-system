<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation & Top Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-purple-700 transition">Dashboard</a>
                        <span>&bull;</span>
                        <a href="{{ route('profile.edit') }}" class="hover:text-purple-700 transition">Profile</a>
                        <span>&bull;</span>
                        <span class="text-purple-700">Notification Settings</span>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">Notification & Email Preferences</h1>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Choose which events trigger real-time email alerts and manage your in-app communication channels.
                    </p>
                </div>

                <!-- Back to Profile Button -->
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-xs self-start sm:self-auto">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>My Profile</span>
                </a>
            </div>

            <!-- Flash Success Message -->
            @if (session('success'))
                <div class="flash-alert p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-emerald-800 shadow-xs">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0 text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-bold">{{ session('success') }}</p>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Your email delivery routing rules have been refreshed immediately.</p>
                    </div>
                </div>
            @endif

            <!-- Role Badge Alert Banner -->
            <div class="bg-gradient-to-r from-[#1e1b4b] to-[#3b0764] rounded-2xl p-5 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-white/20 text-purple-100">
                            {{ ucfirst($user->role) }} Mode
                        </span>
                        <span class="text-xs text-purple-200 font-medium">Recipient: {{ $user->email }}</span>
                    </div>
                    <h3 class="text-sm font-bold text-white">
                        Delivery routing tailored for UiTM {{ ucfirst($user->role) }}s
                    </h3>
                    <p class="text-[11px] text-purple-200 max-w-xl">
                        In-app bell notifications are always kept active. Use these toggles to control whether a copy is forwarded directly to your registered email address.
                    </p>
                </div>

                <div class="flex-shrink-0 self-start sm:self-auto">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-200 text-xs font-bold border border-emerald-400/30">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Routing Active</span>
                    </span>
                </div>
            </div>

            <!-- Main Preferences Form -->
            <form method="POST" action="{{ route('notifications.updatePreferences') }}" class="space-y-6">
                @csrf

                <!-- Section 1: Chat & Messaging (All Users) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Direct Chat & Communication</h3>
                                <p class="text-[11px] text-slate-500">Alerts regarding student inquiries, landlord dialogues, and support messages.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 divide-y divide-slate-100">
                        <!-- Direct Chat Messages -->
                        <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="pr-4">
                                <label for="email_chat_message" class="text-xs font-bold text-slate-800 cursor-pointer">
                                    Direct Chat Messages
                                </label>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                    Receive immediate email notification with a snippet preview when someone sends you a message in the chat portal.
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <input type="hidden" name="pref_keys[email_chat_message]" value="1">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="email_chat_message" name="preferences[email_chat_message]" value="1"
                                        class="sr-only peer" {{ $user->wantsEmailFor('email_chat_message') ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Unread Chat 24h Reminders -->
                        <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="pr-4">
                                <label for="email_chat_reminder" class="text-xs font-bold text-slate-800 cursor-pointer">
                                    Unread Message Reminders (24h Digest)
                                </label>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                    Get an automated reminder if you have pending unread conversations that remain unopened for over 24 hours.
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <input type="hidden" name="pref_keys[email_chat_reminder]" value="1">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="email_chat_reminder" name="preferences[email_chat_reminder]" value="1"
                                        class="sr-only peer" {{ $user->wantsEmailFor('email_chat_reminder') ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Tenancy & Rental Applications (Role Specific) -->
                @if ($user->role === 'landlord' || $user->role === 'admin')
                    <!-- Landlord Specific Section -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Rental Listings & Verification</h3>
                                    <p class="text-[11px] text-slate-500">Notifications specifically for property management and student tenancy requests.</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800 uppercase">Landlord</span>
                        </div>

                        <div class="p-6 divide-y divide-slate-100">
                            <!-- New Room Applications -->
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_rental_application" class="text-xs font-bold text-slate-800 cursor-pointer">
                                        New Student Room Applications
                                    </label>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Get instant email notifications whenever a student applies to book an available room slot in your properties.
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <input type="hidden" name="pref_keys[email_rental_application]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_rental_application" name="preferences[email_rental_application]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_rental_application') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                    </label>
                                </div>
                            </div>

                            <!-- Property Verification Outcomes -->
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_property_verification" class="text-xs font-bold text-slate-800 cursor-pointer">
                                        UPNR Verification Outcomes
                                    </label>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Receive email notifications when UiTM UPNR officers officially verify or request document updates for your property submissions.
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <input type="hidden" name="pref_keys[email_property_verification]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_property_verification" name="preferences[email_property_verification]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_property_verification') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($user->role === 'student')
                    <!-- Student Tenancy Application Status Section -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Rental Application Updates</h3>
                                    <p class="text-[11px] text-slate-500">Track your submitted house and room rental applications.</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase">Student</span>
                        </div>

                        <div class="p-6">
                            <!-- Application Approval/Rejection -->
                            <div class="flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_application_status" class="text-xs font-bold text-slate-800 cursor-pointer">
                                        Application Approval / Rejection Status
                                    </label>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Get instant email confirmation as soon as a landlord approves your application or provides feedback on room availability.
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <input type="hidden" name="pref_keys[email_application_status]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_application_status" name="preferences[email_application_status]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_application_status') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Housemate Network (Student Only) -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Housemate Matching & Suggestions</h3>
                                    <p class="text-[11px] text-slate-500">Connect with fellow UiTM students sharing compatible living routines.</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-purple-100 text-[#3b0764] uppercase">Student</span>
                        </div>

                        <div class="p-6 divide-y divide-slate-100">
                            <!-- Housemate Invitations -->
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_housemate_request" class="text-xs font-bold text-slate-800 cursor-pointer">
                                        Housemate Connect Invitations
                                    </label>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Receive an email when another student invites you to form a housemate group for shared off-campus housing.
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <input type="hidden" name="pref_keys[email_housemate_request]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_housemate_request" name="preferences[email_housemate_request]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_housemate_request') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                    </label>
                                </div>
                            </div>

                            <!-- Housemate Compatibility Suggestions -->
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="pr-4">
                                    <label for="email_housemate_match" class="text-xs font-bold text-slate-800 cursor-pointer">
                                        High-Compatibility Lifestyle Match Alerts
                                    </label>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Receive periodic recommendations when new student profiles register that score 85%+ compatibility with your living habits.
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <input type="hidden" name="pref_keys[email_housemate_match]" value="1">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="email_housemate_match" name="preferences[email_housemate_match]" value="1"
                                            class="sr-only peer" {{ $user->wantsEmailFor('email_housemate_match') ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Section 4: Institutional & Security Announcements (All Users) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-purple-50 text-[#3b0764] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Official Institutional Announcements</h3>
                                <p class="text-[11px] text-slate-500">Important notices from UiTM Cawangan Melaka Kampus Jasin UPNR.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4">
                            <div class="pr-4">
                                <label for="email_urhp_announcement" class="text-xs font-bold text-slate-800 cursor-pointer">
                                    Official URHP & Safety Announcements
                                </label>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                    Campus residential advisory, semester check-in deadlines, rental welfare advisories, and administrative security notices.
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <input type="hidden" name="pref_keys[email_urhp_announcement]" value="1">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="email_urhp_announcement" name="preferences[email_urhp_announcement]" value="1"
                                        class="sr-only peer" {{ $user->wantsEmailFor('email_urhp_announcement') ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3b0764]"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Action Bar -->
                <div class="p-4 bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Preferences take effect instantly upon saving.</span>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <a href="{{ route('profile.edit') }}"
                            class="w-full sm:w-auto px-4 py-2.5 text-center text-xs font-bold text-slate-600 hover:text-slate-800 transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-extrabold rounded-xl shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Save Preferences</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
