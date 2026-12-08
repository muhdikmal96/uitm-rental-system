<x-guest-layout>
    <!-- Top Icon Badge -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deepest)] shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-extrabold text-[var(--to-deepest)] tracking-tight">
            Verify Your Email
        </h1>
        <p class="text-xs text-[var(--to-ink-muted)] mt-1 leading-relaxed">
            We have sent a 6-digit confirmation code to:
        </p>
        <span class="inline-block mt-1.5 font-bold text-xs text-[var(--to-deepest)] bg-[var(--to-ice)] px-3 py-1 rounded-full border border-[var(--to-border-strong)]">
            {{ $email }}
        </span>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if (session('error'))
        <div class="flash-alert mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="flash-alert mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- 6-Box OTP Form Component -->
    <div x-data="otpForm()" x-init="init()" class="space-y-6">
        <form id="otp-form" method="POST" action="{{ route('otp.verify') }}" data-no-loader @submit="if (isSubmitting) { $event.preventDefault(); return; } isSubmitting = true;">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="code" :value="fullCode">

            <!-- 6 Individual Digit Boxes -->
            <div class="flex items-center justify-center gap-2 sm:gap-2.5 my-6">
                <template x-for="(digit, index) in digits" :key="index">
                    <input type="text"
                        maxlength="1"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        :id="'digit-' + index"
                        x-model="digits[index]"
                        @input="handleInput(index, $event)"
                        @keydown.backspace="handleBackspace(index, $event)"
                        @keydown.arrow-left="focusPrev(index)"
                        @keydown.arrow-right="focusNext(index)"
                        @paste="handlePaste($event)"
                        class="skeuo-well w-11 h-14 sm:w-12 sm:h-15 text-center text-2xl font-extrabold text-[var(--to-deepest)] rounded-2xl border-2 border-[var(--to-border-strong)] focus:border-[var(--to-primary)] focus:ring-4 focus:ring-[var(--to-primary)]/15 select-all tabular-nums">
                </template>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    :disabled="fullCode.length !== 6 || isSubmitting"
                    :class="fullCode.length === 6 && !isSubmitting ? 'btn-clay-primary cursor-pointer' : 'bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)] cursor-not-allowed'"
                    class="w-full py-3.5 px-4 font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition-all">
                    <svg x-show="isSubmitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display: none;">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="isSubmitting ? 'Verifying...' : 'Verify & Complete Registration'"></span>
                </button>
            </div>
        </form>

        <!-- Resend Code Section -->
        <div class="text-center pt-2">
            <p class="text-xs text-[var(--to-ink-muted)]">
                Did not receive the email?
            </p>
            <div class="mt-1.5">
                <template x-if="countdown > 0">
                    <span class="text-xs text-[var(--to-ink-muted)] font-medium tabular-nums">
                        Resend code in <strong class="text-[var(--to-deep)]" x-text="countdown + 's'"></strong>
                    </span>
                </template>
                <template x-if="countdown === 0">
                    <form method="POST" action="{{ route('otp.resend') }}" class="inline">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button type="submit" class="text-xs font-bold text-[var(--to-deep)] hover:text-[var(--to-deepest)] hover:underline cursor-pointer">
                            Resend Code
                        </button>
                    </form>
                </template>
            </div>
        </div>

        <!-- Change Email Link -->
        <div class="pt-4 border-t border-[var(--to-border)] text-center text-xs text-[var(--to-ink-muted)] font-medium">
            Wrong email address?
            <a href="{{ route('otp.change_email.form') }}" class="font-bold text-[var(--to-deep)] hover:text-[var(--to-deepest)] hover:underline ml-1">
                Change email
            </a>
        </div>
    </div>

    <script>
        function otpForm() {
            return {
                digits: ['', '', '', '', '', ''],
                countdown: 60,
                timer: null,
                isSubmitting: false,
                init() {
                    this.$nextTick(() => {
                        const firstInput = document.getElementById('digit-0');
                        if (firstInput) firstInput.focus();
                    });

                    this.timer = setInterval(() => {
                        if (this.countdown > 0) {
                            this.countdown--;
                        } else {
                            clearInterval(this.timer);
                        }
                    }, 1000);
                },
                get fullCode() {
                    return this.digits.join('');
                },
                handleInput(index, event) {
                    const val = event.target.value.replace(/[^0-9]/g, '');
                    this.digits[index] = val ? val[val.length - 1] : '';

                    if (this.digits[index] && index < 5) {
                        this.focusNext(index);
                    }

                    if (this.fullCode.length === 6) {
                        this.submitOtp();
                    }
                },
                submitOtp() {
                    if (this.isSubmitting || this.fullCode.length !== 6) return;
                    this.isSubmitting = true;
                    this.$nextTick(() => {
                        document.getElementById('otp-form').submit();
                    });
                },
                handleBackspace(index, event) {
                    if (!this.digits[index] && index > 0) {
                        this.focusPrev(index);
                    }
                },
                focusNext(index) {
                    if (index < 5) {
                        const next = document.getElementById('digit-' + (index + 1));
                        if (next) next.focus();
                    }
                },
                focusPrev(index) {
                    if (index > 0) {
                        const prev = document.getElementById('digit-' + (index - 1));
                        if (prev) prev.focus();
                    }
                },
                handlePaste(event) {
                    event.preventDefault();
                    const pasted = (event.clipboardData || window.clipboardData).getData('text');
                    const cleanNumbers = pasted.replace(/[^0-9]/g, '').slice(0, 6);

                    for (let i = 0; i < 6; i++) {
                        this.digits[i] = cleanNumbers[i] || '';
                    }

                    const nextEmpty = this.digits.findIndex(d => d === '');
                    const focusIndex = nextEmpty === -1 ? 5 : nextEmpty;
                    const focusTarget = document.getElementById('digit-' + focusIndex);
                    if (focusTarget) focusTarget.focus();

                    if (this.fullCode.length === 6) {
                        this.submitOtp();
                    }
                }
            }
        }
    </script>
</x-guest-layout>
