<x-app-layout>
    <div class="py-8 bg-slate-50/60 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-purple-700 transition">URHP Portal</a>
                <span class="text-slate-300">&bull;</span>
                <span class="text-slate-800 font-semibold">Account Profile</span>
            </nav>

            <!-- Standardized Portal Header -->
            <div class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white relative">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    
                    <!-- Left: Profile Avatar Directly Beside Name with Clean Spacing -->
                    <div class="flex items-center">
                        
                        <!-- Avatar (Direct click triggers file picker, with live spinner overlay) -->
                        <div class="cursor-pointer group flex-shrink-0 relative" onclick="document.getElementById('avatar-input').click()" title="Click to change profile picture" style="width: 74px; height: 74px; min-width: 74px; min-height: 74px; margin-right: 24px;">
                            <input type="file" id="avatar-input" accept="image/*" class="hidden" onchange="uploadAvatar(this)">
                            
                            <!-- Upload Spinner Overlay (Modern Dribbble-style circle spinner) -->
                            <div id="avatar-upload-overlay" class="hidden absolute inset-0 bg-black/60 backdrop-blur-xs rounded-2xl flex items-center justify-center z-10 transition duration-200">
                                <div class="w-7 h-7 rounded-full border-3 border-white/30 border-t-white animate-spin"></div>
                            </div>

                            @if ($user->avatar)
                                <img id="hero-avatar-img" src="{{ $user->avatar }}" alt="{{ $user->name }}"
                                    class="rounded-2xl object-cover ring-2 ring-white/40 group-hover:scale-105 shadow-md transition duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px; display: block;">
                                <div id="hero-avatar-fallback" class="hidden rounded-2xl bg-white text-[#581c87] font-black text-2xl flex items-center justify-center ring-2 ring-white/40 group-hover:scale-105 shadow-md uppercase select-none transition duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @else
                                <img id="hero-avatar-img" src="" alt="{{ $user->name }}"
                                    class="hidden rounded-2xl object-cover ring-2 ring-white/40 group-hover:scale-105 shadow-md transition duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px;">
                                <div id="hero-avatar-fallback" class="rounded-2xl bg-white text-[#581c87] font-black text-2xl flex items-center justify-center ring-2 ring-white/40 group-hover:scale-105 shadow-md uppercase select-none transition duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px; display: flex;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>

                        <!-- User Name & Structured Metadata Pills -->
                        <div class="space-y-2">
                            <!-- Name & Status Badges -->
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                                    {{ $user->name }}
                                </h1>
                                
                                @if ($user->role === 'landlord')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide bg-amber-400 text-slate-900 shadow-xs">
                                        Landlord
                                    </span>
                                @elseif ($user->role === 'student')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide bg-emerald-400 text-slate-900 shadow-xs">
                                        UiTM Student
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide bg-purple-200 text-purple-950 shadow-xs">
                                        Administrator
                                    </span>
                                @endif

                                @if ($user->email_verified_at)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-purple-100 border border-white/20">
                                        ✓ Verified
                                    </span>
                                @endif
                            </div>

                            <!-- Metadata Badges Row (No Gender for Landlords) -->
                            <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                <!-- Email Pill -->
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/15 border border-white/20 text-xs text-purple-100 shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-purple-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $user->email }}</span>
                                </div>

                                <!-- Phone Pill -->
                                @if ($user->phone_number)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-500/25 border border-emerald-400/35 text-xs font-semibold text-emerald-200 shadow-xs">
                                        <svg class="w-3.5 h-3.5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>{{ $user->phone_number }}</span>
                                    </div>
                                @endif

                                <!-- Gender Pill (ONLY for Students) -->
                                @if ($user->role === 'student' && $user->gender)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/15 border border-white/20 text-xs text-purple-100 shadow-xs">
                                        <svg class="w-3.5 h-3.5 text-indigo-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>{{ ucfirst($user->gender) }}</span>
                                    </div>
                                @endif

                                <!-- Member Since Pill -->
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/15 border border-white/20 text-xs text-purple-200 shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-purple-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Member since {{ $user->created_at ? $user->created_at->format('M Y') : '2026' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Solid White High-Contrast Notification Button -->
                    <div class="flex items-center gap-3 self-start md:self-center">
                        <a href="{{ route('notifications.preferences') }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-[#581c87] hover:bg-slate-50 font-bold text-xs rounded-xl shadow-md transition duration-150 flex-shrink-0 cursor-pointer">
                            <svg class="w-4 h-4 text-[#581c87]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>Notification Settings</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Floating Toast for Avatar Upload Status -->
                <div id="avatar-toast" class="hidden absolute top-3 right-3 bg-white text-[#581c87] px-3.5 py-1.5 rounded-xl shadow-lg text-xs font-bold flex items-center gap-2 z-20">
                    <span id="avatar-toast-spinner" class="animate-spin text-sm">⏳</span>
                    <span id="avatar-toast-msg">Updating profile picture...</span>
                </div>
            </div>

            <!-- Profile Information Card (Spacious, beautifully aligned) -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm">
                @include('profile.partials.update-profile-information-form')
            </div>

            @if ($user->role === 'landlord')
                <!-- Landlord Identity Verification (e-KYC) Card -->
                <div class="bg-white border {{ $user->isIdentityVerified() ? 'border-emerald-200' : 'border-amber-300' }} rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2.5">
                                <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-900 flex items-center justify-center font-black text-sm">
                                    🪪
                                </span>
                                <h3 class="text-base font-extrabold text-slate-900">
                                    Biometric Identity Verification (e-KYC)
                                </h3>
                                @if ($user->isIdentityVerified())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        ✓ Verified
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide bg-amber-100 text-amber-800 border border-amber-300">
                                        Action Required
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500">
                                Mandatory Malaysian Identity Card (MyKad) and live facial matching for official house provider verification.
                            </p>
                        </div>

                        @if ($user->isIdentityVerified())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold self-start sm:self-center">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Authorized House Provider
                            </span>
                        @else
                            <a href="{{ route('landlord.ekyc') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-900 hover:from-purple-900 hover:to-indigo-800 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md transition self-start sm:self-center cursor-pointer">
                                <span>Verify Identity Now &rarr;</span>
                            </a>
                        @endif
                    </div>

                    @if ($user->isIdentityVerified())
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Verified Legal Name</span>
                                <span class="font-bold text-slate-800 mt-0.5 block truncate">{{ $user->mykad_name ?? $user->name }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">MyKad IC Number</span>
                                <span class="font-mono font-bold text-slate-800 mt-0.5 block">
                                    @if($user->mykad_number)
                                        {{ substr($user->mykad_number, 0, 8) . '****' }}
                                    @else
                                        Verified Official ID
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Verification Date</span>
                                <span class="font-bold text-slate-800 mt-0.5 block">{{ $user->identity_verified_at ? $user->identity_verified_at->format('d M Y, h:i A') : 'Recorded' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Listing Permission</span>
                                <span class="font-bold text-emerald-700 mt-0.5 block">Publishing Unlocked 🔓</span>
                            </div>
                        </div>
                    @else
                        <div class="p-4 bg-amber-50/70 border border-amber-200 rounded-2xl flex items-start space-x-3 text-xs text-amber-900">
                            <span class="text-base">⚠️</span>
                            <div class="space-y-0.5">
                                <p class="font-bold">Publishing restriction is active.</p>
                                <p class="text-amber-800 text-[11px] leading-relaxed">
                                    To protect UiTM students from fraudulent listings, you must complete the one-time biometric verification using your MyKad before publishing rental houses.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- QA Testing Reset Utility -->
                    <div class="pt-4 border-t border-dashed border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                        <div class="space-y-0.5">
                            <div class="flex items-center space-x-1.5 text-xs font-bold text-slate-800">
                                <span>🧪</span>
                                <span>Testing Utility (Reset Database e-KYC)</span>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Click this button to reset and delete your e-KYC verification record in the database for instant testing with different cards.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('landlord.ekyc.reset_test') }}" onsubmit="return confirm('Reset and delete your e-KYC record in the database for testing?');">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Reset e-KYC in Database</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Security & Password Card -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Delete Account Card -->
            <div class="bg-white border border-rose-200/80 rounded-3xl p-6 sm:p-8 shadow-sm">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>

    <!-- Avatar Upload JavaScript Logic -->
    <script>
        function uploadAvatar(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];

            // Client Validation: Max 5MB
            if (file.size > 5 * 1024 * 1024) {
                alert('The selected image exceeds 5MB. Please choose a smaller image.');
                return;
            }

            const formData = new FormData();
            formData.append('avatar', file);
            formData.append('_token', '{{ csrf_token() }}');

            const toast = document.getElementById('avatar-toast');
            const toastMsg = document.getElementById('avatar-toast-msg');
            const toastSpinner = document.getElementById('avatar-toast-spinner');
            const overlay = document.getElementById('avatar-upload-overlay');

            if (overlay) overlay.classList.remove('hidden');

            if (toast && toastMsg) {
                toastMsg.innerText = 'Uploading picture...';
                if (toastSpinner) toastSpinner.innerText = '⏳';
                toast.classList.remove('hidden');
            }

            fetch('{{ route('profile.avatar.update') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (overlay) overlay.classList.add('hidden');
                if (!response.ok) {
                    throw new Error('Upload failed with status ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.avatar_url) {
                    // Update Hero Preview
                    const heroImg = document.getElementById('hero-avatar-img');
                    const heroFallback = document.getElementById('hero-avatar-fallback');
                    if (heroImg) {
                        heroImg.src = data.avatar_url;
                        heroImg.style.display = 'block';
                        heroImg.classList.remove('hidden');
                    }
                    if (heroFallback) {
                        heroFallback.style.display = 'none';
                        heroFallback.classList.add('hidden');
                    }

                    // Update Top Navbar Avatar
                    const navAvatar = document.getElementById('nav-user-avatar');
                    if (navAvatar) {
                        if (navAvatar.tagName.toLowerCase() === 'img') {
                            navAvatar.src = data.avatar_url;
                        } else {
                            navAvatar.outerHTML = `<img id="nav-user-avatar" src="${data.avatar_url}" alt="Avatar" class="w-6 h-6 rounded-full object-cover flex-shrink-0 border border-slate-200">`;
                        }
                    }

                    if (toastMsg) toastMsg.innerText = 'Profile picture updated!';
                    if (toastSpinner) toastSpinner.innerText = '✓';
                    setTimeout(() => {
                        if (toast) toast.classList.add('hidden');
                    }, 3000);
                }
            })
            .catch(error => {
                if (overlay) overlay.classList.add('hidden');
                console.error(error);
                alert('Failed to upload image. Please ensure the file is a valid image under 5MB.');
                if (toast) toast.classList.add('hidden');
            });
        }
    </script>
</x-app-layout>
