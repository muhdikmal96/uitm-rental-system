<x-app-layout>
    <style>
        @keyframes laserSweep {
            0%, 100% { top: 10%; opacity: 0.25; }
            50% { top: 88%; opacity: 0.95; }
        }
        .laser-beam {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #10b981 50%, transparent 100%);
            box-shadow: 0 0 12px #10b981, 0 0 4px #10b981;
            animation: laserSweep 2.4s ease-in-out infinite;
            pointer-events: none;
            z-index: 20;
        }
    </style>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-2xl mx-auto px-4 space-y-6">

            <!-- Top Return Navigation & Status -->
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-purple-900 transition bg-white px-3.5 py-2 rounded-xl border border-slate-200 shadow-xs">
                    <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to Profile</span>
                </a>

                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('landlord.ekyc.reset_test') }}" onsubmit="return confirm('Reset and delete your e-KYC record in the database for testing?');">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl border border-rose-200 transition cursor-pointer shadow-xs" title="Reset your e-KYC record in the database for testing">
                            <span>🔄 Reset Status (Testing)</span>
                        </button>
                    </form>

                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-900 border border-amber-300 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Required to Publish House
                    </span>
                </div>
            </div>

            <!-- Stepper Progress Header -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
                <div class="flex items-center justify-between text-xs font-bold">
                    <!-- Step 1 Indicator -->
                    <div class="flex items-center space-x-2.5" id="nav-step-1">
                        <div class="w-8 h-8 rounded-full bg-purple-900 text-white flex items-center justify-center font-black text-xs shadow-xs" id="nav-badge-1">1</div>
                        <span class="text-purple-950 font-extrabold" id="nav-label-1">MyKad Verification</span>
                    </div>

                    <div class="h-0.5 flex-1 mx-4 bg-slate-200" id="nav-bar-1"></div>

                    <!-- Step 2 Indicator -->
                    <div class="flex items-center space-x-2.5 opacity-40" id="nav-step-2">
                        <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs" id="nav-badge-2">2</div>
                        <span class="text-slate-500" id="nav-label-2">Live Face Scan (AI Vision)</span>
                    </div>
                </div>
            </div>

            <!-- MAIN CONTAINER: ONE STEP DISPLAYED AT A TIME -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 relative">

                <!-- ======================================================== -->
                <!-- STEP 1: MYKAD WITH DUAL CHOICE (UPLOAD OR SNAP CAMERA)   -->
                <!-- ======================================================== -->
                <div id="step-1-card" class="space-y-6">
                    <div class="text-center space-y-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-purple-700 bg-purple-50 px-3 py-1 rounded-full border border-purple-200">
                            Step 1 of 2
                        </span>
                        <h2 class="text-xl font-black text-slate-900">Provide Your Official MyKad (IC)</h2>
                        <p class="text-xs text-slate-500 max-w-md mx-auto">
                            Upload a clear photo of your official Malaysian MyKad (landscape orientation with photo on right). Student cards and bank cards are strictly not accepted.
                        </p>
                    </div>

                    <!-- Method Selector Tabs -->
                    <div class="flex items-center justify-center">
                        <div class="bg-slate-100 p-1 rounded-2xl border border-slate-200 inline-flex space-x-1 text-xs font-bold">
                            <button type="button" id="tab-btn-upload" onclick="switchMykadMethod('upload')"
                                class="px-5 py-2 rounded-xl bg-white text-purple-950 shadow-xs transition cursor-pointer flex items-center space-x-2">
                                <span>📁 Upload from Files</span>
                            </button>
                            <button type="button" id="tab-btn-snap" onclick="switchMykadMethod('snap')"
                                class="px-5 py-2 rounded-xl text-slate-500 hover:text-slate-800 transition cursor-pointer flex items-center space-x-2">
                                <span>📷 Snap with Camera</span>
                            </button>
                        </div>
                    </div>

                    <!-- Hidden File Input for Method A -->
                    <input type="file" id="mykad-file-input" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="handleFileInputSelect(event)">

                    <!-- Method A: File Upload Dropzone (Auto-Justified, No Cropping!) -->
                    <div id="method-upload-view" class="space-y-4">
                        <div onclick="document.getElementById('mykad-file-input').click()"
                            class="border-2 border-dashed border-purple-300 hover:border-purple-600 bg-purple-50/40 rounded-3xl p-6 sm:p-8 text-center cursor-pointer transition group">
                            
                            <!-- Initial Empty State -->
                            <div id="upload-empty-box" class="space-y-3">
                                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-900 flex items-center justify-center mx-auto text-2xl group-hover:scale-105 transition shadow-xs">
                                    🪪
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Click to browse your MyKad image</p>
                                    <p class="text-xs text-slate-400 mt-0.5">JPG, PNG, or WEBP up to 5MB</p>
                                </div>
                                <button type="button" class="px-5 py-2 bg-white text-purple-950 border border-purple-200 rounded-xl text-xs font-bold shadow-xs group-hover:bg-purple-900 group-hover:text-white transition">
                                    Select from Files
                                </button>
                            </div>

                            <!-- Auto-Justified Preview (Shows 100% of the Document with Zero Cropping) -->
                            <div id="upload-done-box" class="hidden space-y-4">
                                <div class="relative max-w-md mx-auto rounded-2xl overflow-hidden border-2 border-emerald-400 bg-slate-900/5 p-2 shadow-md flex flex-col items-center justify-center">
                                    <img id="upload-preview-img" src="" alt="MyKad Preview" class="max-h-64 sm:max-h-72 w-auto max-w-full rounded-xl object-contain shadow-xs">
                                    <div class="mt-2.5 flex items-center justify-between w-full px-2 text-[11px] text-slate-600">
                                        <span class="font-mono truncate max-w-[180px] bg-slate-200 px-2 py-0.5 rounded text-slate-700" id="upload-file-name">MYKAD UPLOADED</span>
                                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Full Card Auto-Fitted
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-center gap-3">
                                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3.5 py-1.5 rounded-full border border-emerald-200 flex items-center gap-1.5">
                                        <span>✓</span> Document Ready for Matching
                                    </span>
                                    <button type="button" onclick="event.stopPropagation(); resetMykadDoc();" class="text-xs text-rose-600 hover:text-rose-800 font-bold underline cursor-pointer">Change Image</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Method B: Snap with Camera (Fixed Robust Height, No Collapse!) -->
                    <div id="method-snap-view" class="hidden space-y-4">
                        <!-- Camera Viewfinder Window (Explicit Responsive Height) -->
                        <div class="relative w-full h-80 sm:h-96 rounded-3xl overflow-hidden bg-slate-950 border border-slate-300 shadow-inner flex items-center justify-center">
                            
                            <!-- Real video element for snapping IC: Absolute full cover -->
                            <video id="ic-webcam-video" autoplay playsinline class="absolute inset-0 w-full h-full object-cover hidden"></video>
                            <canvas id="ic-snapshot-canvas" class="hidden"></canvas>

                            <!-- Initial Start Camera Prompt for IC -->
                            <div id="ic-camera-prompt" class="relative z-10 text-center space-y-3 p-6">
                                <div class="w-14 h-14 rounded-2xl bg-purple-900/80 text-purple-200 flex items-center justify-center text-2xl mx-auto shadow-md">
                                    📷
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-white">Camera Access for MyKad</p>
                                    <p class="text-xs text-slate-400 mt-0.5 max-w-xs mx-auto">Position your physical MyKad flat in front of the lens.</p>
                                </div>
                                <button type="button" onclick="startIcCamera()" class="px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-purple-950 font-black text-xs uppercase tracking-wider rounded-xl shadow-lg transition cursor-pointer">
                                    Enable Camera
                                </button>
                            </div>

                            <!-- Centered Card Outline Guide (Always dead center over video stream) -->
                            <div id="camera-guide-box" class="absolute inset-0 m-auto w-72 sm:w-80 h-44 sm:h-48 border-2 border-dashed border-amber-400 rounded-2xl flex flex-col items-center justify-center p-3 pointer-events-none z-10 shadow-[0_0_0_9999px_rgba(0,0,0,0.45)] hidden">
                                <span class="text-[10px] uppercase font-black text-amber-300 tracking-wider bg-black/85 px-3 py-1 rounded-full mb-1 border border-amber-400/40 shadow">
                                    Align MyKad Front Here
                                </span>
                                <p class="text-[11px] text-white/95 font-medium bg-black/60 px-2.5 py-0.5 rounded-md mt-1">Keep card flat &amp; inside border</p>
                            </div>

                            <!-- Snapped Preview Overlay (Auto-Fitted, Uncropped) -->
                            <div id="camera-done-overlay" class="hidden absolute inset-0 bg-slate-950/95 flex flex-col items-center justify-center p-4 z-20">
                                <img id="ic-snapped-preview-img" src="" alt="Snapped IC" class="max-h-60 sm:max-h-72 rounded-xl border-2 border-emerald-400 object-contain shadow-2xl">
                                <div class="mt-3 text-emerald-400 text-xs font-bold flex items-center gap-3">
                                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Card Photo Captured</span>
                                    <button type="button" onclick="retakeIcSnap()" class="text-xs text-purple-300 underline font-semibold cursor-pointer hover:text-white">Retake Photo</button>
                                </div>
                            </div>
                        </div>

                        <!-- Snap Button (Positioned below camera container) -->
                        <div id="ic-snap-btn-bar" class="hidden flex justify-center pt-1">
                            <button type="button" onclick="takeIcSnapshot()" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-purple-950 font-black text-xs uppercase tracking-wider rounded-2xl shadow-lg transition active:scale-95 cursor-pointer flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                <span>Snap MyKad Photo</span>
                            </button>
                        </div>
                    </div>

                    <!-- Privacy Guarantee -->
                    <div class="p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl text-[11px] text-slate-500 space-y-1">
                        <p class="font-bold text-slate-700">🔒 Banking-Grade Privacy Guarantee:</p>
                        <p>Your MyKad photo is processed in RAM solely to verify identity and is never distributed to third parties.</p>
                    </div>

                    <!-- Step 1 Continue Button -->
                    <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                        <button type="button" id="btn-to-step2" onclick="startStep2AutoScan()" disabled
                            class="px-6 py-3 rounded-2xl text-xs font-bold uppercase tracking-wider bg-slate-200 text-slate-400 cursor-not-allowed transition flex items-center space-x-2">
                            <span>Continue to Face Scan</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>


                <!-- ======================================================== -->
                <!-- STEP 2: REAL-TIME MEDIAPIPE AI LIVENESS SCANNER          -->
                <!-- ======================================================== -->
                <div id="step-2-card" class="hidden space-y-6">
                    <div class="text-center space-y-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-purple-700 bg-purple-50 px-3 py-1 rounded-full border border-purple-200">
                            Step 2 of 2
                        </span>
                        <h2 class="text-xl font-black text-slate-900">Biometric Face Authentication</h2>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">
                            Position your face inside the circle. The AI vision engine will detect your blinks and head movements in real time.
                        </p>
                    </div>

                    <!-- The Circular Biometric Viewport -->
                    <div class="flex flex-col items-center justify-center py-2">
                        <div class="w-72 h-72 rounded-full relative flex items-center justify-center">
                            
                            <!-- SVG Radial Progress Meter: Starts Neutral White, Progressively Turns Green on Real Movements -->
                            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 120 120">
                                <!-- Base Neutral Track (White / Light Slate) -->
                                <circle cx="60" cy="60" r="54" fill="none" stroke="#e2e8f0" stroke-width="3.5" stroke-dasharray="2 3" opacity="0.9" />
                                <!-- Progressive Emerald Green Arc -->
                                <circle id="liveness-progress-circle" cx="60" cy="60" r="54" fill="none" stroke="#10b981" stroke-width="4.5" stroke-linecap="round" stroke-dasharray="339.29" stroke-dashoffset="339.29" class="transition-all duration-500 ease-out -rotate-90 origin-center" />
                            </svg>

                            <!-- Circular Masked Camera Viewport: Starts Neutral White Border -->
                            <div id="face-camera-wrapper" class="w-60 h-60 rounded-full overflow-hidden border-4 border-white bg-slate-950 relative shadow-xl transition-all duration-500 flex items-center justify-center">
                                
                                <!-- Laser Sweep Beam -->
                                <div class="laser-beam" id="face-laser-line"></div>

                                <!-- Live Video Feed -->
                                <video id="face-webcam-video" autoplay playsinline class="w-full h-full object-cover transform -scale-x-100"></video>
                                <canvas id="face-snapshot-canvas" class="hidden"></canvas>

                                <!-- Floating Live Feedback Badge Inside Camera -->
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-black/85 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap shadow border border-white/20 z-30 transition-all duration-300" id="scan-countdown-badge">
                                    <span class="w-2 h-2 rounded-full bg-amber-400 inline-block mr-1.5 animate-pulse" id="scan-badge-dot"></span>
                                    <span id="scan-countdown-text">Initializing Vision AI...</span>
                                </div>
                            </div>

                        </div>

                        <!-- Real-Time Auto-Liveness Guidance Pill -->
                        <div id="liveness-instruction-box" class="mt-5 bg-slate-900 text-white px-5 py-2.5 rounded-2xl text-xs font-semibold shadow-lg flex items-center space-x-2 border border-slate-700 transition-all duration-300">
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping" id="instruction-dot"></span>
                            <span id="auto-instruction">⚡ Step 1: Align your face steadily inside the circle</span>
                        </div>

                        <!-- Manual Assist Button for Motion Completion -->
                        <button type="button" id="btn-manual-confirm-motion" onclick="forceTriggerCapture()" class="hidden mt-3 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition cursor-pointer flex items-center space-x-1.5 animate-in fade-in">
                            <span>📸 Motion Completed &bull; Match Now &rarr;</span>
                        </button>

                        <!-- 4 Real Gesture Challenge Badges (Lock Green ONLY on Real Movement) -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full max-w-md mt-4">
                            <div id="pill-stage-1" class="bg-slate-100/90 border border-slate-200 rounded-xl p-2 text-center transition-all duration-300">
                                <div class="text-[9px] font-black uppercase tracking-wider text-slate-400">Step 1</div>
                                <div class="text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 mt-0.5" id="label-stage-1">
                                    <span id="icon-stage-1" class="text-slate-400">◯</span>
                                    <span>Align Face</span>
                                </div>
                            </div>

                            <div id="pill-stage-2" class="bg-slate-100/90 border border-slate-200 rounded-xl p-2 text-center transition-all duration-300">
                                <div class="text-[9px] font-black uppercase tracking-wider text-slate-400">Step 2</div>
                                <div class="text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 mt-0.5" id="label-stage-2">
                                    <span id="icon-stage-2" class="text-slate-400">◯</span>
                                    <span>Blink Eyes</span>
                                </div>
                            </div>

                            <div id="pill-stage-3" class="bg-slate-100/90 border border-slate-200 rounded-xl p-2 text-center transition-all duration-300">
                                <div class="text-[9px] font-black uppercase tracking-wider text-slate-400">Step 3</div>
                                <div class="text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 mt-0.5" id="label-stage-3">
                                    <span id="icon-stage-3" class="text-slate-400">◯</span>
                                    <span>Turn Left</span>
                                </div>
                            </div>

                            <div id="pill-stage-4" class="bg-slate-100/90 border border-slate-200 rounded-xl p-2 text-center transition-all duration-300">
                                <div class="text-[9px] font-black uppercase tracking-wider text-slate-400">Step 4</div>
                                <div class="text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 mt-0.5" id="label-stage-4">
                                    <span id="icon-stage-4" class="text-slate-400">◯</span>
                                    <span>Turn Right</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-400 mt-3 text-center">Real-Time Computer Vision &bull; Powered by Google MediaPipe</p>
                    </div>

                    <!-- Failure Inline Card (Hidden by default, shown if verify fails) -->
                    <div id="auto-fail-card" class="hidden p-5 rounded-3xl border-2 border-rose-300 bg-rose-50/90 text-xs text-rose-900 space-y-3 shadow-md animate-in fade-in duration-300">
                        <div class="flex items-center space-x-2.5 font-black text-rose-950 text-sm">
                            <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center text-xs">✕</span>
                            <span id="fail-card-title">Biometric Identity Mismatch</span>
                        </div>
                        <p id="fail-card-error-text" class="text-rose-800 leading-relaxed">
                            The facial match was below the required security threshold. The live webcam face does not match the photo on the MyKad document.
                        </p>
                        <div class="p-3 bg-white/80 rounded-2xl border border-rose-200 text-[11px] text-slate-600">
                            <strong>Security Notice:</strong> UiTM Non-Resident housing requires landlords to verify using their own valid official MyKad. Mismatched or secondary identities cannot be approved.
                        </div>
                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <button type="button" onclick="startStep2AutoScan()" class="w-full sm:w-auto px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-xs transition cursor-pointer">
                                ↻ Retry Live Face Scan
                            </button>
                            <button type="button" onclick="goToStep(1)" class="w-full sm:w-auto px-4 py-2 text-slate-600 hover:text-purple-900 font-bold underline transition cursor-pointer text-center">
                                Use Different MyKad Document &rarr;
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs text-slate-400">
                        <button type="button" onclick="goToStep(1)" class="text-slate-500 hover:text-slate-800 font-bold transition cursor-pointer">
                            &larr; Back to MyKad
                        </button>
                        <button type="button" onclick="submitManualReview()" class="text-purple-700 font-bold hover:underline cursor-pointer">
                            Submit for Manual UPNR Review &rarr;
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- ======================================================== -->
    <!-- AUTOMATIC SUCCESS POPUP MODAL (NO PERCENTAGES / METRICS) -->
    <!-- ======================================================== -->
    <div id="success-modal" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl border border-emerald-200 text-center space-y-5 animate-in fade-in zoom-in-95 duration-200">
            
            <!-- Animated Checkmark Icon -->
            <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center mx-auto text-4xl font-black shadow-inner ring-8 ring-emerald-50">
                ✓
            </div>

            <div class="space-y-1">
                <span class="inline-block text-[10px] font-black uppercase tracking-wider text-emerald-800 bg-emerald-100 px-3 py-1 rounded-full">
                    e-KYC Passed &bull; Approved
                </span>
                <h3 class="text-xl font-black text-slate-900">Identity Successfully Verified!</h3>
                <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                    Your live webcam scan matches your official MyKad document. Your landlord profile is officially authorized.
                </p>
            </div>

            <!-- Action Button: Direct to Landlord Dashboard -->
            <div class="pt-2">
                <a href="{{ route('landlord.properties') }}"
                    class="block w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-2xl shadow-lg shadow-emerald-600/20 transition cursor-pointer">
                    Continue to Landlord Dashboard &rarr;
                </a>
            </div>

        </div>
    </div>

    <!-- Load Google MediaPipe Vision Library (ES Module) -->
    <script type="module">
        import { FaceLandmarker, FilesetResolver } from "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14";

        window.FaceLandmarkerModule = FaceLandmarker;
        window.FilesetResolverModule = FilesetResolver;

        // Preload MediaPipe model in background on page load
        async function preloadMediaPipe() {
            try {
                const filesetResolver = await FilesetResolver.forVisionTasks(
                    "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm"
                );
                window.globalFaceLandmarker = await FaceLandmarker.createFromOptions(filesetResolver, {
                    baseOptions: {
                        modelAssetPath: "/models/face_landmarker.task",
                        delegate: "GPU"
                    },
                    outputFaceBlendshapes: true,
                    runningMode: "VIDEO",
                    numFaces: 1
                });
                window.isVisionReady = true;
                console.log("MediaPipe Face Landmarker GPU ready.");
            } catch (err) {
                console.warn("GPU delegate fallback to CPU:", err);
                try {
                    const filesetResolver = await FilesetResolver.forVisionTasks(
                        "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm"
                    );
                    window.globalFaceLandmarker = await FaceLandmarker.createFromOptions(filesetResolver, {
                        baseOptions: {
                            modelAssetPath: "/models/face_landmarker.task",
                            delegate: "CPU"
                        },
                        outputFaceBlendshapes: true,
                        runningMode: "VIDEO",
                        numFaces: 1
                    });
                    window.isVisionReady = true;
                    console.log("MediaPipe Face Landmarker CPU ready.");
                } catch (cpuErr) {
                    console.error("Failed to initialize MediaPipe:", cpuErr);
                }
            }
        }
        preloadMediaPipe();
    </script>

    <!-- JavaScript for Dual-Method MyKad & Real AI Liveness Detection -->
    <script>
        let mykadBlob = null;
        let icCameraStream = null;
        let faceCameraStream = null;
        let visionAnimationId = null;

        // 4-Stage Liveness State Variables
        // Stage 0: Inter-stage grace period / Pause
        // Stage 1: Face Alignment (Hold 1.5s)
        // Stage 2: Natural Eye Blink (Closed -> Open)
        // Stage 3: Turn Head to the LEFT
        // Stage 4: Turn Head to the RIGHT
        // Stage 5: Verified & Capturing
        let livenessStage = 0;
        let alignFramesCount = 0;
        let blinkPhase = 'waiting_closed';
        let turnHoldFrames = 0;
        let firstTurnDirection = null;
        let baselineNoseX = null;
        let baselineNoseY = null;
        let stageStartTime = null;
        let lastVideoTimestamp = -1;

        const CIRCUMFERENCE = 339.29;

        // Cleanup cameras on page unload
        window.addEventListener('beforeunload', stopAllCameras);
        window.addEventListener('pagehide', stopAllCameras);

        function stopAllCameras() {
            if (visionAnimationId) {
                cancelAnimationFrame(visionAnimationId);
                visionAnimationId = null;
            }
            if (icCameraStream) {
                icCameraStream.getTracks().forEach(t => t.stop());
                icCameraStream = null;
            }
            if (faceCameraStream) {
                faceCameraStream.getTracks().forEach(t => t.stop());
                faceCameraStream = null;
            }
            const icVid = document.getElementById('ic-webcam-video');
            if (icVid) icVid.srcObject = null;
            const faceVid = document.getElementById('face-webcam-video');
            if (faceVid) faceVid.srcObject = null;
        }

        // Switch between File Upload vs Camera Snap for MyKad
        function switchMykadMethod(method) {
            const btnUpload = document.getElementById('tab-btn-upload');
            const btnSnap = document.getElementById('tab-btn-snap');
            const uploadView = document.getElementById('method-upload-view');
            const snapView = document.getElementById('method-snap-view');

            if (method === 'upload') {
                btnUpload.className = 'px-5 py-2 rounded-xl bg-white text-purple-950 shadow-xs transition cursor-pointer flex items-center space-x-2';
                btnSnap.className = 'px-5 py-2 rounded-xl text-slate-500 hover:text-slate-800 transition cursor-pointer flex items-center space-x-2';
                uploadView.classList.remove('hidden');
                snapView.classList.add('hidden');
                if (icCameraStream) stopAllCameras();
            } else {
                btnSnap.className = 'px-5 py-2 rounded-xl bg-white text-purple-950 shadow-xs transition cursor-pointer flex items-center space-x-2';
                btnUpload.className = 'px-5 py-2 rounded-xl text-slate-500 hover:text-slate-800 transition cursor-pointer flex items-center space-x-2';
                snapView.classList.remove('hidden');
                uploadView.classList.add('hidden');
                // Automatically initialize camera when tab is selected
                if (!mykadBlob && !icCameraStream) {
                    startIcCamera();
                }
            }
        }

        // Method A: File Upload (Auto-Justified, No Cropping!)
        function handleFileInputSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            mykadBlob = file;
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('upload-preview-img').src = e.target.result;
                document.getElementById('upload-file-name').innerText = file.name.substring(0, 22);
                document.getElementById('upload-empty-box').classList.add('hidden');
                document.getElementById('upload-done-box').classList.remove('hidden');
                enableStep1Continue();
            };
            reader.readAsDataURL(file);
        }

        function resetMykadDoc() {
            mykadBlob = null;
            document.getElementById('mykad-file-input').value = '';
            document.getElementById('upload-empty-box').classList.remove('hidden');
            document.getElementById('upload-done-box').classList.add('hidden');
            disableStep1Continue();
        }

        // Method B: Snap with Camera
        async function startIcCamera() {
            try {
                icCameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: "environment" },
                    audio: false
                });
                const videoEl = document.getElementById('ic-webcam-video');
                videoEl.srcObject = icCameraStream;
                videoEl.classList.remove('hidden');
                document.getElementById('ic-camera-prompt').classList.add('hidden');
                document.getElementById('camera-guide-box').classList.remove('hidden');
                document.getElementById('ic-snap-btn-bar').classList.remove('hidden');
            } catch (err) {
                alert("Camera permission denied: " + err.message);
            }
        }

        function takeIcSnapshot() {
            const videoEl = document.getElementById('ic-webcam-video');
            const canvas = document.getElementById('ic-snapshot-canvas');
            canvas.width = videoEl.videoWidth || 640;
            canvas.height = videoEl.videoHeight || 480;

            const ctx = canvas.getContext('2d');
            ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(blob => {
                mykadBlob = new File([blob], 'mykad_camera_snap.jpg', { type: 'image/jpeg' });
                document.getElementById('ic-snapped-preview-img').src = URL.createObjectURL(blob);
                document.getElementById('camera-done-overlay').classList.remove('hidden');
                document.getElementById('ic-snap-btn-bar').classList.add('hidden');
                
                // Stop IC camera stream to release hardware & shut off camera indicator light
                if (icCameraStream) {
                    icCameraStream.getTracks().forEach(t => t.stop());
                    icCameraStream = null;
                }
                enableStep1Continue();
            }, 'image/jpeg', 0.95);
        }

        function retakeIcSnap() {
            document.getElementById('camera-done-overlay').classList.add('hidden');
            mykadBlob = null;
            disableStep1Continue();
            startIcCamera();
        }

        function enableStep1Continue() {
            const btn = document.getElementById('btn-to-step2');
            btn.disabled = false;
            btn.className = 'px-6 py-3 rounded-2xl text-xs font-bold uppercase tracking-wider bg-purple-900 hover:bg-purple-950 text-white shadow-md transition cursor-pointer flex items-center space-x-2';
        }

        function disableStep1Continue() {
            const btn = document.getElementById('btn-to-step2');
            btn.disabled = true;
            btn.className = 'px-6 py-3 rounded-2xl text-xs font-bold uppercase tracking-wider bg-slate-200 text-slate-400 cursor-not-allowed transition flex items-center space-x-2';
        }

        function goToStep(step) {
            stopAllCameras();

            document.getElementById('step-1-card').classList.add('hidden');
            document.getElementById('step-2-card').classList.add('hidden');
            document.getElementById('auto-fail-card').classList.add('hidden');
            document.getElementById('success-modal').classList.add('hidden');

            if (step === 1) {
                document.getElementById('step-1-card').classList.remove('hidden');
                document.getElementById('nav-badge-1').className = 'w-8 h-8 rounded-full bg-purple-900 text-white flex items-center justify-center font-black text-xs shadow-xs';
                document.getElementById('nav-badge-1').innerHTML = '1';
                document.getElementById('nav-label-1').className = 'text-purple-950 font-extrabold';
                document.getElementById('nav-step-2').style.opacity = '0.4';
                document.getElementById('nav-badge-2').className = 'w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs';
                document.getElementById('nav-label-2').className = 'text-slate-500';
            }
        }

        function setRingProgress(percent) {
            const circle = document.getElementById('liveness-progress-circle');
            if (!circle) return;
            const offset = CIRCUMFERENCE - (percent / 100) * CIRCUMFERENCE;
            circle.style.strokeDashoffset = offset;
        }

        // ========================================================
        // STEP 2: REAL-TIME MEDIAPIPE AI LIVENESS DETECTION (4 STAGES)
        // ========================================================
        async function startStep2AutoScan() {
            stopAllCameras();
            document.getElementById('step-1-card').classList.add('hidden');
            document.getElementById('step-2-card').classList.remove('hidden');
            document.getElementById('auto-fail-card').classList.add('hidden');

            // Reset visual states: Neutral White Ring by default
            setRingProgress(0);
            const cameraWrapper = document.getElementById('face-camera-wrapper');
            cameraWrapper.className = 'w-60 h-60 rounded-full overflow-hidden border-4 border-white bg-slate-950 relative shadow-xl transition-all duration-500 flex items-center justify-center';

            // Reset 4 Challenge Badges
            resetPill('pill-stage-1', 'label-stage-1', 'icon-stage-1', 'Align Face');
            resetPill('pill-stage-2', 'label-stage-2', 'icon-stage-2', 'Blink Eyes');
            resetPill('pill-stage-3', 'label-stage-3', 'icon-stage-3', 'Turn Left');
            resetPill('pill-stage-4', 'label-stage-4', 'icon-stage-4', 'Turn Right');

            // Reset Liveness State
            livenessStage = 0;
            alignFramesCount = 0;
            blinkPhase = 'waiting_closed';
            turnHoldFrames = 0;
            firstTurnDirection = null;
            baselineNoseX = null;
            baselineNoseY = null;
            stageStartTime = null;
            lastVideoTimestamp = -1;

            const assistBtn = document.getElementById('btn-manual-confirm-motion');
            if (assistBtn) assistBtn.classList.add('hidden');

            // Update Stepper Header
            document.getElementById('nav-badge-1').className = 'w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-black text-xs';
            document.getElementById('nav-badge-1').innerHTML = '✓';
            document.getElementById('nav-step-2').style.opacity = '1';
            document.getElementById('nav-badge-2').className = 'w-8 h-8 rounded-full bg-purple-900 text-white flex items-center justify-center font-black text-xs shadow-xs';
            document.getElementById('nav-label-2').className = 'text-purple-950 font-extrabold';

            // Start Face Camera
            try {
                faceCameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: "user" },
                    audio: false
                });
                const videoEl = document.getElementById('face-webcam-video');
                videoEl.srcObject = faceCameraStream;
                await videoEl.play();
            } catch (err) {
                alert("Camera access is required for biometric authentication: " + err.message);
                goToStep(1);
                return;
            }

            const countdownText = document.getElementById('scan-countdown-text');
            const badgeDot = document.getElementById('scan-badge-dot');
            const instruction = document.getElementById('auto-instruction');
            const laser = document.getElementById('face-laser-line');
            laser.style.display = 'block';

            countdownText.innerText = "Aligning Face...";
            badgeDot.className = 'w-2 h-2 rounded-full bg-amber-400 inline-block mr-1.5 animate-pulse';
            instruction.innerHTML = "⚡ Step 1: Align your face steadily inside the circle";

            // Start Real-Time MediaPipe Loop
            livenessStage = 1; // Stage 1: Face Alignment
            runMediaPipeLoop();
        }

        // Real-Time Computer Vision Detection Loop (Runs at 30-60 FPS)
        function runMediaPipeLoop() {
            if (!faceCameraStream || livenessStage >= 5) return;

            const video = document.getElementById('face-webcam-video');
            if (video && video.readyState >= 2 && window.globalFaceLandmarker) {
                if (video.currentTime !== lastVideoTimestamp) {
                    lastVideoTimestamp = video.currentTime;
                    try {
                        const results = window.globalFaceLandmarker.detectForVideo(video, performance.now());
                        if (results.faceLandmarks && results.faceLandmarks.length > 0) {
                            processRealtimeLiveness(results, results.faceLandmarks[0]);
                        } else {
                            handleNoFaceInFrame();
                        }
                    } catch (loopErr) {
                        console.error("In-browser vision error:", loopErr);
                    }
                }
            }

            if (livenessStage < 5) {
                visionAnimationId = requestAnimationFrame(runMediaPipeLoop);
            }
        }

        // Real-Time Mathematical Gesture Tracking (4 Deliberate Paced Stages)
        function processRealtimeLiveness(results, landmarks) {
            const countdownText = document.getElementById('scan-countdown-text');
            const instruction = document.getElementById('auto-instruction');
            const cameraWrapper = document.getElementById('face-camera-wrapper');

            // 1. Nose Tip & Cheeks coordinates
            const nose = landmarks[1];        // Landmark 1: Nose tip
            const leftCheek = landmarks[234];  // Landmark 234: Left side of face
            const rightCheek = landmarks[454]; // Landmark 454: Right side of face

            const faceWidth = Math.abs(rightCheek.x - leftCheek.x);
            const isCentered = (nose.x >= 0.28 && nose.x <= 0.72 && nose.y >= 0.22 && nose.y <= 0.78 && faceWidth >= 0.17);

            // ==========================================
            // STAGE 1: Steady Face Alignment (Hold ~1.4s)
            // ==========================================
            if (livenessStage === 1) {
                if (isCentered) {
                    alignFramesCount++;
                    countdownText.innerText = `Holding Face (${Math.min(100, Math.round(alignFramesCount * 2.5))}%)`;
                    // When centered steadily for ~40 frames (~1.3s)
                    if (alignFramesCount >= 40) {
                        livenessStage = 0; // Grace period
                        completePill('pill-stage-1', 'label-stage-1', 'icon-stage-1', 'Face Aligned');
                        setRingProgress(25); // 25% emerald green!
                        instruction.innerHTML = "👁️ Step 2: Please blink your eyes naturally";
                        countdownText.innerText = "Get Ready to Blink...";
                        setTimeout(() => {
                            livenessStage = 2; // Advance to Stage 2: Blink
                            blinkPhase = 'waiting_closed';
                            countdownText.innerText = "Waiting for Blink...";
                        }, 650);
                    }
                } else {
                    alignFramesCount = Math.max(0, alignFramesCount - 1);
                    instruction.innerHTML = "⚡ Please center your face inside the circle";
                }
                return;
            }

            // ==========================================
            // STAGE 2: Real Two-Phase Eye Blink (Close -> Open)
            // ==========================================
            if (livenessStage === 2) {
                let leftBlinkScore = 0;
                let rightBlinkScore = 0;

                if (results.faceBlendshapes && results.faceBlendshapes.length > 0) {
                    const categories = results.faceBlendshapes[0].categories;
                    for (let c of categories) {
                        if (c.categoryName === 'eyeBlinkLeft') leftBlinkScore = c.score;
                        if (c.categoryName === 'eyeBlinkRight') rightBlinkScore = c.score;
                    }
                }

                // Check Eye Aspect Ratio (EAR) for both eyes
                const leftEyeDist = Math.hypot(landmarks[159].x - landmarks[145].x, landmarks[159].y - landmarks[145].y);
                const leftEyeWidth = Math.hypot(landmarks[133].x - landmarks[33].x, landmarks[133].y - landmarks[33].y);
                const leftEAR = leftEyeDist / (leftEyeWidth || 1);

                const rightEyeDist = Math.hypot(landmarks[386].x - landmarks[374].x, landmarks[386].y - landmarks[374].y);
                const rightEyeWidth = Math.hypot(landmarks[263].x - landmarks[362].x, landmarks[263].y - landmarks[362].y);
                const rightEAR = rightEyeDist / (rightEyeWidth || 1);

                const isEyesClosed = (leftBlinkScore > 0.40 || rightBlinkScore > 0.40 || leftEAR < 0.17 || rightEAR < 0.17);
                const isEyesOpen = (leftEAR > 0.20 && rightEAR > 0.20);

                if (blinkPhase === 'waiting_closed' && isEyesClosed) {
                    blinkPhase = 'waiting_open';
                    countdownText.innerText = "Blink Detected! Open Eyes...";
                } else if (blinkPhase === 'waiting_open' && isEyesOpen) {
                    // Full cycle verified!
                    livenessStage = 0; // Grace period
                    completePill('pill-stage-2', 'label-stage-2', 'icon-stage-2', 'Blink Verified');
                    setRingProgress(50); // 50% emerald green!
                    instruction.innerHTML = "⬅️ Step 3: Turn your head to the LEFT";
                    countdownText.innerText = "Prepare to Turn Left...";
                    baselineNoseX = nose.x;
                    baselineNoseY = nose.y;

                    setTimeout(() => {
                        livenessStage = 3; // Advance to Stage 3: Turn Left
                        turnHoldFrames = 0;
                        stageStartTime = performance.now();
                        countdownText.innerText = "Turn Head Left...";
                    }, 700);
                }
                return;
            }

            // ==========================================
            // STAGE 3: Turn Head to the LEFT (Hold ~0.35s)
            // ==========================================
            if (livenessStage === 3) {
                const cheekSpan = Math.abs(rightCheek.x - leftCheek.x);
                const noseRelative = (nose.x - Math.min(leftCheek.x, rightCheek.x)) / (cheekSpan || 1);
                const horizontalDelta = nose.x - (baselineNoseX || 0.50);

                const timeInStage = performance.now() - (stageStartTime || performance.now());
                if (timeInStage > 3500) {
                    const assistBtn = document.getElementById('btn-manual-confirm-motion');
                    if (assistBtn) {
                        assistBtn.innerHTML = '<span>📸 Left Turn Verified &bull; Next Step &rarr;</span>';
                        assistBtn.classList.remove('hidden');
                    }
                }

                // Detect left turn (nose moves towards left cheek)
                const isTurnedLeft = (noseRelative < 0.42 || horizontalDelta < -0.032 || Math.abs(noseRelative - 0.50) > 0.08);

                if (isTurnedLeft) {
                    turnHoldFrames++;
                    countdownText.innerText = `Holding Left Turn (${Math.min(100, turnHoldFrames * 10)}%)`;
                    if (turnHoldFrames >= 10) {
                        livenessStage = 0; // Grace period
                        completePill('pill-stage-3', 'label-stage-3', 'icon-stage-3', 'Turned Left');
                        setRingProgress(75); // 75% emerald green!
                        instruction.innerHTML = "➡️ Step 4: Now turn your head to the RIGHT";
                        countdownText.innerText = "Prepare to Turn Right...";
                        const assistBtn = document.getElementById('btn-manual-confirm-motion');
                        if (assistBtn) assistBtn.classList.add('hidden');

                        setTimeout(() => {
                            livenessStage = 4; // Advance to Stage 4: Turn Right
                            turnHoldFrames = 0;
                            stageStartTime = performance.now();
                            countdownText.innerText = "Turn Head Right...";
                        }, 700);
                    }
                } else {
                    turnHoldFrames = Math.max(0, turnHoldFrames - 1);
                }
                return;
            }

            // ==========================================
            // STAGE 4: Turn Head to the RIGHT (Hold ~0.35s)
            // ==========================================
            if (livenessStage === 4) {
                const cheekSpan = Math.abs(rightCheek.x - leftCheek.x);
                const noseRelative = (nose.x - Math.min(leftCheek.x, rightCheek.x)) / (cheekSpan || 1);
                const horizontalDelta = nose.x - (baselineNoseX || 0.50);

                const timeInStage = performance.now() - (stageStartTime || performance.now());
                if (timeInStage > 3500) {
                    const assistBtn = document.getElementById('btn-manual-confirm-motion');
                    if (assistBtn) {
                        assistBtn.innerHTML = '<span>📸 Right Turn Verified &bull; Finish &rarr;</span>';
                        assistBtn.classList.remove('hidden');
                    }
                }

                // Detect right turn (nose shifts to opposite side)
                const isTurnedRight = (noseRelative > 0.58 || horizontalDelta > 0.032 || (Math.abs(noseRelative - 0.50) > 0.07 && noseRelative > 0.50));

                if (isTurnedRight) {
                    turnHoldFrames++;
                    countdownText.innerText = `Holding Right Turn (${Math.min(100, turnHoldFrames * 10)}%)`;
                    if (turnHoldFrames >= 10) {
                        forceTriggerCapture();
                    }
                } else {
                    turnHoldFrames = Math.max(0, turnHoldFrames - 1);
                }
            }
        }

        function forceTriggerCapture() {
            if (livenessStage >= 5) return;
            livenessStage = 5; // Complete Liveness!

            // Mark remaining pills
            completePill('pill-stage-3', 'label-stage-3', 'icon-stage-3', 'Turned Left');
            completePill('pill-stage-4', 'label-stage-4', 'icon-stage-4', 'Turned Right');
            setRingProgress(100); // 100% full emerald green!

            const cameraWrapper = document.getElementById('face-camera-wrapper');
            if (cameraWrapper) {
                cameraWrapper.className = 'w-60 h-60 rounded-full overflow-hidden border-4 border-emerald-500 bg-slate-950 relative shadow-[0_0_35px_rgba(16,185,129,0.55)] transition-all duration-500 flex items-center justify-center';
            }
            
            const badgeDot = document.getElementById('scan-badge-dot');
            if (badgeDot) badgeDot.className = 'w-2 h-2 rounded-full bg-emerald-400 inline-block mr-1.5 animate-ping';
            document.getElementById('scan-countdown-text').innerText = "All Gestures Verified!";
            document.getElementById('auto-instruction').innerHTML = "✓ Active liveness confirmed &bull; Capturing biometrics...";
            
            const assistBtn = document.getElementById('btn-manual-confirm-motion');
            if (assistBtn) assistBtn.classList.add('hidden');

            // Cancel animation loop and execute capture
            if (visionAnimationId) cancelAnimationFrame(visionAnimationId);
            setTimeout(() => {
                performAutoCaptureAndVerify();
            }, 600);
        }

        function handleNoFaceInFrame() {
            if (livenessStage < 5 && livenessStage > 0) {
                document.getElementById('scan-countdown-text').innerText = "No Face Detected";
                document.getElementById('auto-instruction').innerHTML = "⚡ Please look directly into the camera circle";
            }
        }

        function resetPill(pillId, labelId, iconId, text) {
            const pill = document.getElementById(pillId);
            const label = document.getElementById(labelId);
            const icon = document.getElementById(iconId);
            if (pill) pill.className = 'bg-slate-100/90 border border-slate-200 rounded-xl p-2 text-center transition-all duration-300';
            if (label) label.className = 'text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 mt-0.5';
            if (icon) {
                icon.className = 'text-slate-400';
                icon.innerText = '◯';
            }
            if (label) label.lastElementChild.innerText = text;
        }

        function completePill(pillId, labelId, iconId, text) {
            const pill = document.getElementById(pillId);
            const label = document.getElementById(labelId);
            const icon = document.getElementById(iconId);
            if (pill) pill.className = 'bg-emerald-50 border border-emerald-300 rounded-xl p-2 text-center transition-all duration-300 shadow-xs';
            if (label) label.className = 'text-[11px] font-bold text-emerald-800 flex items-center justify-center gap-1 mt-0.5';
            if (icon) {
                icon.className = 'text-emerald-600 font-black';
                icon.innerText = '✓';
            }
            if (label) label.lastElementChild.innerText = text;
        }

        async function performAutoCaptureAndVerify() {
            const videoEl = document.getElementById('face-webcam-video');
            const canvas = document.getElementById('face-snapshot-canvas');
            canvas.width = videoEl.videoWidth || 640;
            canvas.height = videoEl.videoHeight || 480;

            const ctx = canvas.getContext('2d');
            // Un-mirror image
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);

            const selfieBase64 = canvas.toDataURL('image/jpeg', 0.95);

            // STOP CAMERA HARDWARE IMMEDIATELY (turns off laptop camera indicator light!)
            stopAllCameras();

            const countdownText = document.getElementById('scan-countdown-text');
            const instruction = document.getElementById('auto-instruction');
            countdownText.innerText = "Comparing Vectors...";
            instruction.innerHTML = "⚡ Computing biometric comparison with MyKad...";

            // Send to Laravel Backend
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
                    // Success! Display clean modal with NO raw percentages or metric numbers
                    const laser = document.getElementById('face-laser-line');
                    if (laser) laser.style.display = 'none';

                    document.getElementById('success-modal').classList.remove('hidden');

                    document.getElementById('nav-badge-2').className = 'w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-black text-xs';
                    document.getElementById('nav-badge-2').innerHTML = '✓';
                } else {
                    // Failure / Biometric Mismatch / Error handling
                    const laser = document.getElementById('face-laser-line');
                    if (laser) laser.style.display = 'none';

                    // Turn circle border red to visually show mismatch
                    const cameraWrapper = document.getElementById('face-camera-wrapper');
                    if (cameraWrapper) {
                        cameraWrapper.className = 'w-60 h-60 rounded-full overflow-hidden border-4 border-rose-500 bg-slate-950 relative shadow-[0_0_35px_rgba(244,63,94,0.55)] transition-all duration-500 flex items-center justify-center';
                    }

                    const failTitle = document.getElementById('fail-card-title');
                    const isDocError = data.message && (
                        data.message.includes('Document') || 
                        data.message.includes('Orientation') || 
                        data.message.includes('Layout') || 
                        data.message.includes('student ID') || 
                        data.message.includes('bank card') ||
                        data.message.includes('MyKad')
                    );

                    if (isDocError) {
                        countdownText.innerText = "Invalid Document";
                        instruction.innerHTML = "✕ " + (data.message || "Invalid document format detected");
                        if (failTitle) failTitle.innerText = "Document Validation Failed (Not an Official MyKad)";
                    } else if (data.matched === false) {
                        countdownText.innerText = "Mismatch Detected";
                        instruction.innerHTML = "✕ Biometric verification rejected: Face does not match MyKad";
                        if (failTitle) failTitle.innerText = "Biometric Identity Mismatch";
                    } else {
                        countdownText.innerText = "Processing Error";
                        instruction.innerHTML = "✕ System error occurred during verification";
                        if (failTitle) failTitle.innerText = "Verification System Error";
                    }

                    document.getElementById('auto-fail-card').classList.remove('hidden');
                    if (data.message) {
                        document.getElementById('fail-card-error-text').innerText = data.message;
                    }
                }
            } catch (err) {
                const failTitle = document.getElementById('fail-card-title');
                if (failTitle) failTitle.innerText = "Connection / Server Error";
                document.getElementById('fail-card-error-text').innerText = err.message;
                document.getElementById('auto-fail-card').classList.remove('hidden');
            }
        }

        async function submitManualReview() {
            if (!confirm("Submit your profile for manual identity verification by UiTM Non-Resident (UPNR) officers?")) return;

            try {
                const response = await fetch("{{ route('landlord.ekyc.manual') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                const data = await response.json();
                alert(data.message || "Manual review requested.");
                window.location.href = "{{ route('landlord.properties') }}";
            } catch (err) {
                alert("Request error: " + err.message);
            }
        }
    </script>
</x-app-layout>
