<x-guest-layout>
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-100/80 border border-amber-200/80 flex items-center justify-center text-amber-800 shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-extrabold text-[#3b0764] tracking-tight">
            Register as Landlord
        </h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Register your house provider account. We'll send a 6-digit verification code to your email.
        </p>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if (session('error'))
        <div class="flash-alert mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    <!-- Registration Form with Real-Time Password Validation -->
    <form method="POST" action="{{ route('register') }}" x-data="landlordRegisterForm()" class="space-y-3.5">
        @csrf

        <!-- Full Name -->
        <div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="Full Name (as per IC)"
                    class="w-full text-xs rounded-xl border-slate-200 pl-10 pr-3.5 py-3 focus:ring-purple-600 focus:border-purple-600 bg-slate-50/60 shadow-xs">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    placeholder="Active Email Address"
                    class="w-full text-xs rounded-xl border-slate-200 pl-10 pr-3.5 py-3 focus:ring-purple-600 focus:border-purple-600 bg-slate-50/60 shadow-xs">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Phone Number -->
        <div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </span>
                <input id="phone_number" type="tel" name="phone_number" value="{{ old('phone_number') }}" required
                    placeholder="Phone Number (e.g. 012-3456789)"
                    class="w-full text-xs rounded-xl border-slate-200 pl-10 pr-3.5 py-3 focus:ring-purple-600 focus:border-purple-600 bg-slate-50/60 shadow-xs">
            </div>
            <x-input-error :messages="$errors->get('phone_number')" class="mt-1" />
        </div>

        <!-- Password Field with Show/Hide Toggle & Live Strength Rules -->
        <div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <input id="password"
                    :type="showPass ? 'text' : 'password'"
                    name="password"
                    x-model="password"
                    required
                    placeholder="Create Password"
                    class="w-full text-xs rounded-xl border-slate-200 pl-10 pr-10 py-3 focus:ring-purple-600 focus:border-purple-600 bg-slate-50/60 shadow-xs">
                
                <button type="button" @click="showPass = !showPass"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition focus:outline-none">
                    <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>

            <!-- Real-Time Password Requirements Checklist (Live Feedback) -->
            <div class="mt-2 p-2.5 bg-slate-50 border border-slate-200/70 rounded-xl space-y-1.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Password requirements:</p>
                <div class="grid grid-cols-2 gap-x-2 gap-y-1 text-[11px]">
                    <div class="flex items-center gap-1.5 transition-colors"
                        :class="hasMinLength ? 'text-emerald-700 font-bold' : 'text-slate-400'">
                        <span class="w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] font-black"
                            :class="hasMinLength ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-400'">
                            <span x-show="hasMinLength">✓</span>
                            <span x-show="!hasMinLength">&bull;</span>
                        </span>
                        <span>Min. 8 characters</span>
                    </div>

                    <div class="flex items-center gap-1.5 transition-colors"
                        :class="hasUppercase ? 'text-emerald-700 font-bold' : 'text-slate-400'">
                        <span class="w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] font-black"
                            :class="hasUppercase ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-400'">
                            <span x-show="hasUppercase">✓</span>
                            <span x-show="!hasUppercase">&bull;</span>
                        </span>
                        <span>1 Upper case (A-Z)</span>
                    </div>

                    <div class="flex items-center gap-1.5 transition-colors"
                        :class="hasNumber ? 'text-emerald-700 font-bold' : 'text-slate-400'">
                        <span class="w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] font-black"
                            :class="hasNumber ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-400'">
                            <span x-show="hasNumber">✓</span>
                            <span x-show="!hasNumber">&bull;</span>
                        </span>
                        <span>1 Number (0-9)</span>
                    </div>

                    <div class="flex items-center gap-1.5 transition-colors"
                        :class="hasSymbol ? 'text-emerald-700 font-bold' : 'text-slate-400'">
                        <span class="w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] font-black"
                            :class="hasSymbol ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-400'">
                            <span x-show="hasSymbol">✓</span>
                            <span x-show="!hasSymbol">&bull;</span>
                        </span>
                        <span>1 Symbol (!@#$%)</span>
                    </div>
                </div>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password Field with Show/Hide Toggle & Live Match Detection -->
        <div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </span>
                <input id="password_confirmation"
                    :type="showConfirmPass ? 'text' : 'password'"
                    name="password_confirmation"
                    x-model="confirmPassword"
                    required
                    placeholder="Confirm Password"
                    :class="{
                        'border-emerald-500 focus:ring-emerald-500 focus:border-emerald-500': confirmPassword.length > 0 && isMatching,
                        'border-rose-400 focus:ring-rose-500 focus:border-rose-500': confirmPassword.length > 0 && !isMatching
                    }"
                    class="w-full text-xs rounded-xl border-slate-200 pl-10 pr-10 py-3 focus:ring-purple-600 focus:border-purple-600 bg-slate-50/60 shadow-xs transition-colors">

                <!-- Toggle Eye on Confirm Password -->
                <button type="button" @click="showConfirmPass = !showConfirmPass"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition focus:outline-none">
                    <svg x-show="!showConfirmPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showConfirmPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>

            <!-- Real-Time Live Password Match Indicator -->
            <template x-if="confirmPassword.length > 0">
                <div class="mt-1.5 flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-1 rounded-lg border transition-all"
                    :class="isMatching ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200'">
                    <span x-text="isMatching ? '✓ Passwords match' : '✕ Passwords do not match yet'"></span>
                </div>
            </template>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <!-- Submit Button (Disabled or Activated based on live validity) -->
        <div class="pt-2">
            <button type="submit"
                :disabled="!canSubmit"
                :class="canSubmit ? 'bg-[#3b0764] hover:bg-[#2c054b] shadow-md hover:shadow-lg cursor-pointer' : 'bg-slate-300 text-slate-500 cursor-not-allowed shadow-none'"
                class="w-full py-3.5 px-4 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                <span>Continue to Verification</span> &rarr;
            </button>
        </div>
    </form>

    <!-- Divider: Or sign in with -->
    <div class="relative my-5 text-center">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200/80"></div>
        </div>
        <div class="relative inline-block px-3 bg-white/90 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
            Or register with
        </div>
    </div>

    <!-- Google Direct SSO Button -->
    <div>
        <a href="{{ route('auth.google.redirect') }}"
            class="w-full inline-flex items-center justify-center gap-3 px-4 py-3 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-xs hover:shadow transition-all duration-200 group">
            <svg class="w-4 h-4 flex-shrink-0 transition-transform group-hover:scale-110" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>
            <span>Continue with Google</span>
        </a>
    </div>

    <!-- Sign In Link Footer -->
    <div class="mt-5 pt-4 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#3b0764] hover:text-[#2c054b] font-bold hover:underline ml-1">
                Sign in here &rarr;
            </a>
        </p>
    </div>

    <!-- Alpine.js Live Form Logic -->
    <script>
        function landlordRegisterForm() {
            return {
                password: '',
                confirmPassword: '',
                showPass: false,
                showConfirmPass: false,

                get hasMinLength() {
                    return this.password.length >= 8;
                },
                get hasUppercase() {
                    return /[A-Z]/.test(this.password);
                },
                get hasNumber() {
                    return /[0-9]/.test(this.password);
                },
                get hasSymbol() {
                    return /[^A-Za-z0-9]/.test(this.password);
                },
                get allPasswordRulesMet() {
                    return this.hasMinLength && this.hasUppercase && this.hasNumber && this.hasSymbol;
                },
                get isMatching() {
                    return this.password.length > 0 && this.confirmPassword.length > 0 && this.password === this.confirmPassword;
                },
                get canSubmit() {
                    return this.allPasswordRulesMet && this.isMatching;
                }
            }
        }
    </script>
</x-guest-layout>
