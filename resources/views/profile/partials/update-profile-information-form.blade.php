@php
    $isEmailLocked = $user->google_id || $user->role === 'student';
    $studentIdDisplay = $user->student_id ?: (preg_match('/^(\d+)/', $user->email, $m) ? $m[1] : 'Synced via UiTM SSO');
@endphp

<section>
    <header class="mb-7 border-b border-[var(--to-border)] pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-[var(--to-ink)] tracking-tight"
                x-text="editingProfile ? 'Edit Profile Information' : 'Profile Information'">
                {{ __('Profile Information') }}
            </h2>
            <p class="mt-1 text-xs text-[var(--to-ink-muted)]"
                x-text="editingProfile ? 'Update personal information and contact details.' : 'View registered account information and contact details.'">
                {{ __('View registered account information and contact details.') }}
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <button type="button" x-show="editingProfile" x-cloak @click="cancelEdit()"
                class="btn-clay-soft px-4 py-2.5 text-xs font-bold rounded-xl">Cancel</button>
            <button type="button" x-show="!editingProfile" @click="editingProfile = true"
                class="btn-clay-primary inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>{{ __('Edit Profile') }}</span>
            </button>
        </div>
    </header>

    <!-- View Profile Mode (Read-Only) -->
    <div x-show="!editingProfile" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2 rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] px-4 py-3.5">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)]">
                    {{ __('Full Name') }}
                </span>
                <p class="mt-1 text-sm font-bold text-[var(--to-ink)]">
                    {{ strtoupper($user->name) }}
                </p>
            </div>

            <div class="rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] px-4 py-3.5">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)]">
                    {{ __('Phone Number / WhatsApp') }}
                </span>
                <p class="mt-1 text-sm font-semibold text-[var(--to-ink)] tabular-nums">
                    {{ $user->phone_number ?: 'Not provided' }}
                </p>
            </div>

            <div class="rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] px-4 py-3.5">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)]">
                    {{ __('Email Address') }}
                </span>
                <p class="mt-1 text-sm font-semibold text-[var(--to-ink)] break-all">
                    {{ $user->email }}
                </p>
                @if ($isEmailLocked)
                    <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">Managed via Google Single Sign-On.</p>
                @endif
            </div>

            @if ($user->role === 'student')
                <div class="rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] px-4 py-3.5">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)]">
                        {{ __('Gender') }}
                    </span>
                    <p class="mt-1 text-sm font-semibold text-[var(--to-ink)]">
                        {{ ucfirst($user->gender ?? 'Not specified') }}
                    </p>
                </div>
            @endif

            <div class="rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] px-4 py-3.5">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)]">
                    {{ __('Account Role') }}
                </span>
                <p class="mt-1 text-sm font-semibold text-[var(--to-ink)]">
                    {{ ucfirst($user->role) }}
                </p>
            </div>

            @if ($user->role === 'student')
                <div class="md:col-span-2 rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] px-4 py-3.5">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)]">
                        {{ __('Student ID') }}
                    </span>
                    <p class="mt-1 text-sm font-mono font-semibold text-[var(--to-ink)] tabular-nums">
                        {{ $studentIdDisplay }}
                    </p>
                </div>
            @endif
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Edit Profile Mode -->
    <form x-ref="profileForm" x-show="editingProfile" x-cloak method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('patch')

        <input type="file" name="avatar" x-ref="avatarInput" accept="image/*" class="hidden" @change="selectAvatar($event)">
        <x-input-error class="mt-2" :messages="$errors->get('avatar')" />

        <!-- Row 1: Full Name -->
        <div>
            <label for="name" class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                {{ __('Full Name') }} <span class="text-rose-600">*</span>
            </label>
            <input id="name" name="name" @readonly($user->role === 'landlord' && ($user->isIdentityVerified() || $user->verification_status === 'pending_manual_review')) type="text"
                value="{{ strtoupper(old('name', $user->name)) }}" required autocomplete="name"
                maxlength="100"
                pattern="[A-Za-z\s@'.\-\/]{2,100}"
                title="Please enter a valid full name using letters only (no numbers or special symbols)."
                oninput="const s=this.selectionStart; this.value=this.value.replace(/[^A-Za-z\s@'.\-\/]/g, '').toUpperCase(); this.setSelectionRange(s, s);"
                class="skeuo-well w-full text-sm rounded-xl uppercase focus:border-[var(--to-primary)] focus:ring-[var(--to-primary)] px-4 py-3 font-medium text-[var(--to-ink)]" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Row 2: Phone & Email -->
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
        <div class="pt-3 flex items-center gap-3">
            <button type="submit"
                class="btn-clay-primary px-6 py-3 text-xs font-bold rounded-xl cursor-pointer">
                {{ __('Save Changes') }}
            </button>
            <button type="button" @click="cancelEdit()"
                class="btn-clay-soft px-5 py-3 text-xs font-bold rounded-xl cursor-pointer">
                {{ __('Cancel') }}
            </button>
        </div>
    </form>
</section>
