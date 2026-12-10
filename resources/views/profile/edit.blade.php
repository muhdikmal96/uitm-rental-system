<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-xs text-[var(--to-ink-muted)] font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--to-deep)] transition-colors">URHP Portal</a>
                <span class="text-[var(--to-border-strong)]">/</span>
                <span class="text-[var(--to-ink)] font-bold">Account Profile</span>
            </nav>

            <!-- Teal Ocean Profile Hero Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 text-white relative">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">

                    <!-- Left: Profile Avatar Directly Beside Name -->
                    <div class="flex items-center gap-5 min-w-0">

                        <!-- Avatar (Direct click triggers file picker, with live spinner overlay) -->
                        <div class="cursor-pointer group shrink-0 relative" onclick="document.getElementById('avatar-input').click()" title="Click to change profile picture" style="width: 74px; height: 74px; min-width: 74px; min-height: 74px;">
                            <input type="file" id="avatar-input" accept="image/*" class="hidden" onchange="uploadAvatar(this)">

                            <!-- Upload Spinner Overlay -->
                            <div id="avatar-upload-overlay" class="hidden absolute inset-0 bg-[#062C30]/70 backdrop-blur-xs rounded-2xl flex items-center justify-center z-10 transition-opacity duration-200">
                                <div class="w-7 h-7 rounded-full border-3 border-white/30 border-t-[var(--to-bright)] animate-spin"></div>
                            </div>

                            @if ($user->avatar)
                                <img id="hero-avatar-img" src="{{ $user->avatar }}" alt="{{ $user->name }}"
                                    class="rounded-2xl object-cover ring-2 ring-[var(--to-aqua)]/45 group-hover:scale-105 shadow-md transition-transform duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px; display: block;">
                                <div id="hero-avatar-fallback" class="hidden rounded-2xl bg-[var(--to-ice)] text-[var(--to-deepest)] font-extrabold text-2xl flex items-center justify-center ring-2 ring-[var(--to-aqua)]/45 group-hover:scale-105 shadow-md uppercase select-none transition-transform duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @else
                                <img id="hero-avatar-img" src="" alt="{{ $user->name }}"
                                    class="hidden rounded-2xl object-cover ring-2 ring-[var(--to-aqua)]/45 group-hover:scale-105 shadow-md transition-transform duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px;">
                                <div id="hero-avatar-fallback" class="rounded-2xl bg-[var(--to-ice)] text-[var(--to-deepest)] font-extrabold text-2xl flex items-center justify-center ring-2 ring-[var(--to-aqua)]/45 group-hover:scale-105 shadow-md uppercase select-none transition-transform duration-200"
                                    style="width: 74px; height: 74px; min-width: 74px; min-height: 74px; display: flex;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>

                        <!-- User Name & Structured Metadata Pills -->
                        <div class="space-y-2 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight truncate">
                                    {{ strtoupper($user->name) }}
                                </h1>

                                @if ($user->role === 'landlord')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-400 text-[#062C30]">
                                        Landlord
                                    </span>
                                @elseif ($user->role === 'student')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[var(--to-bright)] text-[#062C30]">
                                        UiTM Student
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[var(--to-ice)] text-[#062C30]">
                                        Administrator
                                    </span>
                                @endif

                                @if ($user->email_verified_at)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/15 text-[var(--to-ice)] border border-[var(--to-aqua)]/25">
                                        Verified
                                    </span>
                                @endif
                            </div>

                            <!-- Metadata Badges Row -->
                            <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/10 border border-[var(--to-aqua)]/20 text-xs text-[var(--to-ice)]">
                                    <svg class="w-3.5 h-3.5 text-[var(--to-aqua)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $user->email }}</span>
                                </div>

                                @if ($user->phone_number)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[var(--to-bright)]/15 border border-[var(--to-bright)]/35 text-xs font-semibold text-[var(--to-ice)] tabular-nums">
                                        <svg class="w-3.5 h-3.5 text-[var(--to-bright)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>{{ $user->phone_number }}</span>
                                    </div>
                                @endif

                                @if ($user->role === 'student' && $user->gender)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/10 border border-[var(--to-aqua)]/20 text-xs text-[var(--to-ice)]">
                                        <svg class="w-3.5 h-3.5 text-[var(--to-aqua)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>{{ ucfirst($user->gender) }}</span>
                                    </div>
                                @endif

                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/10 border border-[var(--to-aqua)]/20 text-xs text-[var(--to-ice)]/90">
                                    <svg class="w-3.5 h-3.5 text-[var(--to-aqua)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Member since {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('M Y') : '2026' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Notification Settings CTA -->
                    <div class="flex items-center gap-3 self-start md:self-center shrink-0">
                        <a href="{{ route('notifications.preferences') }}"
                            class="btn-clay-soft inline-flex items-center gap-2 px-4 py-2.5 font-bold text-xs rounded-xl cursor-pointer">
                            <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>Notification Settings</span>
                        </a>
                    </div>
                </div>

            </section>

            <!-- Standardized Floating Toast for Avatar Upload Status -->
            <div id="avatar-toast"
                class="hidden fixed top-20 right-5 z-[80] max-w-sm w-[calc(100%-2.5rem)] p-4 rounded-2xl shadow-2xl flex items-start gap-3 bg-[#062C30] text-white border border-[var(--to-aqua)]/30 print:hidden">
                <span id="avatar-toast-spinner"
                    class="w-5 h-5 rounded-full border-2 border-emerald-300 border-t-transparent animate-spin shrink-0 mt-0.5"></span>
                <span id="avatar-toast-check"
                    class="hidden w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 mt-0.5 text-xs font-extrabold">✓</span>
                <span id="avatar-toast-error"
                    class="hidden w-5 h-5 rounded-full bg-rose-500/25 text-rose-300 flex items-center justify-center shrink-0 mt-0.5 text-xs font-extrabold">!</span>
                <p id="avatar-toast-msg" class="text-xs font-semibold leading-relaxed flex-1">Updating profile picture...</p>
                <button type="button" onclick="document.getElementById('avatar-toast').classList.add('hidden')"
                    class="text-white/60 hover:text-white text-sm font-bold leading-none cursor-pointer">&times;</button>
            </div>

            <!-- Profile Information Card -->
            <div class="card-clay animate-enter animate-enter-delay-1 p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            @if ($user->role === 'landlord')
                <!-- Landlord Identity Verification (e-KYC) Card -->
                <section class="card-clay animate-enter animate-enter-delay-2 p-6 sm:p-8 space-y-5 {{ $user->isIdentityVerified() ? 'border-emerald-300' : 'border-amber-300' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[var(--to-border)] pb-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="w-8 h-8 rounded-xl bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                    </svg>
                                </span>
                                <h2 class="text-base font-extrabold text-[var(--to-ink)]">
                                    Biometric Identity Verification (e-KYC)
                                </h2>
                                @if ($user->isIdentityVerified())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-900 border border-emerald-200">
                                        Verified
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                        Action Required
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-[var(--to-ink-muted)]">
                                Mandatory Malaysian Identity Card (MyKad) and live facial matching for official house provider verification.
                            </p>
                        </div>

                        @if ($user->isIdentityVerified())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-900 border border-emerald-200 text-xs font-bold self-start sm:self-center shrink-0">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                Authorized House Provider
                            </span>
                        @else
                            <a href="{{ route('landlord.ekyc') }}"
                                class="btn-clay-primary inline-flex items-center gap-2 px-5 py-2.5 font-bold text-xs rounded-xl self-start sm:self-center cursor-pointer shrink-0">
                                <span>Verify Identity Now</span>
                            </a>
                        @endif
                    </div>

                    @if ($user->isIdentityVerified())
                        <div class="skeuo-well grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs p-4 rounded-2xl">
                            <div>
                                <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Verified Legal Name</span>
                                <span class="font-bold text-[var(--to-ink)] mt-0.5 block truncate">{{ $user->mykad_name ?? $user->name }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">MyKad IC Number</span>
                                <span class="font-mono font-bold text-[var(--to-ink)] mt-0.5 block tabular-nums">
                                    @if($user->mykad_number)
                                        {{ substr($user->mykad_number, 0, 8) . '****' }}
                                    @else
                                        Verified Official ID
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Verification Date</span>
                                <span class="font-bold text-[var(--to-ink)] mt-0.5 block tabular-nums">{{ $user->identity_verified_at ? $user->identity_verified_at->format('d M Y, h:i A') : 'Recorded' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Listing Permission</span>
                                <span class="font-bold text-emerald-800 mt-0.5 block">Publishing Unlocked</span>
                            </div>
                        </div>
                    @else
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-start gap-3 text-xs text-amber-950">
                            <svg class="w-5 h-5 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div class="space-y-0.5">
                                <p class="font-bold">Publishing restriction is active.</p>
                                <p class="text-amber-900 text-xs leading-relaxed">
                                    To protect UiTM students from fraudulent listings, you must complete the one-time biometric verification using your MyKad before publishing rental houses.
                                </p>
                            </div>
                        </div>
                    @endif

                    @if(app()->environment('local'))
                        {{-- Hidden local-only e-KYC reset shortcut (Ctrl+Shift+Alt+R) --}}
                        <form id="hidden-ekyc-reset-form" method="POST" action="{{ route('landlord.ekyc.reset_test') }}" class="hidden">
                            @csrf
                        </form>
                        <script>
                            document.addEventListener('keydown', function (e) {
                                if (e.ctrlKey && e.shiftKey && e.altKey && (e.key === 'R' || e.key === 'r')) {
                                    e.preventDefault();
                                    if (window.confirm('Reset your e-KYC verification record in the database?')) {
                                        document.getElementById('hidden-ekyc-reset-form')?.submit();
                                    }
                                }
                            });
                        </script>
                    @endif
                </section>
            @endif

            <!-- Security & Password Card -->
            <div class="card-clay animate-enter animate-enter-delay-3 p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

        </div>
    </div>

    <!-- Avatar Upload JavaScript Logic -->
    <script>
        function uploadAvatar(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];

            if (file.size > 5 * 1024 * 1024) {
                window.showToast('The selected image exceeds 5MB. Please choose a smaller image.', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('avatar', file);
            formData.append('_token', '{{ csrf_token() }}');

            const toast = document.getElementById('avatar-toast');
            const toastMsg = document.getElementById('avatar-toast-msg');
            const toastSpinner = document.getElementById('avatar-toast-spinner');
            const toastCheck = document.getElementById('avatar-toast-check');
            const toastError = document.getElementById('avatar-toast-error');
            const overlay = document.getElementById('avatar-upload-overlay');

            if (overlay) overlay.classList.remove('hidden');

            if (toast && toastMsg) {
                toast.className = 'fixed top-20 right-5 z-[80] max-w-sm w-[calc(100%-2.5rem)] p-4 rounded-2xl shadow-2xl flex items-start gap-3 bg-[#062C30] text-white border border-[var(--to-aqua)]/30 print:hidden';
                toastMsg.innerText = 'Uploading picture...';
                if (toastSpinner) toastSpinner.classList.remove('hidden');
                if (toastCheck) toastCheck.classList.add('hidden');
                if (toastError) toastError.classList.add('hidden');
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

                    const navAvatar = document.getElementById('nav-user-avatar');
                    if (navAvatar) {
                        if (navAvatar.tagName.toLowerCase() === 'img') {
                            navAvatar.src = data.avatar_url;
                        } else {
                            navAvatar.outerHTML = `<img id="nav-user-avatar" src="${data.avatar_url}" alt="Avatar" class="w-6 h-6 rounded-full object-cover shrink-0 border border-[var(--to-border)]">`;
                        }
                    }

                    if (toastMsg) toastMsg.innerText = 'Profile picture updated!';
                    if (toastSpinner) toastSpinner.classList.add('hidden');
                    if (toastCheck) toastCheck.classList.remove('hidden');
                    setTimeout(() => {
                        if (toast) toast.classList.add('hidden');
                    }, 4000);
                }
            })
            .catch(error => {
                if (overlay) overlay.classList.add('hidden');
                console.error(error);
                if (toast && toastMsg) {
                    toast.className = 'fixed top-20 right-5 z-[80] max-w-sm w-[calc(100%-2.5rem)] p-4 rounded-2xl shadow-2xl flex items-start gap-3 bg-rose-950 text-white border border-rose-400/30 print:hidden';
                    toastMsg.innerText = 'Failed to upload image. Please ensure the file is a valid image under 5MB.';
                    if (toastSpinner) toastSpinner.classList.add('hidden');
                    if (toastError) toastError.classList.remove('hidden');
                    setTimeout(() => toast.classList.add('hidden'), 4000);
                }
            });
        }
    </script>
</x-app-layout>
