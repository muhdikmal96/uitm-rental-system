<x-guest-layout>
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Complete Landlord Profile
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed">
            Please provide your official identification and contact details for student tenancy verification.
        </p>
    </div>

    <!-- Google Account Info Strip -->
    <div class="skeuo-well mb-5 p-3 rounded-2xl flex items-center gap-3">
        @if ($user->avatar)
            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-full object-cover border border-[var(--to-border-strong)] shadow-xs flex-shrink-0">
        @else
            <div class="w-9 h-9 rounded-full bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deepest)] font-bold text-xs flex items-center justify-center flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-1.5">
                <span class="text-[9px] font-extrabold uppercase tracking-wider px-1.5 py-0.5 bg-emerald-100 text-emerald-800 rounded">Google Verified</span>
            </div>
            <p class="text-xs font-bold text-[var(--to-deepest)] truncate mt-0.5">{{ $user->email }}</p>
        </div>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if (session('info'))
        <div class="flash-alert mb-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs font-medium text-amber-800">
            {{ session('info') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Profile Completion Form -->
    <form method="POST" action="{{ route('landlord.onboarding.save') }}" class="space-y-4">
        @csrf

        <!-- Full Name as per IC -->
        <div>
            <label for="name" class="block text-xs font-bold text-[var(--to-deepest)] uppercase tracking-wide mb-1.5">
                Full Name (As per IC / MyKad) *
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <input id="name" type="text" name="name" value="{{ strtoupper(old('name', $user->name)) }}" required autofocus
                    maxlength="100"
                    pattern="[A-Za-z\s@'.\-\/]{2,100}"
                    title="Please enter a valid full name using letters only (no numbers or special symbols)."
                    oninput="const s=this.selectionStart; this.value=this.value.replace(/[^A-Za-z\s@'.\-\/]/g, '').toUpperCase(); this.setSelectionRange(s, s);"
                    placeholder="e.g. MUHAMMAD IKMAL BIN RUSSLI"
                    class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] uppercase placeholder:normal-case pl-10 pr-3.5 py-3 focus:border-[var(--to-primary)] focus:ring-2 focus:ring-[var(--to-primary)]/20 transition shadow-inner">
            </div>
            <p class="text-[10px] text-[var(--to-ink-muted)] mt-1">Must match the name on your a recent utility bill &amp; utility bills.</p>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Phone Number -->
        <div>
            <label for="phone_number" class="block text-xs font-bold text-[var(--to-deepest)] uppercase tracking-wide mb-1.5">
                Active Phone Number / WhatsApp *
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </span>
                <input id="phone_number" type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required
                    inputmode="tel"
                    maxlength="16"
                    pattern="^\+?(?:[\-\s]*\d){8,15}[\-\s]*$"
                    title="Please enter a valid phone number (8 to 15 digits, e.g. 012-3456789)."
                    oninput="this.value = this.value.replace(/[^0-9+\-\s]/g, '')"
                    placeholder="e.g. 012-3456789"
                    class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] pl-10 pr-3.5 py-3 focus:border-[var(--to-primary)] focus:ring-2 focus:ring-[var(--to-primary)]/20 transition shadow-inner">
            </div>
            <p class="text-[10px] text-[var(--to-ink-muted)] mt-1">Used for student booking inquiries and urgent URHP notices.</p>
            <x-input-error :messages="$errors->get('phone_number')" class="mt-1" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="btn-clay-primary w-full py-3 px-4 font-bold text-xs rounded-xl flex items-center justify-center gap-2 cursor-pointer">
                <span>Save &amp; Continue</span>
            </button>
        </div>
    </form>

    <!-- Logout Option -->
    <div class="mt-5 pt-4 border-t border-[var(--to-border)] text-center">
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="text-xs text-[var(--to-ink-muted)] hover:text-rose-600 font-semibold transition cursor-pointer">
                Log out of Google account
            </button>
        </form>
    </div>
</x-guest-layout>
