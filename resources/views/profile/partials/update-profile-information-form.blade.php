<section>
    <header class="mb-7 border-b border-[var(--to-border)] pb-4">
        <h2 class="text-lg font-extrabold text-[var(--to-ink)] tracking-tight">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-xs text-[var(--to-ink-muted)]">
            {{ __('Update your personal information and contact details.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <!-- Row 1: Full Name -->
        <div>
            <label for="name" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                {{ __('Full Name') }} <span class="text-rose-600">*</span>
            </label>
            <input id="name" name="name" type="text"
                value="{{ strtoupper(old('name', $user->name)) }}" required autocomplete="name"
                maxlength="100"
                pattern="[A-Za-z\s@'.\-\/]{2,100}"
                title="Please enter a valid full name using letters only (no numbers or special symbols)."
                oninput="const s=this.selectionStart; this.value=this.value.replace(/[^A-Za-z\s@'.\-\/]/g, '').toUpperCase(); this.setSelectionRange(s, s);"
                class="skeuo-well w-full text-sm rounded-xl uppercase focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)] px-4 py-3 font-medium text-[var(--to-ink)]" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Row 2: Phone & Email -->
        @php
            $isEmailLocked = $user->google_id || $user->role === 'student';
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="phone_number" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                    {{ __('Phone Number / WhatsApp') }}
                </label>
                <input id="phone_number" name="phone_number" type="tel"
                    value="{{ old('phone_number', $user->phone_number) }}"
                    inputmode="tel"
                    maxlength="16"
                    pattern="^\+?(?:[\-\s]*\d){8,15}[\-\s]*$"
                    title="Please enter a valid phone number (8 to 15 digits, e.g. +60194374069)."
                    oninput="this.value = this.value.replace(/[^0-9+\-\s]/g, '')"
                    placeholder="e.g. +60194374069"
                    class="skeuo-well w-full text-sm rounded-xl focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)] px-4 py-3 font-medium text-[var(--to-ink)] tabular-nums" />
                <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                    {{ __('Email Address') }} <span class="text-rose-600">*</span>
                </label>
                <input id="email" name="email" type="email"
                    value="{{ old('email', $user->email) }}" required autocomplete="username"
                    maxlength="255"
                    oninput="this.value = this.value.replace(/\s+/g, '')"
                    {{ $isEmailLocked ? 'readonly' : '' }}
                    class="w-full text-sm rounded-xl px-4 py-3 font-medium {{ $isEmailLocked ? 'border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-ink-muted)] cursor-not-allowed select-none' : 'skeuo-well focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)] text-[var(--to-ink)]' }}" />
                @if ($isEmailLocked)
                    <p class="text-[11px] text-[var(--to-ink-muted)] mt-1.5">Managed via Google Single Sign-On.</p>
                @endif
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-3 text-xs text-amber-800">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="underline hover:text-amber-950 ml-1 font-semibold">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Row 3: Gender & Role -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @if ($user->role === 'student')
                <div>
                    <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                        {{ __('Gender') }}
                    </label>
                    <input type="text"
                        value="{{ ucfirst($user->gender ?? 'Not specified') }}"
                        disabled
                        class="w-full text-sm rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-ink-muted)] cursor-not-allowed px-4 py-3 font-medium select-none" />
                    <p class="text-[11px] text-[var(--to-ink-muted)] mt-1.5">Fixed per UiTM Gender Isolation Housing Policy.</p>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                    {{ __('Account Role') }}
                </label>
                <input type="text"
                    value="{{ ucfirst($user->role) }}"
                    disabled
                    class="w-full text-sm rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-ink-muted)] cursor-not-allowed px-4 py-3 font-medium select-none" />
            </div>
        </div>

        <!-- Row 4: Student ID -->
        @if ($user->role === 'student')
            <div>
                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                    {{ __('Student ID') }}
                </label>
                <input type="text"
                    value="{{ $user->student_id ?: (preg_match('/^(\d+)/', $user->email, $m) ? $m[1] : 'Synced via UiTM SSO') }}"
                    disabled
                    class="w-full text-sm rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-ink-muted)] cursor-not-allowed px-4 py-3 font-mono tabular-nums select-none" />
            </div>
        @endif

        <!-- Submit Button -->
        <div class="pt-3 flex items-center gap-4">
            <button type="submit"
                class="btn-clay-primary px-6 py-3 text-xs font-bold rounded-xl cursor-pointer">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated' || session('success'))
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-xs font-bold text-emerald-700">
                    {{ __('Saved successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
