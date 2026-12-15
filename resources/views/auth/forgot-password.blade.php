<x-guest-layout :back-url="route('login')">
    <!-- Top Icon Badge -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
        </div>
    </div>

    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Forgot Your Password?
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed">
            {{ __('Landlords and administrators with a local password can request a reset link. Students and Google-only users should recover access through Google.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-[var(--to-deepest)] uppercase tracking-wide mb-1.5">
                {{ __('Email Address') }}
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[var(--to-ink-muted)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="e.g. yourname@example.com"
                    class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] pl-10 pr-3.5 py-3 focus:border-[var(--to-primary)] focus:ring-2 focus:ring-[var(--to-primary)]/20 transition shadow-inner">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-1">
            <button type="submit"
                class="btn-clay-primary w-full py-3 px-4 font-bold text-xs rounded-xl flex items-center justify-center gap-2 cursor-pointer">
                <span>{{ __('Email Password Reset Link') }}</span>
            </button>
        </div>

        <div class="pt-3 border-t border-[var(--to-border)]">
            <a href="{{ route('login') }}"
                class="btn-clay-soft w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-xs font-bold rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Back to Sign In</span>
            </a>
        </div>
    </form>
</x-guest-layout>
