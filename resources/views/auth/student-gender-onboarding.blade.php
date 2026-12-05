<x-guest-layout>
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Confirm Student Gender
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed max-w-sm mx-auto">
            UiTM Non-Resident regulations mandate strict single-gender housing. Please select your gender to personalize eligible properties and housemates.
        </p>
    </div>

    <!-- Student Account Info Strip -->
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
                <span class="text-[9px] font-extrabold uppercase tracking-wider px-1.5 py-0.5 bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] rounded">UiTM Student</span>
            </div>
            <p class="text-xs font-bold text-[var(--to-deepest)] truncate mt-0.5">{{ $user->name }}</p>
            <p class="text-[10px] text-[var(--to-ink-muted)] truncate">{{ $user->email }}</p>
        </div>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if (session('info'))
        <div class="flash-alert mb-4 p-3 bg-[var(--to-ice)]/60 border border-[var(--to-border-strong)] rounded-xl text-xs font-medium text-[var(--to-deepest)]">
            {{ session('info') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Gender Selection Form -->
    <form method="POST" action="{{ route('student.gender.save') }}" class="space-y-4">
        @csrf

        <div class="space-y-3">
            <span class="block text-xs font-bold text-[var(--to-deepest)] uppercase tracking-wide">
                Select Your Gender *
            </span>

            <!-- Male Option Card -->
            <label class="relative flex items-center p-4 rounded-2xl border-2 border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] has-checked:border-[var(--to-primary)] has-checked:bg-[var(--to-ice)]/50 cursor-pointer transition shadow-xs group">
                <input type="radio" name="gender" value="Male" required
                    {{ old('gender') === 'Male' ? 'checked' : '' }}
                    class="w-4 h-4 text-[var(--to-primary)] focus:ring-[var(--to-primary)] border-[var(--to-border-strong)]">
                <div class="ml-3.5 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-sky-100 border border-sky-200 text-sky-800 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-xs font-extrabold text-[var(--to-deepest)]">
                            Male Student
                        </span>
                        <span class="block text-[11px] text-[var(--to-ink-muted)] mt-0.5">
                            Browse male-only properties &amp; male roommate compatibility board
                        </span>
                    </div>
                </div>
            </label>

            <!-- Female Option Card -->
            <label class="relative flex items-center p-4 rounded-2xl border-2 border-[var(--to-border)] bg-[var(--to-surface-tint)] hover:border-[var(--to-primary)] has-checked:border-[var(--to-primary)] has-checked:bg-[var(--to-ice)]/50 cursor-pointer transition shadow-xs group">
                <input type="radio" name="gender" value="Female" required
                    {{ old('gender') === 'Female' ? 'checked' : '' }}
                    class="w-4 h-4 text-[var(--to-primary)] focus:ring-[var(--to-primary)] border-[var(--to-border-strong)]">
                <div class="ml-3.5 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-rose-100 border border-rose-200 text-rose-800 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-xs font-extrabold text-[var(--to-deepest)]">
                            Female Student
                        </span>
                        <span class="block text-[11px] text-[var(--to-ink-muted)] mt-0.5">
                            Browse female-only properties &amp; female roommate compatibility board
                        </span>
                    </div>
                </div>
            </label>
        </div>

        <!-- Institutional Security Notice -->
        <div class="p-3 bg-amber-50/80 border border-amber-200 rounded-xl text-[11px] text-amber-900 flex items-start gap-2.5">
            <svg class="w-4 h-4 text-amber-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <span>
                <strong>Institutional Policy:</strong> To maintain strict campus non-resident isolation standards, your gender selection is permanently locked upon confirmation.
            </span>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="btn-clay-primary w-full py-3.5 px-4 text-xs uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer">
                <span>Confirm Gender &amp; Enter Portal</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>
