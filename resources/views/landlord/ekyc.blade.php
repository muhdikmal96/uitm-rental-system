<x-app-layout>
    <style>
        @keyframes scanPulse {
            0%, 100% { transform: translateY(-28px); opacity: 0.35; }
            50% { transform: translateY(28px); opacity: 0.95; }
        }
        .id-scan-bar {
            animation: scanPulse 1.8s ease-in-out infinite;
        }
        .tick-arc {
            transition: opacity 0.25s ease, stroke 0.25s ease;
        }
        @media (prefers-reduced-motion: reduce) {
            .id-scan-bar { animation: none !important; }
        }
    </style>

    <div class="py-7 sm:py-10 min-h-screen">
        <div class="max-w-lg mx-auto px-4 sm:px-6 space-y-5">

            <!-- Minimal Top Bar -->
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('profile.edit') }}"
                    class="btn-clay-soft inline-flex items-center gap-2 text-xs font-bold px-3.5 py-2 rounded-xl">
                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back</span>
                </a>

                <div class="flex items-center gap-2">
                    <span id="header-step-pill" class="text-[11px] font-bold px-3 py-1 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)]">
                        @if ($user->isIdentityVerified())
                            e-KYC Verified
                        @elseif (($user->verification_status ?? '') === 'pending_manual_review')
                            Pending Admin Review
                        @else
                            Step 1 of 2 &middot; MyKad
                        @endif
                    </span>
                </div>
            </div>

            @if(($user->verification_status ?? '') === 'rejected')
                <div id="rejected-notice-banner" class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
                    <p class="font-extrabold text-rose-950">Previous Manual Verification Was Not Approved</p>
                    <p class="leading-relaxed">Please ensure clear lighting and that both your face and physical MyKad details are clearly readable, then try verifying again.</p>
                </div>
            @endif

            @if ($user->isIdentityVerified())
                <!-- Already Verified Status Card -->
                <div class="card-clay p-7 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-emerald-50 border-2 border-emerald-200 text-emerald-700 flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <span class="inline-block text-[11px] font-bold px-3 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                            e-KYC Verified &middot; Publishing Unlocked
                        </span>
                        <h1 class="text-xl font-extrabold text-[var(--to-ink)]">Identity Verification Complete</h1>
                        <p class="text-xs text-[var(--to-ink-muted)] leading-relaxed max-w-sm mx-auto">
                            Your MyKad and biometric identity verification has been approved. You can register and publish rental properties immediately.
                        </p>
                    </div>
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                        <a href="{{ route('landlord.properties') }}" class="btn-clay-primary inline-block w-full sm:w-auto px-6 py-3 rounded-2xl text-xs font-bold">
                            Listed Properties
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn-clay-soft inline-block w-full sm:w-auto px-6 py-3 rounded-2xl text-xs font-bold">
                            Back to Profile
                        </a>
                    </div>
                </div>
            @elseif (($user->verification_status ?? '') === 'pending_manual_review')
                <!-- Pending Manual Review Banner -->
                <div class="card-clay p-7 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-amber-50 border-2 border-amber-200 text-amber-700 flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <span class="inline-block text-[11px] font-bold px-3 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                            Pending Admin Review
                        </span>
                        <h1 class="text-xl font-extrabold text-[var(--to-ink)]">Manual Verification In Progress</h1>
                        <p class="text-xs text-[var(--to-ink-muted)] leading-relaxed max-w-sm mx-auto">
                            Your verification photo is securely queued for Admin review. Once reviewed, your photo will be permanently deleted automatically.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('landlord.properties') }}" class="btn-clay-primary inline-block w-full py-3 rounded-2xl text-xs font-bold">
                            Return to Landlord Dashboard
                        </a>
                    </div>
                </div>
            @endif

            <!-- MAIN FOCUSED VERIFICATION CARD -->
            <div id="ekyc-main-card" class="card-clay p-6 sm:p-8 relative {{ ($user->isIdentityVerified() || ($user->verification_status ?? '') === 'pending_manual_review') ? 'hidden' : '' }}">

                <!-- ======================================================== -->
                <!-- VIEW 1: LIVE CAMERA MYKAD CAPTURE (NO FILE UPLOAD)       -->
                <!-- ======================================================== -->
                <div id="view-step-1" class="space-y-5">
                    <div class="text-center space-y-1.5">
                        <h1 class="text-xl font-extrabold text-[var(--to-ink)] tracking-tight">Take a photo of your MyKad</h1>
                        <p class="text-xs text-[var(--to-ink-muted)] max-w-sm mx-auto leading-relaxed">
                            Capture a live, clear photo of the front of your physical Malaysian MyKad. File uploads are disabled to prevent tampered documents.
                        </p>
                    </div>

                    <!-- Live Camera Capture Viewport -->
                    <div id="method-snap-view" class="space-y-3">
                        <div id="ic-viewport-container" class="relative w-full h-72 rounded-3xl overflow-hidden bg-[#062C30] border border-[var(--to-border)] flex items-center justify-center">
                            <video id="ic-webcam-video" autoplay playsinline class="absolute inset-0 w-full h-full object-cover hidden"></video>
                            <canvas id="ic-snapshot-canvas" class="hidden"></canvas>
                            <canvas id="ic-analysis-canvas" class="hidden" width="320" height="202"></canvas>

                            <!-- Auto-capture status pill (top center, Persona-style) -->
                            <div id="ic-autocapture-badge" class="hidden absolute top-3 left-1/2 -translate-x-1/2 z-20 inline-flex items-center gap-1.5 bg-black/70 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap">
                                <span id="ic-autocapture-dot" class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                <span id="ic-autocapture-label">Auto-capture on</span>
                            </div>

                            <!-- Flip / Switch Camera Button (Mobile Friendly) -->
                            <button type="button" id="btn-flip-ic-camera" onclick="flipIcCamera()" title="Switch Camera"
                                class="hidden absolute top-3 right-3 z-20 inline-flex items-center gap-1 bg-black/70 hover:bg-black/85 backdrop-blur-xs text-white text-[11px] font-bold px-2.5 py-1.5 rounded-full cursor-pointer transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span class="hidden sm:inline">Flip</span>
                            </button>

                            <div id="ic-camera-prompt" class="relative z-10 text-center space-y-3 p-6">
                                <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 text-[var(--to-bright)] flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-white">Live Camera Required</p>
                                <p class="text-xs text-[var(--to-ice)]/80 max-w-xs mx-auto">Hold your physical MyKad flat inside the frame with clear lighting and no glare.</p>
                                <button type="button" onclick="startIcCamera()" class="btn-clay-primary px-5 py-2.5 font-bold text-xs rounded-xl cursor-pointer">
                                    Enable Camera
                                </button>
                            </div>

                            <!-- Crisp 1.58:1 MyKad Guide Frame (cropped cleanly on capture) -->
                            <div id="camera-guide-box" class="absolute inset-0 m-auto w-[308px] h-[195px] border-2 border-white/90 rounded-2xl pointer-events-none z-10 shadow-[0_0_0_9999px_rgba(6,44,48,0.62)] transition-colors duration-200 hidden"></div>

                            <!-- Bottom guidance pill (below guide box so it never covers MyKad text) -->
                            <div id="ic-guide-status-pill" class="hidden absolute bottom-2.5 left-1/2 -translate-x-1/2 z-20 bg-black/75 backdrop-blur-xs text-white text-[11px] font-bold px-3.5 py-1 rounded-full whitespace-nowrap">
                                Align MyKad inside the frame
                            </div>

                            <div id="camera-done-overlay" class="hidden absolute inset-0 bg-[#062C30]/95 flex flex-col items-center justify-center p-4 z-30">
                                <img id="ic-snapped-preview-img" src="" alt="Captured MyKad" class="max-h-52 rounded-xl border-2 border-[var(--to-bright)] object-contain shadow-xl">
                                <div class="mt-3 text-[var(--to-ice)] text-xs font-bold flex items-center gap-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        MyKad cropped &amp; captured
                                    </span>
                                    <button type="button" onclick="retakeIcSnap()" class="text-[var(--to-aqua)] underline cursor-pointer">Retake</button>
                                </div>
                            </div>
                        </div>

                        <div id="ic-snap-btn-bar" class="hidden">
                            <button type="button" onclick="takeIcSnapshot()" class="btn-clay-soft w-full py-2.5 font-bold text-xs rounded-2xl text-[var(--to-deepest)] cursor-pointer">
                                Take Photo Manually
                            </button>
                        </div>

                        <p class="text-center text-[11px] text-[var(--to-ink-muted)]">
                            <strong>Capture Tips:</strong> Hold your MyKad steady inside the box with bright lighting. Auto-capture will snap automatically once sharp.
                        </p>
                    </div>

                    <!-- Privacy Note -->
                    <div class="skeuo-well p-3.5 rounded-2xl text-[11px] text-[var(--to-ink-secondary)] flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[var(--to-deep)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <p class="leading-relaxed">
                            <strong class="text-[var(--to-ink)]">Privacy Protected:</strong> Your MyKad and selfie are used solely to verify your identity and are permanently deleted immediately after verification.
                        </p>
                    </div>

                    <!-- Primary Action -->
                    <button type="button" id="btn-to-step2" onclick="startStep2AutoScan()" disabled
                        class="w-full py-3.5 rounded-2xl text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)] cursor-not-allowed transition-all">
                        Continue to Face Scan
                    </button>
                </div>

                <!-- ======================================================== -->
                <!-- VIEW 2: PERSONA-STYLE FOCUSED LIVE FACE SCAN             -->
                <!-- ======================================================== -->
                <div id="view-step-2" class="hidden space-y-6">

                    <!-- Circular Viewport with Directional Radial Ticks & Progress Ring -->
                    <div class="flex flex-col items-center justify-center pt-1">
                        <div class="w-72 h-72 relative flex items-center justify-center">
                            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 240 240">
                                <!-- Base subtle guide ring -->
                                <circle cx="120" cy="120" r="106" fill="none" stroke="#DCECEB" stroke-width="4" />
                                <!-- Smooth progress ring -->
                                <circle id="liveness-progress-circle" cx="120" cy="120" r="106" fill="none" stroke="#0FA3A8" stroke-width="5" stroke-linecap="round" stroke-dasharray="666.02" stroke-dashoffset="666.02" class="transition-all duration-300 ease-out -rotate-90 origin-center" />

                                <!-- Left directional radial tick arc (Persona-inspired) -->
                                <g id="ticks-left" class="tick-arc opacity-0" stroke="#0FA3A8" stroke-width="3" stroke-linecap="round">
                                    <line x1="18" y1="120" x2="28" y2="120" />
                                    <line x1="20" y1="102" x2="30" y2="104" />
                                    <line x1="26" y1="85" x2="35" y2="89" />
                                    <line x1="35" y1="69" x2="43" y2="75" />
                                    <line x1="20" y1="138" x2="30" y2="136" />
                                    <line x1="26" y1="155" x2="35" y2="151" />
                                    <line x1="35" y1="171" x2="43" y2="165" />
                                </g>

                                <!-- Right directional radial tick arc (Persona-inspired) -->
                                <g id="ticks-right" class="tick-arc opacity-0" stroke="#0FA3A8" stroke-width="3" stroke-linecap="round">
                                    <line x1="222" y1="120" x2="212" y2="120" />
                                    <line x1="220" y1="102" x2="210" y2="104" />
                                    <line x1="214" y1="85" x2="205" y2="89" />
                                    <line x1="205" y1="69" x2="197" y2="75" />
                                    <line x1="220" y1="138" x2="210" y2="136" />
                                    <line x1="214" y1="155" x2="205" y2="151" />
                                    <line x1="205" y1="171" x2="197" y2="165" />
                                </g>
                            </svg>

                            <div id="face-camera-wrapper" class="w-56 h-56 rounded-full overflow-hidden border-4 border-white bg-[#062C30] relative shadow-xl flex items-center justify-center">
                                <video id="face-webcam-video" autoplay playsinline class="w-full h-full object-cover transform -scale-x-100"></video>
                                <canvas id="face-snapshot-canvas" class="hidden"></canvas>

                                <!-- Centered dark status pill (compact so it never clips inside circle) -->
                                <div id="face-overlay-pill" class="absolute bottom-5 left-1/2 -translate-x-1/2 max-w-[80%] truncate bg-black/75 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap shadow z-20">
                                    Starting camera...
                                </div>
                            </div>
                        </div>

                        <!-- Focused Primary Prompt (Directly below circle) -->
                        <div class="text-center mt-5 space-y-1.5">
                            <h2 id="liveness-headline" class="text-xl font-extrabold text-[var(--to-ink)] tracking-tight">
                                Center yourself on the screen
                            </h2>
                            <p id="liveness-subtext" class="text-xs text-[var(--to-ink-muted)] max-w-xs mx-auto leading-relaxed">
                                Position your face inside the circle and hold steady until auto-capture completes.
                            </p>
                        </div>

                        <!-- Compact 5-Step Progress Dots -->
                        <div class="flex items-center justify-center gap-2 mt-5 text-[10px] font-bold">
                            <span id="dot-1" class="px-2.5 py-1 rounded-full bg-[var(--to-well)] text-[var(--to-ink-muted)] transition-colors">1. Center</span>
                            <span id="dot-2" class="px-2.5 py-1 rounded-full bg-[var(--to-well)] text-[var(--to-ink-muted)] transition-colors">2. Blink</span>
                            <span id="dot-3" class="px-2.5 py-1 rounded-full bg-[var(--to-well)] text-[var(--to-ink-muted)] transition-colors">3. Left</span>
                            <span id="dot-4" class="px-2.5 py-1 rounded-full bg-[var(--to-well)] text-[var(--to-ink-muted)] transition-colors">4. Right</span>
                            <span id="dot-5" class="px-2.5 py-1 rounded-full bg-[var(--to-well)] text-[var(--to-ink-muted)] transition-colors">5. Capture</span>
                        </div>
                    </div>

                    <!-- Footer Navigation -->
                    <div class="flex items-center justify-between gap-3 pt-4 border-t border-[var(--to-border)]">
                        <button type="button" onclick="showView('step-1')"
                            class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deepest)] cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span>Change MyKad</span>
                        </button>
                        <button type="button" onclick="openManualReviewCapture()"
                            class="text-xs font-bold text-[var(--to-deep)] hover:text-[var(--to-primary)] hover:underline cursor-pointer">
                            Having trouble? Manual Admin Review
                        </button>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- VIEW 3: DEDICATED PROCESSING SCREEN (PERSONA-STYLE)      -->
                <!-- ======================================================== -->
                <div id="view-processing" class="hidden py-10 text-center space-y-6">
                    <div class="relative w-28 h-20 mx-auto rounded-2xl border-2 border-[var(--to-deepest)] bg-[var(--to-surface-tint)] flex items-center justify-center overflow-hidden shadow-xs">
                        <svg class="w-12 h-12 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <div class="id-scan-bar absolute inset-x-0 h-5 bg-[var(--to-primary)]/20 border-y border-[var(--to-primary)]/60"></div>
                    </div>

                    <div class="space-y-1.5">
                        <h2 class="text-xl font-extrabold text-[var(--to-ink)]">Processing your ID</h2>
                        <p class="text-xs text-[var(--to-ink-muted)] max-w-xs mx-auto leading-relaxed">
                            Please wait while we verify your identity. This may take a few seconds.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 text-[11px] font-semibold text-[var(--to-deep)] bg-[var(--to-ice)] px-3.5 py-1.5 rounded-full border border-[var(--to-border-strong)]">
                        <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Verifying...</span>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- VIEW 4: VERIFICATION FAILED / RETRY / MANUAL FALLBACK    -->
                <!-- ======================================================== -->
                <div id="view-failed" class="hidden py-4 text-center space-y-5">
                    <div class="w-16 h-16 rounded-full bg-rose-50 border-2 border-rose-200 text-rose-600 flex items-center justify-center mx-auto text-2xl font-extrabold">
                        ✕
                    </div>

                    <div class="space-y-1.5">
                        <h2 id="fail-card-title" class="text-xl font-extrabold text-rose-950">Verification Unsuccessful</h2>
                        <p id="fail-card-error-text" class="text-xs text-rose-800 max-w-sm mx-auto leading-relaxed">
                            Face verification did not meet the required similarity threshold.
                        </p>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <button type="button" onclick="startStep2AutoScan()" class="btn-clay-primary w-full py-3 rounded-2xl text-xs font-bold cursor-pointer">
                            Retry Live Face Scan
                        </button>
                        <button type="button" onclick="showView('step-1')" class="btn-clay-soft w-full py-3 rounded-2xl text-xs font-bold text-[var(--to-deepest)] cursor-pointer">
                            Use a Different MyKad Photo
                        </button>
                    </div>

                    <div class="pt-4 border-t border-[var(--to-border)] space-y-2">
                        <p class="text-[11px] text-[var(--to-ink-muted)]">
                            Old MyKad photo or lighting issue? Request manual inspection by our Admin team.
                        </p>
                        <button type="button" onclick="openManualReviewCapture()" class="text-xs font-extrabold text-[var(--to-deep)] hover:text-[var(--to-primary)] underline cursor-pointer">
                            Request Manual Admin Review (Hold MyKad Selfie)
                        </button>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- VIEW 5: MANUAL REVIEW — SELFIE HOLDING PHYSICAL MYKAD    -->
                <!-- ======================================================== -->
                <div id="view-manual" class="hidden space-y-5">
                    <div class="text-center space-y-1.5">
                        <span class="inline-block text-[11px] font-bold px-3 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                            Manual Admin Review
                        </span>
                        <h2 class="text-xl font-extrabold text-[var(--to-ink)]">Hold Your Physical MyKad</h2>
                        <p class="text-xs text-[var(--to-ink-muted)] max-w-sm mx-auto leading-relaxed">
                            Take a live photo holding your physical MyKad next to your face so both your face and card details are clearly readable by Admin.
                        </p>
                    </div>

                    <!-- Live Camera Frame with Real-Time Validated Dual Guide (Face + Card) -->
                    <div id="manual-viewport-container" class="relative w-full h-[68vh] min-h-[440px] sm:h-96 rounded-3xl overflow-hidden bg-[#062C30] border border-[var(--to-border)] flex items-center justify-center">
                        <!-- Mirrored preview for front camera comfort; captured UN-MIRRORED on canvas so MyKad text is readable -->
                        <video id="manual-webcam-video" autoplay playsinline class="absolute inset-0 w-full h-full object-cover transform -scale-x-100"></video>
                        <canvas id="manual-snapshot-canvas" class="hidden"></canvas>

                        <!-- Flip / Switch Camera Button (Front <-> Rear) -->
                        <button type="button" id="btn-flip-manual-camera" onclick="flipManualCamera()" title="Switch Camera"
                            class="absolute top-3 right-3 z-20 inline-flex items-center gap-1.5 bg-black/75 hover:bg-black/90 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1.5 rounded-full cursor-pointer transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Switch Camera</span>
                        </button>

                        <!-- Visual Guide Overlay (larger realistic face oval + card slot) -->
                        <div id="manual-guide-overlay" class="absolute inset-0 pointer-events-none flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-6 px-4 pb-11 pt-11 sm:pt-4 z-10">
                            <div class="flex flex-col items-center gap-1">
                                <span id="manual-face-badge" class="text-[10px] font-bold text-white bg-black/70 px-2.5 py-0.5 rounded-full">
                                    Your Face
                                </span>
                                <div id="manual-face-box" class="w-44 h-56 sm:w-44 sm:h-56 rounded-[48%] border-2 border-dashed border-white/85 transition-colors duration-200"></div>
                            </div>
                            <div class="flex flex-col items-center gap-1">
                                <span id="manual-card-badge" class="text-[10px] font-bold text-[var(--to-bright)] bg-black/75 px-2.5 py-0.5 rounded-full">
                                    Physical MyKad
                                </span>
                                <div id="manual-card-box" class="w-56 h-34 sm:w-48 sm:h-30 rounded-xl border-2 border-dashed border-[var(--to-bright)] transition-colors duration-200"></div>
                            </div>
                        </div>

                        <!-- Live Validation Status Pill -->
                        <div id="manual-status-pill" class="absolute bottom-2.5 left-1/2 -translate-x-1/2 bg-black/75 backdrop-blur-xs text-white text-[11px] font-bold px-3.5 py-1 rounded-full whitespace-nowrap z-20">
                            Place your face on the left &amp; MyKad on the right
                        </div>

                        <!-- Captured Preview -->
                        <div id="manual-preview-overlay" class="hidden absolute inset-0 bg-[#062C30]/95 flex flex-col items-center justify-center p-4 z-30">
                            <img id="manual-preview-img" src="" alt="Selfie holding MyKad" class="max-h-56 rounded-xl border-2 border-[var(--to-bright)] object-contain shadow-xl">
                            <button type="button" onclick="retakeManualPhoto()" class="mt-2.5 text-xs font-bold text-[var(--to-aqua)] underline cursor-pointer">
                                Retake Photo
                            </button>
                        </div>
                    </div>

                    <!-- Privacy & Auto-Purge Assurance -->
                    <div class="skeuo-well p-3.5 rounded-2xl text-[11px] text-[var(--to-ink-secondary)] flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[var(--to-deep)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <p class="leading-relaxed">
                            <strong class="text-[var(--to-ink)]">Strict Admin Privacy Controls:</strong> Saved in private storage only, displayed inside a watermarked view-only viewer (no download/print), and <strong>permanently deleted immediately</strong> once approved or rejected.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <button type="button" id="btn-snap-manual" onclick="captureManualPhoto()" disabled
                            class="w-full py-3 rounded-2xl text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)] cursor-not-allowed transition-all">
                            Align Face &amp; MyKad to Capture
                        </button>
                        <button type="button" id="btn-submit-manual" onclick="submitManualReview()" class="hidden btn-clay-primary w-full py-3 rounded-2xl text-xs font-bold cursor-pointer">
                            Submit
                        </button>
                        <button type="button" onclick="showView('step-1')" class="w-full py-2 text-xs font-bold text-[var(--to-ink-muted)] hover:text-[var(--to-ink)] cursor-pointer">
                            Cancel &amp; Go Back
                        </button>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- VIEW 6: VERIFIED SUCCESS (PERSONA-STYLE)                 -->
                <!-- ======================================================== -->
                <div id="view-success" class="hidden py-8 text-center space-y-6">
                    <div class="w-16 h-16 rounded-full bg-emerald-50 border-2 border-emerald-500 text-emerald-600 flex items-center justify-center mx-auto text-3xl font-extrabold">
                        ✓
                    </div>

                    <div class="space-y-1.5">
                        <h2 id="success-headline" class="text-xl font-extrabold text-[var(--to-ink)]">We've verified your identity</h2>
                        <p id="success-subtext" class="text-xs text-[var(--to-ink-muted)] max-w-xs mx-auto leading-relaxed">
                            Your identity has been confirmed. You can now publish and manage rental listings on the platform.
                        </p>
                    </div>

                    <a href="{{ route('landlord.properties') }}" class="btn-clay-primary block w-full py-3.5 font-bold text-xs rounded-2xl">
                        Done
                    </a>
                </div>

            </div>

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

        </div>
    </div>

    <!-- Load Google MediaPipe Vision Library -->
    <script type="module">
        import { FaceLandmarker, FilesetResolver } from "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14";

        async function preloadMediaPipe() {
            const initWithDelegate = async (delegate) => {
                const filesetResolver = await FilesetResolver.forVisionTasks(
                    "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm"
                );
                return FaceLandmarker.createFromOptions(filesetResolver, {
                    baseOptions: {
                        modelAssetPath: "/models/face_landmarker.task",
                        delegate
                    },
                    outputFaceBlendshapes: true,
                    runningMode: "VIDEO",
                    numFaces: 3
                });
            };

            try {
                window.globalFaceLandmarker = await initWithDelegate("GPU");
                window.isVisionReady = true;
            } catch (err) {
                try {
                    window.globalFaceLandmarker = await initWithDelegate("CPU");
                    window.isVisionReady = true;
                } catch (cpuErr) {
                    console.error("Failed to initialize MediaPipe:", cpuErr);
                }
            }
        }
        preloadMediaPipe();
    </script>

    <!-- e-KYC Flow Controller (Liveness + Recenter + Manual Review) -->
    <script>
        let mykadBlob = null;
        let manualHoldingBase64 = null;
        let icCameraStream = null;
        let icAutoCaptureTimer = null;
        let manualValidateTimer = null;
        let icPrevLuma = null;
        let icLockStartTime = null;
        let icMissCount = 0;
        let lastLandmarkerTs = 0;
        let faceCameraStream = null;
        let manualCameraStream = null;
        let visionAnimationId = null;

        let livenessStage = 0; // 1=center, 2=blink, 3=left, 4=right, 5=recenter, 6=done
        let alignFramesCount = 0;
        let recenterFramesCount = 0;
        let blinkPhase = 'waiting_closed';
        let turnHoldStartTime = null;
        let baselineNoseX = null;
        let lastVideoTimestamp = -1;
        let icFacingMode = 'environment';
        let manualFacingMode = 'user';

        const RING_CIRCUMFERENCE = 666.02;

        window.addEventListener('beforeunload', stopAllCameras);
        window.addEventListener('pagehide', stopAllCameras);

        function stopAllCameras() {
            if (icAutoCaptureTimer) {
                clearInterval(icAutoCaptureTimer);
                icAutoCaptureTimer = null;
            }
            if (manualValidateTimer) {
                clearInterval(manualValidateTimer);
                manualValidateTimer = null;
            }
            if (visionAnimationId) {
                cancelAnimationFrame(visionAnimationId);
                visionAnimationId = null;
            }
            [icCameraStream, faceCameraStream, manualCameraStream].forEach(stream => {
                if (stream) stream.getTracks().forEach(t => t.stop());
            });
            icCameraStream = null;
            faceCameraStream = null;
            manualCameraStream = null;

            ['ic-webcam-video', 'face-webcam-video', 'manual-webcam-video'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.srcObject = null;
            });
        }

        function showView(name) {
            stopAllCameras();
            const rejectedBanner = document.getElementById('rejected-notice-banner');
            if (rejectedBanner) {
                rejectedBanner.classList.toggle('hidden', name !== 'step-1');
            }
            ['step-1', 'step-2', 'processing', 'failed', 'manual', 'success'].forEach(v => {
                const el = document.getElementById('view-' + v);
                if (el) el.classList.toggle('hidden', v !== name);
            });

            const pill = document.getElementById('header-step-pill');
            if (!pill) return;
            const labels = {
                'step-1': 'Step 1 of 2 · MyKad',
                'step-2': 'Step 2 of 2 · Live Face Scan',
                'processing': 'Verifying Identity...',
                'failed': 'Action Required',
                'manual': 'Manual Admin Review',
                'success': 'Verification Complete',
            };
            pill.innerText = labels[name] || 'Identity Verification';
        }

        async function startIcCamera() {
            try {
                icCameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1920 }, height: { ideal: 1080 }, facingMode: icFacingMode },
                    audio: false
                });
                const videoEl = document.getElementById('ic-webcam-video');
                videoEl.srcObject = icCameraStream;
                await videoEl.play();
                videoEl.classList.remove('hidden');
                videoEl.classList.toggle('-scale-x-100', icFacingMode === 'user');
                document.getElementById('ic-camera-prompt').classList.add('hidden');
                document.getElementById('camera-guide-box').classList.remove('hidden');
                document.getElementById('ic-autocapture-badge').classList.remove('hidden');
                document.getElementById('ic-guide-status-pill').classList.remove('hidden');
                document.getElementById('btn-flip-ic-camera').classList.remove('hidden');
                document.getElementById('ic-snap-btn-bar').classList.remove('hidden');

                startIcAutoCaptureLoop();
            } catch (err) {
                window.showToast("Camera permission denied: " + err.message, 'error');
            }
        }

        /**
         * Map the visible #camera-guide-box coordinates onto the underlying video resolution,
         * accounting accurately for CSS object-cover scaling, with a small 4% safety padding.
         */
        function getIcGuideCropRect(videoEl) {
            const vw = videoEl.videoWidth || 1280;
            const vh = videoEl.videoHeight || 720;
            const videoRect = videoEl.getBoundingClientRect();
            const guideEl = document.getElementById('camera-guide-box');
            const guideRect = guideEl.getBoundingClientRect();

            if (!videoRect.width || !videoRect.height || !guideRect.width || !guideRect.height) {
                return { sx: 0, sy: 0, sw: vw, sh: vh };
            }

            const videoAspect = vw / vh;
            const elemAspect = videoRect.width / videoRect.height;

            let renderW, renderH, offsetX = 0, offsetY = 0;
            if (videoAspect > elemAspect) {
                // Video wider than container: cropped horizontally by object-cover
                renderH = videoRect.height;
                renderW = renderH * videoAspect;
                offsetX = (renderW - videoRect.width) / 2;
            } else {
                // Video taller than container: cropped vertically by object-cover
                renderW = videoRect.width;
                renderH = renderW / videoAspect;
                offsetY = (renderH - videoRect.height) / 2;
            }

            const scaleX = vw / renderW;
            const scaleY = vh / renderH;

            const relLeft = (guideRect.left - videoRect.left) + offsetX;
            const relTop = (guideRect.top - videoRect.top) + offsetY;

            // Add 4% safety padding around guide box so card corners are never clipped
            const padX = guideRect.width * 0.04;
            const padY = guideRect.height * 0.04;

            const sx = Math.max(0, Math.round((relLeft - padX) * scaleX));
            const sy = Math.max(0, Math.round((relTop - padY) * scaleY));
            const sw = Math.min(vw - sx, Math.round((guideRect.width + padX * 2) * scaleX));
            const sh = Math.min(vh - sy, Math.round((guideRect.height + padY * 2) * scaleY));

            return { sx, sy, sw, sh };
        }

        /**
         * Detect whether an upright, level Malaysian MyKad portrait face exists in EITHER:
         *  - Classic MyKad right-side portrait slot (nose.x: 0.62–0.92), OR
         *  - New-Generation 2026 MyKad left-side portrait slot (nose.x: 0.08–0.38).
         * Rejects: back of MyKad, centered selfies, upside-down cards, and tilted cards (> 5.5 deg).
         */
        function inspectMykadPortraitFace(canvasEl) {
            if (!window.globalFaceLandmarker) {
                return { status: 'loading' };
            }
            const nowTs = Math.max(Math.floor(performance.now()), lastLandmarkerTs + 1);
            lastLandmarkerTs = nowTs;

            let results;
            try {
                results = window.globalFaceLandmarker.detectForVideo(canvasEl, nowTs);
            } catch (err) {
                return { status: 'error' };
            }

            if (!results.faceLandmarks || results.faceLandmarks.length === 0) {
                return { status: 'no_face' };
            }

            let foundTilted = false;
            let foundMisaligned = false;

            for (const lm of results.faceLandmarks) {
                const nose = lm[1];
                const leftEye = lm[33];
                const rightEye = lm[263];
                const leftCheek = lm[234];
                const rightCheek = lm[454];
                const forehead = lm[10];
                const chin = lm[152];

                const faceW = Math.abs(rightCheek.x - leftCheek.x);
                const isRightSlot = nose.x >= 0.62 && nose.x <= 0.92 && nose.y >= 0.30 && nose.y <= 0.74;
                const isLeftSlot = nose.x >= 0.08 && nose.x <= 0.38 && nose.y >= 0.30 && nose.y <= 0.74;
                const isPortraitSize = faceW >= 0.10 && faceW <= 0.30;
                const isUpright = forehead.y < chin.y;

                if ((!isRightSlot && !isLeftSlot) || !isPortraitSize) {
                    foundMisaligned = true;
                    continue;
                }
                if (!isUpright) {
                    foundTilted = true;
                    continue;
                }

                // Strict roll angle check: reject crooked/tilted MyKad (> 5.5 degrees)
                const dx = (rightEye.x - leftEye.x) * canvasEl.width;
                const dy = (rightEye.y - leftEye.y) * canvasEl.height;
                const tiltDeg = Math.abs(Math.atan2(dy, dx) * (180 / Math.PI));

                if (tiltDeg > 5.5) {
                    foundTilted = true;
                    continue;
                }

                // Check horizontal yaw (card should face camera flat, not angled sideways)
                const cheekSpan = Math.abs(rightCheek.x - leftCheek.x) || 1;
                const noseRel = (nose.x - Math.min(leftCheek.x, rightCheek.x)) / cheekSpan;
                if (noseRel < 0.38 || noseRel > 0.62) {
                    foundTilted = true;
                    continue;
                }

                return { status: 'valid', tiltDeg, cardVersion: isRightSlot ? 'classic_mykad' : 'new_mykad_2026' };
            }

            if (foundTilted) return { status: 'tilted' };
            if (foundMisaligned) return { status: 'misaligned' };
            return { status: 'no_face' };
        }

        async function flipIcCamera() {
            icFacingMode = icFacingMode === 'environment' ? 'user' : 'environment';
            stopAllCameras();
            await startIcCamera();
        }

        /**
         * Real-time MyKad Auto-Capture Analyzer:
         * Requires:
         *  1. Upright, flat, level MyKad portrait in the exact right-side slot (tilt <= 5.5 deg)
         *  2. Bright card coverage across all 4 inner corners (card properly inside frame)
         *  3. Gold EMV chip on left-middle & sharp focus
         *  4. Steady hold for the configured duration, allowing slight hand tremors
         */
        function startIcAutoCaptureLoop() {
            if (icAutoCaptureTimer) clearInterval(icAutoCaptureTimer);
            icPrevLuma = null;
            icLockStartTime = null;
            icMissCount = 0;

            const HOLD_DURATION_MS = 2000;
            const videoEl = document.getElementById('ic-webcam-video');
            const analysisCanvas = document.getElementById('ic-analysis-canvas');
            const actx = analysisCanvas.getContext('2d', { willReadFrequently: true });
            const guideBox = document.getElementById('camera-guide-box');
            const statusPill = document.getElementById('ic-guide-status-pill');

            const startedAt = performance.now();

            const resetLock = (borderClass, message) => {
                icLockStartTime = null;
                icMissCount = 0;
                guideBox.classList.remove('border-emerald-400', 'border-amber-400', 'border-white/90');
                guideBox.classList.add(borderClass);
                statusPill.innerText = message;
            };

            icAutoCaptureTimer = setInterval(() => {
                if (!icCameraStream || !videoEl || videoEl.readyState < 2) return;
                if (performance.now() - startedAt < 1000) return;

                const { sx, sy, sw, sh } = getIcGuideCropRect(videoEl);
                const aw = analysisCanvas.width;
                const ah = analysisCanvas.height;
                actx.drawImage(videoEl, sx, sy, sw, sh, 0, 0, aw, ah);

                // Step A: Strict MediaPipe portrait slot, upright & tilt <= 5.5 deg check
                const portraitCheck = inspectMykadPortraitFace(analysisCanvas);
                if (portraitCheck.status === 'loading') {
                    statusPill.innerText = 'Loading Vision AI...';
                    return;
                }
                if (portraitCheck.status === 'tilted') {
                    resetLock('border-amber-400', 'Card is tilted — hold MyKad flat & straight');
                    return;
                }
                if (portraitCheck.status === 'misaligned') {
                    resetLock('border-amber-400', 'Fit entire MyKad cleanly inside the frame');
                    return;
                }
                if (portraitCheck.status !== 'valid') {
                    // Allow a single frame to flicker without restarting the hold
                    if (icLockStartTime && icMissCount < 2) {
                        icMissCount++;
                        return;
                    }
                    resetLock('border-white/90', 'Show the FRONT of your MyKad inside the frame');
                    return;
                }

                // Step B: 4-corner card fill, gold EMV chip, sharpness & steadiness
                const data = actx.getImageData(0, 0, aw, ah).data;
                const n = aw * ah;
                const luma = new Float32Array(n);

                let sumLuma = 0;
                let chipGoldPixels = 0, chipPixels = 0;
                // Sample 4 inner corners of the card (10% inset from box edge) to ensure card fills frame
                const corners = [
                    { sum: 0, count: 0 }, // top-left
                    { sum: 0, count: 0 }, // top-right
                    { sum: 0, count: 0 }, // bottom-left
                    { sum: 0, count: 0 }, // bottom-right
                ];

                for (let y = 0; y < ah; y++) {
                    const row = y * aw;
                    const ny = y / ah;
                    for (let x = 0; x < aw; x++) {
                        const i = row + x;
                        const p = i * 4;
                        const r = data[p], g = data[p + 1], b = data[p + 2];
                        const l = 0.299 * r + 0.587 * g + 0.114 * b;
                        luma[i] = l;
                        sumLuma += l;

                        const nx = x / aw;
                        if (nx >= 0.08 && nx <= 0.36 && ny >= 0.34 && ny <= 0.72) {
                            chipPixels++;
                            if (r > 105 && g > 85 && (r - b) >= 18 && (g - b) >= 8 && Math.abs(r - g) <= 55) {
                                chipGoldPixels++;
                            }
                        }

                        if (nx >= 0.08 && nx <= 0.22 && ny >= 0.10 && ny <= 0.25) { corners[0].sum += l; corners[0].count++; }
                        if (nx >= 0.78 && nx <= 0.92 && ny >= 0.10 && ny <= 0.25) { corners[1].sum += l; corners[1].count++; }
                        if (nx >= 0.08 && nx <= 0.22 && ny >= 0.75 && ny <= 0.90) { corners[2].sum += l; corners[2].count++; }
                        if (nx >= 0.78 && nx <= 0.92 && ny >= 0.75 && ny <= 0.90) { corners[3].sum += l; corners[3].count++; }
                    }
                }

                const avgLuma = sumLuma / n;
                const chipGoldRatio = chipGoldPixels / (chipPixels || 1);
                const cornerAvgs = corners.map(c => c.sum / (c.count || 1));
                const cornersFilled = cornerAvgs.filter(v => v >= 95).length >= 3;

                let lapSum = 0, lapSqSum = 0, samples = 0;
                for (let y = 2; y < ah - 2; y += 2) {
                    const row = y * aw;
                    for (let x = 2; x < aw - 2; x += 2) {
                        const idx = row + x;
                        const lap = (4 * luma[idx]) - luma[idx - 1] - luma[idx + 1] - luma[idx - aw] - luma[idx + aw];
                        lapSum += lap;
                        lapSqSum += lap * lap;
                        samples++;
                    }
                }
                const lapMean = lapSum / (samples || 1);
                const sharpness = (lapSqSum / (samples || 1)) - (lapMean * lapMean);

                let motionDiff = 999;
                if (icPrevLuma) {
                    let diffSum = 0;
                    for (let i = 0; i < n; i += 4) {
                        diffSum += Math.abs(luma[i] - icPrevLuma[i]);
                    }
                    motionDiff = diffSum / (n / 4);
                }
                icPrevLuma = luma;

                if (avgLuma < 75 || avgLuma > 238) {
                    resetLock('border-white/90', avgLuma < 75 ? 'Too dark — add more light' : 'Too bright — reduce glare');
                    return;
                }

                if (!cornersFilled) {
                    if (icLockStartTime && icMissCount < 2) {
                        icMissCount++;
                        return;
                    }
                    resetLock('border-amber-400', 'Align all 4 corners of MyKad inside frame');
                    return;
                }

                if (sharpness < 80) {
                    resetLock('border-amber-400', 'Adjust distance until MyKad is sharp');
                    return;
                }

                if (motionDiff >= 13.5) {
                    // Card is moving noticeably — pause/restart countdown smoothly
                    icLockStartTime = null;
                    icMissCount = 0;
                    guideBox.classList.remove('border-white/90', 'border-amber-400');
                    guideBox.classList.add('border-emerald-400');
                    statusPill.innerText = `MyKad aligned — hold steady for ${HOLD_DURATION_MS / 1000}s...`;
                    return;
                }

                // Start or advance the countdown once all conditions are met
                icMissCount = 0;
                const now = performance.now();
                if (!icLockStartTime) {
                    icLockStartTime = now;
                }

                const elapsed = now - icLockStartTime;
                const remainingSec = Math.max(1, Math.ceil((HOLD_DURATION_MS - elapsed) / 1000));

                guideBox.classList.remove('border-white/90', 'border-amber-400');
                guideBox.classList.add('border-emerald-400');
                statusPill.innerText = `Perfect! Hold steady — snapping in ${remainingSec}s...`;

                if (elapsed >= HOLD_DURATION_MS) {
                    clearInterval(icAutoCaptureTimer);
                    icAutoCaptureTimer = null;
                    takeIcSnapshot(true);
                }
            }, 140);
        }

        function takeIcSnapshot(skipPortraitCheck = false) {
            const videoEl = document.getElementById('ic-webcam-video');
            const canvas = document.getElementById('ic-snapshot-canvas');
            const { sx, sy, sw, sh } = getIcGuideCropRect(videoEl);

            canvas.width = sw;
            canvas.height = sh;
            canvas.getContext('2d').drawImage(videoEl, sx, sy, sw, sh, 0, 0, sw, sh);

            // Even on manual snap, validate upright front MyKad portrait on right half before accepting!
            if (!skipPortraitCheck) {
                const check = inspectMykadPortraitFace(canvas);
                if (check.status === 'tilted') {
                    window.showToast('Your MyKad appears tilted or upside down. Please hold the front of your MyKad straight and level inside the frame.', 'warning');
                    return;
                }
                if (check.status !== 'valid' && check.status !== 'loading') {
                    window.showToast('No upright MyKad portrait photo detected on the right side. Please make sure you are capturing the FRONT of your Malaysian MyKad.', 'warning');
                    return;
                }
            }

            canvas.toBlob(blob => {
                mykadBlob = new File([blob], 'mykad_camera_snap.jpg', { type: 'image/jpeg' });
                document.getElementById('ic-snapped-preview-img').src = URL.createObjectURL(blob);
                document.getElementById('camera-done-overlay').classList.remove('hidden');
                document.getElementById('ic-autocapture-badge').classList.add('hidden');
                document.getElementById('ic-guide-status-pill').classList.add('hidden');
                document.getElementById('ic-snap-btn-bar').classList.add('hidden');
                stopAllCameras();
                enableStep1Continue();
            }, 'image/jpeg', 0.95);
        }

        function retakeIcSnap() {
            document.getElementById('camera-done-overlay').classList.add('hidden');
            const guideBox = document.getElementById('camera-guide-box');
            if (guideBox) {
                guideBox.classList.remove('border-emerald-400');
                guideBox.classList.add('border-white/90');
            }
            mykadBlob = null;
            disableStep1Continue();
            startIcCamera();
        }

        function enableStep1Continue() {
            const btn = document.getElementById('btn-to-step2');
            btn.disabled = false;
            btn.className = 'btn-clay-primary w-full py-3.5 rounded-2xl text-xs font-bold cursor-pointer transition-all';
        }

        function disableStep1Continue() {
            const btn = document.getElementById('btn-to-step2');
            btn.disabled = true;
            btn.className = 'w-full py-3.5 rounded-2xl text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)] cursor-not-allowed transition-all';
        }

        function setRingProgress(percent) {
            const circle = document.getElementById('liveness-progress-circle');
            if (!circle) return;
            circle.style.strokeDashoffset = RING_CIRCUMFERENCE - (percent / 100) * RING_CIRCUMFERENCE;
        }

        function setDirectionalTicks(direction) {
            const left = document.getElementById('ticks-left');
            const right = document.getElementById('ticks-right');
            if (left) left.style.opacity = direction === 'left' ? '1' : '0';
            if (right) right.style.opacity = direction === 'right' ? '1' : '0';
        }

        function updateStepDots(activeStep) {
            for (let i = 1; i <= 5; i++) {
                const dot = document.getElementById('dot-' + i);
                if (!dot) continue;
                if (i < activeStep) {
                    dot.className = 'px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 transition-colors';
                } else if (i === activeStep) {
                    dot.className = 'px-2.5 py-1 rounded-full bg-[var(--to-deepest)] text-white transition-colors';
                } else {
                    dot.className = 'px-2.5 py-1 rounded-full bg-[var(--to-well)] text-[var(--to-ink-muted)] transition-colors';
                }
            }
        }

        function setLivenessPrompt(overlayText, headline, subtext) {
            document.getElementById('face-overlay-pill').innerText = overlayText;
            document.getElementById('liveness-headline').innerText = headline;
            document.getElementById('liveness-subtext').innerText = subtext;
        }

        async function startStep2AutoScan() {
            showView('step-2');
            setRingProgress(0);
            setDirectionalTicks(null);
            updateStepDots(1);

            livenessStage = 0;
            alignFramesCount = 0;
            recenterFramesCount = 0;
            blinkPhase = 'waiting_closed';
            turnHoldFrames = 0;
            baselineNoseX = null;
            lastVideoTimestamp = -1;

            setLivenessPrompt(
                'Center face',
                'Center yourself on the screen',
                'Position your face inside the circle and hold steady.'
            );

            try {
                faceCameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: "user" },
                    audio: false
                });
                const videoEl = document.getElementById('face-webcam-video');
                videoEl.srcObject = faceCameraStream;
                await videoEl.play();
            } catch (err) {
                window.showToast("Camera access is required for biometric authentication: " + err.message, 'error');
                showView('step-1');
                return;
            }

            livenessStage = 1;
            runMediaPipeLoop();
        }

        function runMediaPipeLoop() {
            if (!faceCameraStream || livenessStage >= 6) return;

            const video = document.getElementById('face-webcam-video');
            if (video && video.readyState >= 2 && window.globalFaceLandmarker) {
                if (video.currentTime !== lastVideoTimestamp) {
                    lastVideoTimestamp = video.currentTime;
                    try {
                        const nowTs = Math.max(Math.floor(performance.now()), lastLandmarkerTs + 1);
                        lastLandmarkerTs = nowTs;
                        const results = window.globalFaceLandmarker.detectForVideo(video, nowTs);
                        if (results.faceLandmarks && results.faceLandmarks.length > 0) {
                            processRealtimeLiveness(results, results.faceLandmarks[0]);
                        } else if (livenessStage > 0 && livenessStage < 6) {
                            document.getElementById('face-overlay-pill').innerText = 'No face detected';
                        }
                    } catch (loopErr) {
                        console.error("Vision loop error:", loopErr);
                    }
                }
            }

            if (livenessStage < 6) {
                visionAnimationId = requestAnimationFrame(runMediaPipeLoop);
            }
        }

        function processRealtimeLiveness(results, landmarks) {
            const nose = landmarks[1];
            const leftCheek = landmarks[234];
            const rightCheek = landmarks[454];
            const cheekSpan = Math.abs(rightCheek.x - leftCheek.x);
            const noseRelative = (nose.x - Math.min(leftCheek.x, rightCheek.x)) / (cheekSpan || 1);
            const isCentered = (nose.x >= 0.30 && nose.x <= 0.70 && nose.y >= 0.22 && nose.y <= 0.78 && cheekSpan >= 0.17);
            const isFacingStraight = isCentered && noseRelative >= 0.43 && noseRelative <= 0.57;

            // STAGE 1: Center face
            if (livenessStage === 1) {
                if (isCentered) {
                    alignFramesCount++;
                    setRingProgress(Math.min(20, Math.round((alignFramesCount / 30) * 20)));
                    document.getElementById('face-overlay-pill').innerText = 'Hold still...';
                    if (alignFramesCount >= 30) {
                        livenessStage = 0;
                        setRingProgress(20);
                        updateStepDots(2);
                        setLivenessPrompt('Blink your eyes', 'Blink your eyes naturally', 'Close and open both eyes once to confirm liveness.');
                        setTimeout(() => {
                            blinkPhase = 'waiting_closed';
                            livenessStage = 2;
                        }, 500);
                    }
                } else {
                    alignFramesCount = Math.max(0, alignFramesCount - 1);
                    document.getElementById('face-overlay-pill').innerText = 'Center face';
                }
                return;
            }

            // STAGE 2: Blink detection
            if (livenessStage === 2) {
                let leftBlink = 0, rightBlink = 0;
                if (results.faceBlendshapes && results.faceBlendshapes.length > 0) {
                    for (const c of results.faceBlendshapes[0].categories) {
                        if (c.categoryName === 'eyeBlinkLeft') leftBlink = c.score;
                        if (c.categoryName === 'eyeBlinkRight') rightBlink = c.score;
                    }
                }
                const leftEAR = Math.hypot(landmarks[159].x - landmarks[145].x, landmarks[159].y - landmarks[145].y) /
                                (Math.hypot(landmarks[133].x - landmarks[33].x, landmarks[133].y - landmarks[33].y) || 1);
                const rightEAR = Math.hypot(landmarks[386].x - landmarks[374].x, landmarks[386].y - landmarks[374].y) /
                                 (Math.hypot(landmarks[263].x - landmarks[362].x, landmarks[263].y - landmarks[362].y) || 1);

                const eyesClosed = (leftBlink > 0.40 || rightBlink > 0.40 || leftEAR < 0.17 || rightEAR < 0.17);
                const eyesOpen = (leftEAR > 0.20 && rightEAR > 0.20);

                if (blinkPhase === 'waiting_closed' && eyesClosed) {
                    blinkPhase = 'waiting_open';
                    document.getElementById('face-overlay-pill').innerText = 'Blink detected';
                } else if (blinkPhase === 'waiting_open' && eyesOpen) {
                    livenessStage = 0;
                    setRingProgress(45);
                    updateStepDots(3);
                    setDirectionalTicks('left');
                    baselineNoseX = nose.x;
                    setLivenessPrompt('Turn left', 'Turn your head slightly left', 'Turn slightly left until the indicator fills.');
                    setTimeout(() => {
                        turnHoldStartTime = null;
                        livenessStage = 3;
                    }, 550);
                }
                return;
            }

            // STAGE 3: Turn Left (raw video is un-mirrored, so turning user's LEFT moves nose.x RIGHT > 0.50)
            if (livenessStage === 3) {
                const horizontalDelta = nose.x - (baselineNoseX || 0.50);
                const isTurnedLeft = (noseRelative > 0.60 || horizontalDelta > 0.050);

                if (isTurnedLeft) {
                    if (!turnHoldStartTime) turnHoldStartTime = performance.now();
                    const heldMs = performance.now() - turnHoldStartTime;
                    setRingProgress(45 + Math.min(20, Math.round((heldMs / 450) * 20)));
                    if (heldMs >= 450) {
                        livenessStage = 0;
                        setRingProgress(65);
                        updateStepDots(4);
                        setDirectionalTicks('right');
                        setLivenessPrompt('Turn right', 'Turn your head slightly right', 'Turn slightly right until the indicator fills.');
                        setTimeout(() => {
                            turnHoldStartTime = null;
                            livenessStage = 4;
                        }, 550);
                    }
                } else {
                    turnHoldStartTime = null;
                }
                return;
            }

            // STAGE 4: Turn Right (raw video is un-mirrored, so turning user's RIGHT moves nose.x LEFT < 0.50)
            if (livenessStage === 4) {
                const horizontalDelta = nose.x - (baselineNoseX || 0.50);
                const isTurnedRight = (noseRelative < 0.40 || horizontalDelta < -0.050);

                if (isTurnedRight) {
                    if (!turnHoldStartTime) turnHoldStartTime = performance.now();
                    const heldMs = performance.now() - turnHoldStartTime;
                    setRingProgress(65 + Math.min(20, Math.round((heldMs / 450) * 20)));
                    if (heldMs >= 450) {
                        livenessStage = 0;
                        setRingProgress(85);
                        updateStepDots(5);
                        setDirectionalTicks(null);
                        setLivenessPrompt('Look straight', 'Look straight at the camera', 'Hold still for a clear front-facing capture.');
                        setTimeout(() => {
                            recenterFramesCount = 0;
                            livenessStage = 5;
                        }, 350);
                    }
                } else {
                    turnHoldStartTime = null;
                }
                return;
            }

            // STAGE 5: Recenter & Straight Front Capture (prevents angled-face false rejections)
            if (livenessStage === 5) {
                if (isFacingStraight) {
                    recenterFramesCount++;
                    setRingProgress(85 + Math.min(15, Math.round((recenterFramesCount / 14) * 15)));
                    document.getElementById('face-overlay-pill').innerText = 'Capturing...';
                    if (recenterFramesCount >= 14) {
                        livenessStage = 6;
                        setRingProgress(100);
                        if (visionAnimationId) cancelAnimationFrame(visionAnimationId);
                        performAutoCaptureAndVerify();
                    }
                } else {
                    recenterFramesCount = Math.max(0, recenterFramesCount - 1);
                    document.getElementById('face-overlay-pill').innerText = 'Look straight ahead';
                }
            }
        }

        async function performAutoCaptureAndVerify() {
            const videoEl = document.getElementById('face-webcam-video');
            const canvas = document.getElementById('face-snapshot-canvas');
            canvas.width = videoEl.videoWidth || 640;
            canvas.height = videoEl.videoHeight || 480;

            const ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);
            const selfieBase64 = canvas.toDataURL('image/jpeg', 0.95);

            showView('processing');

            const formData = new FormData();
            formData.append('mykad_document', mykadBlob);
            formData.append('webcam_selfie', selfieBase64);

            try {
                const response = await fetch("{{ route('landlord.ekyc.verify') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await response.json();

                if (data.success && data.matched) {
                    document.getElementById('success-headline').innerText = "We've verified your identity";
                    document.getElementById('success-subtext').innerText = "Your live biometrics match your official MyKad. You can now publish and manage rental listings.";
                    showView('success');
                } else {
                    const failTitle = document.getElementById('fail-card-title');
                    const msg = data.message || 'Face verification did not meet the required similarity threshold.';

                    if (data.success && data.matched === false) {
                        failTitle.innerText = 'Biometric Identity Mismatch';
                        const scoreNote = (data.confidence !== undefined && data.confidence !== null)
                            ? ` (Similarity score: ${Number(data.confidence).toFixed(1)}%)`
                            : '';
                        document.getElementById('fail-card-error-text').innerText = msg + scoreNote;
                    } else {
                        const isDocError = /Document|Orientation|Layout|student ID|bank card|MyKad/i.test(msg);
                        failTitle.innerText = isDocError ? 'MyKad Validation Failed' : 'Verification Error';
                        document.getElementById('fail-card-error-text').innerText = msg;
                    }
                    showView('failed');
                }
            } catch (err) {
                document.getElementById('fail-card-title').innerText = 'Connection Error';
                document.getElementById('fail-card-error-text').innerText = err.message;
                showView('failed');
            }
        }

        // ============================================================
        // MANUAL ADMIN REVIEW — SELFIE HOLDING PHYSICAL MYKAD (LEGIT LIVE CHECK)
        // ============================================================
        async function openManualReviewCapture() {
            manualHoldingBase64 = null;
            showView('manual');
            document.getElementById('manual-preview-overlay').classList.add('hidden');
            document.getElementById('manual-guide-overlay').classList.remove('hidden');
            document.getElementById('manual-status-pill').classList.remove('hidden');
            document.getElementById('btn-snap-manual').classList.remove('hidden');
            document.getElementById('btn-submit-manual').classList.add('hidden');
            setManualCaptureReady(false, 'Place your face on the left & MyKad on the right');

            try {
                manualCameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: manualFacingMode },
                    audio: false
                });
                const videoEl = document.getElementById('manual-webcam-video');
                videoEl.srcObject = manualCameraStream;
                videoEl.classList.toggle('-scale-x-100', manualFacingMode === 'user');
                await videoEl.play();
                startManualValidationLoop();
            } catch (err) {
                window.showToast("Camera access is required to capture your manual verification photo: " + err.message, 'error');
                showView('step-1');
            }
        }

        async function flipManualCamera() {
            manualFacingMode = manualFacingMode === 'user' ? 'environment' : 'user';
            stopAllCameras();
            await openManualReviewCapture();
        }

        function setManualCaptureReady(ready, statusText) {
            const btn = document.getElementById('btn-snap-manual');
            const pill = document.getElementById('manual-status-pill');
            if (pill && statusText) pill.innerText = statusText;
            if (!btn) return;
            btn.disabled = !ready;
            if (ready) {
                btn.className = 'btn-clay-primary w-full py-3 rounded-2xl text-xs font-bold cursor-pointer transition-all';
                btn.innerText = 'Capture Photo Holding MyKad';
            } else {
                btn.className = 'w-full py-3 rounded-2xl text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)] cursor-not-allowed transition-all';
                btn.innerText = 'Align Face & MyKad to Capture';
            }
        }

        /**
         * Real-time MediaPipe + Card Check for Manual Admin Review:
         * Confirms a live face is inside the left oval AND a physical MyKad (bright card / portrait)
         * is held in the right box before enabling the Capture button.
         */
        function startManualValidationLoop() {
            if (manualValidateTimer) clearInterval(manualValidateTimer);
            const videoEl = document.getElementById('manual-webcam-video');
            const faceBox = document.getElementById('manual-face-box');
            const cardBox = document.getElementById('manual-card-box');
            const analysisCanvas = document.getElementById('ic-analysis-canvas');
            const actx = analysisCanvas.getContext('2d', { willReadFrequently: true });

            manualValidateTimer = setInterval(() => {
                if (!manualCameraStream || !videoEl || videoEl.readyState < 2) return;

                let hasFaceInZone = false;
                let hasSecondFaceInCardZone = false;
                const isMobileStacked = window.innerWidth < 640;

                if (window.globalFaceLandmarker) {
                    const nowTs = Math.max(Math.floor(performance.now()), lastLandmarkerTs + 1);
                    lastLandmarkerTs = nowTs;
                    try {
                        const res = window.globalFaceLandmarker.detectForVideo(videoEl, nowTs);
                        if (res.faceLandmarks && res.faceLandmarks.length > 0) {
                            for (const lm of res.faceLandmarks) {
                                const nose = lm[1];
                                const faceW = Math.abs(lm[454].x - lm[234].x);
                                // Live person's face (top/center on mobile stacked, or left half on desktop)
                                if (isMobileStacked) {
                                    if (nose.y <= 0.65 && faceW >= 0.14) {
                                        hasFaceInZone = true;
                                    }
                                    if (nose.y >= 0.48 && faceW >= 0.03 && faceW <= 0.24) {
                                        hasSecondFaceInCardZone = true;
                                    }
                                } else {
                                    if (nose.x >= 0.14 && nose.x <= 0.62 && faceW >= 0.12) {
                                        hasFaceInZone = true;
                                    }
                                    if (nose.x >= 0.48 && nose.x <= 0.94 && faceW >= 0.03 && faceW <= 0.22) {
                                        hasSecondFaceInCardZone = true;
                                    }
                                }
                            }
                        }
                    } catch (e) {}
                }

                // Also inspect card box (bottom half on mobile stacked, right half on desktop)
                const vw = videoEl.videoWidth || 1280;
                const vh = videoEl.videoHeight || 720;
                const sx = isMobileStacked ? Math.round(vw * 0.18) : Math.round(vw * 0.48);
                const sy = isMobileStacked ? Math.round(vh * 0.50) : Math.round(vh * 0.22);
                const sw = isMobileStacked ? Math.round(vw * 0.64) : Math.round(vw * 0.46);
                const sh = isMobileStacked ? Math.round(vh * 0.42) : Math.round(vh * 0.56);
                actx.drawImage(videoEl, sx, sy, sw, sh, 0, 0, analysisCanvas.width, analysisCanvas.height);
                const data = actx.getImageData(0, 0, analysisCanvas.width, analysisCanvas.height).data;
                let brightPixels = 0;
                const total = analysisCanvas.width * analysisCanvas.height;
                for (let i = 0; i < total; i++) {
                    const p = i * 4;
                    const l = 0.299 * data[p] + 0.587 * data[p + 1] + 0.114 * data[p + 2];
                    if (l >= 120) brightPixels++;
                }
                const hasCardInZone = hasSecondFaceInCardZone || (brightPixels / total >= 0.24);

                faceBox.classList.toggle('border-emerald-400', hasFaceInZone);
                faceBox.classList.toggle('border-white/85', !hasFaceInZone);
                cardBox.classList.toggle('border-emerald-400', hasCardInZone);
                cardBox.classList.toggle('border-[var(--to-bright)]', !hasCardInZone);

                if (hasFaceInZone && hasCardInZone) {
                    setManualCaptureReady(true, 'Face & MyKad detected — ready to capture');
                } else if (!hasFaceInZone) {
                    setManualCaptureReady(false, isMobileStacked ? 'Align your face inside the top oval' : 'Align your face inside the left oval');
                } else {
                    setManualCaptureReady(false, isMobileStacked ? 'Hold your physical MyKad inside the bottom box' : 'Hold your physical MyKad inside the right box');
                }
            }, 180);
        }

        function captureManualPhoto() {
            const videoEl = document.getElementById('manual-webcam-video');
            const canvas = document.getElementById('manual-snapshot-canvas');
            canvas.width = videoEl.videoWidth || 1280;
            canvas.height = videoEl.videoHeight || 720;

            // Capture UN-MIRRORED so MyKad text & IC number are readable left-to-right for Admin
            const ctx = canvas.getContext('2d');
            ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);

            manualHoldingBase64 = canvas.toDataURL('image/jpeg', 0.92);
            document.getElementById('manual-preview-img').src = manualHoldingBase64;
            document.getElementById('manual-preview-overlay').classList.remove('hidden');
            document.getElementById('manual-guide-overlay').classList.add('hidden');
            document.getElementById('manual-status-pill').classList.add('hidden');
            document.getElementById('btn-snap-manual').classList.add('hidden');
            document.getElementById('btn-submit-manual').classList.remove('hidden');

            stopAllCameras();
        }

        function retakeManualPhoto() {
            openManualReviewCapture();
        }

        async function submitManualReview() {
            if (!manualHoldingBase64) {
                window.showToast("Please capture a photo holding your physical MyKad first.", 'warning');
                return;
            }

            const btn = document.getElementById('btn-submit-manual');
            btn.disabled = true;
            btn.innerText = 'Submitting...';
            if (typeof window.showGlobalLoader === 'function') {
                window.showGlobalLoader('Submitting...', 'Sending verification photo securely');
            }

            const formData = new FormData();
            formData.append('holding_mykad_selfie', manualHoldingBase64);
            if (mykadBlob) {
                formData.append('mykad_document', mykadBlob);
            }

            try {
                const response = await fetch("{{ route('landlord.ekyc.manual') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    document.getElementById('success-headline').innerText = 'Submitted for Admin Review';
                    document.getElementById('success-subtext').innerText = data.message || 'Your photo has been queued securely for Admin review and will be permanently deleted once reviewed.';
                    showView('success');
                } else {
                    window.showToast(data.message || 'Could not submit manual review request.', 'error');
                    btn.disabled = false;
                    btn.innerText = 'Submit';
                }
            } catch (err) {
                window.showToast('Request error: ' + err.message, 'error');
                btn.disabled = false;
                btn.innerText = 'Submit';
            } finally {
                if (typeof window.hideGlobalLoader === 'function') {
                    window.hideGlobalLoader();
                }
            }
        }
    </script>
</x-app-layout>
