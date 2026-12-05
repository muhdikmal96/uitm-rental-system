<x-guest-layout>
    <!-- Top Icon Badge -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
        </div>
    </div>

    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Confirm Password
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-[var(--to-deepest)] uppercase tracking-wide mb-1.5">
                {{ __('Password') }}
            </label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] px-3.5 py-3 focus:border-[var(--to-primary)] focus:ring-2 focus:ring-[var(--to-primary)]/20 transition shadow-inner">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-1">
            <button type="submit"
                class="btn-clay-primary w-full py-3.5 px-4 text-xs uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer">
                <span>{{ __('Confirm') }}</span>
            </button>
        </div>
    </form>
</x-guest-layout>
