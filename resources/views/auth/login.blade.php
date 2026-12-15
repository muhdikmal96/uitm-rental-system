<x-guest-layout :back-url="url('/')">
    <!-- Top Icon Badge -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deepest)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Sign in with email
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed">
            Access your UiTM Jasin Non-Resident accommodation dashboard and listings.
        </p>
    </div>

    <!-- Flash Status / Error Notifications -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if (session('error'))
        <div class="flash-alert mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ session('error') }}
        </div>
    @endif
    @if (session('success'))
        <div class="flash-alert mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    <!-- Email + Password Form -->
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Field -->
        <div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Email address"
                    class="skeuo-well w-full text-xs text-[var(--to-ink)] placeholder:text-[var(--to-ink-muted)]/80 rounded-xl pl-10 pr-3.5 py-3 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password Field with Show/Hide Toggle -->
        <div x-data="{ showPass: false }">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <input id="password" :type="showPass ? 'text' : 'password'" name="password" required
                    placeholder="Password"
                    class="skeuo-well w-full text-xs text-[var(--to-ink)] placeholder:text-[var(--to-ink-muted)]/80 rounded-xl pl-10 pr-10 py-3 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">

                <button type="button" @click="showPass = !showPass" aria-label="Toggle password visibility"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-[var(--to-ink-muted)] hover:text-[var(--to-deep)] transition-colors cursor-pointer">
                    <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me & Forgot Password Row -->
        <div class="flex items-center justify-between text-xs pt-0.5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded text-[var(--to-primary)] focus:ring-[var(--to-primary)] border-[var(--to-border-strong)]">
                <span class="ml-2 text-[var(--to-ink-secondary)] font-medium">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[var(--to-deep)] hover:text-[var(--to-deepest)] font-bold hover:underline">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="btn-clay-primary w-full py-3 px-4 font-bold text-xs rounded-xl cursor-pointer">
                Sign In
            </button>
        </div>
    </form>

    <!-- Divider -->
    <div class="relative my-6 text-center">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-[var(--to-border)]"></div>
        </div>
        <div class="relative inline-block px-3 bg-white text-[11px] font-semibold text-[var(--to-ink-muted)]">
            Or continue with
        </div>
    </div>

    <!-- Google Direct SSO Button -->
    <div>
        <a href="{{ route('auth.google.redirect') }}"
            class="btn-clay-soft w-full inline-flex items-center justify-center gap-3 px-4 py-3 text-xs font-bold rounded-xl group">
            <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>
            <span>Continue with Google</span>
        </a>
        <p class="text-[11px] text-center text-[var(--to-ink-muted)] mt-2">
            UiTM Students: use <span class="text-[var(--to-deep)] font-bold">@student.uitm.edu.my</span>
        </p>
    </div>

    <!-- Registration Link Footer -->
    <div class="mt-6 pt-5 border-t border-[var(--to-border)] text-center">
        <p class="text-xs text-[var(--to-ink-muted)]">
            Are you a landlord?
            <a href="{{ route('register') }}" class="text-[var(--to-deep)] hover:text-[var(--to-deepest)] font-bold hover:underline ml-1">
                Register as Landlord
            </a>
        </p>
    </div>

    @if(app()->environment('local'))
        @push('after-footer')
        <!-- Development Phase: Subtle Collapsible Student Test Accounts Quick-Fill -->
        <div x-data="{ openTestAccounts: false }" class="mt-4 text-center">
            <button type="button" @click="openTestAccounts = !openTestAccounts"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-medium text-[var(--to-ink-muted)] border border-[var(--to-border)] bg-white/30 opacity-35 hover:opacity-85 transition-opacity cursor-pointer">
                <span>Student Test Accounts</span>
                <svg class="w-3 h-3 transition-transform duration-150" :class="{ 'rotate-180': openTestAccounts }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="openTestAccounts" x-transition style="display: none;"
                class="card-clay mt-3 p-4 rounded-2xl text-left space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-extrabold text-[var(--to-deepest)]">
                        Student Test Accounts (Quick-Fill)
                    </span>
                    <span class="text-[11px] font-mono text-[var(--to-deep)] bg-white border border-[var(--to-border)] px-2 py-0.5 rounded-md font-bold">
                        Password123!
                    </span>
                </div>
                <p class="text-[11px] text-[var(--to-ink-muted)] leading-normal">
                    Click any student account below to automatically fill the login form:
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="fillStudent('2025114821@student.uitm.edu.my', 'Password123!')"
                        class="btn-clay-soft flex items-center gap-1.5 p-2 rounded-xl font-semibold text-[11px] cursor-pointer">
                        <span class="w-5 h-5 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] flex items-center justify-center text-[10px] font-bold shrink-0">M</span>
                        <span class="truncate">M. Amirul (CS266)</span>
                    </button>
                    <button type="button" onclick="fillStudent('2025138492@student.uitm.edu.my', 'Password123!')"
                        class="btn-clay-soft flex items-center gap-1.5 p-2 rounded-xl font-semibold text-[11px] cursor-pointer">
                        <span class="w-5 h-5 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] flex items-center justify-center text-[10px] font-bold shrink-0">M</span>
                        <span class="truncate">Daniel Iman (AT240)</span>
                    </button>
                    <button type="button" onclick="fillStudent('2025162904@student.uitm.edu.my', 'Password123!')"
                        class="btn-clay-soft flex items-center gap-1.5 p-2 rounded-xl font-semibold text-[11px] cursor-pointer">
                        <span class="w-5 h-5 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] flex items-center justify-center text-[10px] font-bold shrink-0">F</span>
                        <span class="truncate">Siti Nurul Ain (CS230)</span>
                    </button>
                    <button type="button" onclick="fillStudent('2025175318@student.uitm.edu.my', 'Password123!')"
                        class="btn-clay-soft flex items-center gap-1.5 p-2 rounded-xl font-semibold text-[11px] cursor-pointer">
                        <span class="w-5 h-5 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] flex items-center justify-center text-[10px] font-bold shrink-0">F</span>
                        <span class="truncate">Nur Alicia (AT243)</span>
                    </button>
                </div>
            </div>
        </div>
    @endpush
    @endif

    <script>
        function fillStudent(email, password) {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = email;
                passInput.value = password;
                emailInput.classList.add('ring-2', 'ring-[#0FA3A8]');
                passInput.classList.add('ring-2', 'ring-[#0FA3A8]');
                setTimeout(() => {
                    emailInput.classList.remove('ring-2', 'ring-[#0FA3A8]');
                    passInput.classList.remove('ring-2', 'ring-[#0FA3A8]');
                }, 1000);
            }
        }
    </script>
</x-guest-layout>
