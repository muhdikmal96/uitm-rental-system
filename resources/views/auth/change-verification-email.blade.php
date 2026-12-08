<x-guest-layout :back-url="route('otp.verify.form')">
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Update Email Address
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed">
            Enter your correct email address below. We'll send a fresh 6-digit verification code right away.
        </p>
    </div>

    <!-- Read-Only Existing Details Card -->
    <div class="skeuo-well mb-5 p-3.5 rounded-2xl">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-bold text-[var(--to-ink-muted)] uppercase tracking-wider">Account Details</span>
            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/80 border border-emerald-200 px-2 py-0.5 rounded-full">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
                Details Preserved
            </span>
        </div>
        <div class="space-y-1.5 text-xs">
            <div class="flex items-center gap-2 text-[var(--to-ink-secondary)]">
                <svg class="w-3.5 h-3.5 text-[var(--to-ink-muted)] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="font-semibold text-[var(--to-deepest)] truncate">{{ $user->name }}</span>
            </div>
            @if ($user->phone_number)
                <div class="flex items-center gap-2 text-[var(--to-ink-secondary)]">
                    <svg class="w-3.5 h-3.5 text-[var(--to-ink-muted)] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span class="font-medium text-[var(--to-ink-secondary)]">{{ $user->phone_number }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if ($errors->any())
        <div class="flash-alert mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Change Email Form -->
    <form method="POST" action="{{ route('otp.change_email.save') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="current_email" value="{{ $currentEmail }}">

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-xs font-bold text-[var(--to-deepest)] uppercase tracking-wide mb-1.5">
                Correct Email Address *
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email', $currentEmail) }}" required autofocus
                    placeholder="e.g. yourname@example.com"
                    class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] pl-10 pr-3.5 py-3 focus:border-[var(--to-primary)] focus:ring-2 focus:ring-[var(--to-primary)]/20 transition shadow-inner">
            </div>
            <p class="text-[10px] text-[var(--to-ink-muted)] mt-1">Make sure you have active access to this inbox.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="btn-clay-primary w-full py-3 px-4 font-bold text-xs rounded-xl flex items-center justify-center gap-2 cursor-pointer">
                <span>Update Email &amp; Send Code</span>
            </button>
        </div>

        <!-- Back to OTP Form -->
        <div class="pt-3 border-t border-[var(--to-border)]">
            <a href="{{ route('otp.verify.form') }}"
                class="btn-clay-soft w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-xs font-bold rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Back to Verification Screen</span>
            </a>
        </div>
    </form>
</x-guest-layout>
