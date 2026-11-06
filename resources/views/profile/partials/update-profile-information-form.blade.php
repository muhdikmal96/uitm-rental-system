<section>
    <header class="mb-8 border-b border-slate-100 pb-5">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            {{ __('Update your personal information and contact details.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <!-- Row 1: Full Name (Full Width) -->
        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                {{ __('Full Name') }} <span class="text-rose-500">*</span>
            </label>
            <input id="name" name="name" type="text"
                value="{{ old('name', $user->name) }}" required autocomplete="name"
                class="w-full text-sm rounded-xl border-slate-300 focus:border-[#3b0764] focus:ring-[#3b0764] px-4 py-3 shadow-2xs font-medium text-slate-900 transition" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Row 2: Phone & Email (2 Columns with generous gap) -->
        @php
            $isEmailLocked = $user->google_id || $user->role === 'student';
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="phone_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    {{ __('Phone Number / WhatsApp') }}
                </label>
                <input id="phone_number" name="phone_number" type="tel"
                    value="{{ old('phone_number', $user->phone_number) }}"
                    placeholder="e.g. +60194374069"
                    class="w-full text-sm rounded-xl border-slate-300 focus:border-[#3b0764] focus:ring-[#3b0764] px-4 py-3 shadow-2xs font-medium text-slate-900 transition" />
                <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    {{ __('Email Address') }} <span class="text-rose-500">*</span>
                </label>
                <input id="email" name="email" type="email"
                    value="{{ old('email', $user->email) }}" required autocomplete="username"
                    {{ $isEmailLocked ? 'readonly' : '' }}
                    class="w-full text-sm rounded-xl px-4 py-3 font-medium transition {{ $isEmailLocked ? 'border-slate-200 bg-slate-50 text-slate-500 cursor-not-allowed select-none' : 'border-slate-300 focus:border-[#3b0764] focus:ring-[#3b0764] text-slate-900 shadow-2xs' }}" />
                @if ($isEmailLocked)
                    <p class="text-[11px] text-slate-400 mt-1.5">Managed via Google Single Sign-On.</p>
                @endif
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-3 text-xs text-amber-700">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="underline hover:text-amber-900 ml-1 font-semibold">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Row 3: Gender & Role (Gender only displayed for Students) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if ($user->role === 'student')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        {{ __('Gender') }}
                    </label>
                    <input type="text"
                        value="{{ ucfirst($user->gender ?? 'Not specified') }}"
                        disabled
                        class="w-full text-sm rounded-xl border-slate-200 bg-slate-50 text-slate-500 cursor-not-allowed px-4 py-3 font-medium select-none" />
                    <p class="text-[11px] text-slate-400 mt-1.5">Fixed per UiTM Gender Isolation Housing Policy.</p>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    {{ __('Account Role') }}
                </label>
                <input type="text"
                    value="{{ ucfirst($user->role) }}"
                    disabled
                    class="w-full text-sm rounded-xl border-slate-200 bg-slate-50 text-slate-500 cursor-not-allowed px-4 py-3 font-medium select-none" />
            </div>
        </div>

        <!-- Row 4: Student ID (Only for Students) -->
        @if ($user->role === 'student')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    {{ __('Student ID') }}
                </label>
                <input type="text"
                    value="{{ $user->student_id ?: (preg_match('/^(\d+)/', $user->email, $m) ? $m[1] : 'Synced via UiTM SSO') }}"
                    disabled
                    class="w-full text-sm rounded-xl border-slate-200 bg-slate-50 text-slate-500 cursor-not-allowed px-4 py-3 font-mono select-none" />
            </div>
        @endif

        <!-- Submit Button -->
        <div class="pt-4 flex items-center gap-4">
            <button type="submit"
                class="px-6 py-3 bg-[#3b0764] hover:bg-[#2c054b] text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated' || session('success'))
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-xs font-semibold text-emerald-600">
                    {{ __('Saved successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
