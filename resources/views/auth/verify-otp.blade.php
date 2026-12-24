<x-guest-layout>
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-purple-100/80 border border-purple-200/80 flex items-center justify-center text-purple-800 shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-extrabold text-[#3b0764] tracking-tight">
            Verify Your Email
        </h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            We've sent a 6-digit confirmation code to:
        </p>
        <span class="inline-block mt-1 font-bold text-xs text-purple-900 bg-purple-100/70 px-3 py-1 rounded-full border border-purple-200/60">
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
        <form id="otp-form" method="POST" action="{{ route('otp.verify') }}">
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
                        class="w-11 h-14 sm:w-12 sm:h-15 text-center text-2xl font-black text-[#3b0764] rounded-2xl border-2 border-slate-200 focus:border-purple-700 focus:ring-4 focus:ring-purple-700/10 bg-slate-50/70 shadow-inner transition-all select-all">
                </template>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    :disabled="fullCode.length !== 6"
                    :class="fullCode.length === 6 ? 'bg-[#3b0764] hover:bg-[#2c054b] shadow-md hover:shadow-lg cursor-pointer' : 'bg-slate-300 cursor-not-allowed text-slate-500'"
                    class="w-full py-3.5 px-4 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                    <span>Verify & Complete Registration</span> &rarr;
                </button>
            </div>
        </form>

        <!-- Resend Code Section with Countdown Timer -->
        <div class="text-center pt-2">
            <p class="text-xs text-slate-500">
                Didn't receive the email?
            </p>
            <div class="mt-1.5">
                <template x-if="countdown > 0">
                    <span class="text-xs text-slate-400 font-medium">
                        Resend code in <b class="text-purple-800" x-text="countdown + 's'"></b>
                    </span>
                </template>
                <template x-if="countdown === 0">
                    <form method="POST" action="{{ route('otp.resend') }}" class="inline">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button type="submit" class="text-xs font-bold text-[#3b0764] hover:text-[#2c054b] hover:underline transition">
                            Resend Code
                        </button>
                    </form>
                </template>
            </div>
        </div>

        <!-- Wrong Email / Change Email Link -->
        <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500 font-medium">
            Wrong email address?
            <a href="{{ route('otp.change_email.form') }}" class="font-bold text-[#3b0764] hover:text-[#2c054b] hover:underline ml-1 inline-flex items-center gap-0.5 transition">
                <span>Change email</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

    <!-- Alpine.js 6-Box Logic Script -->
    <script>
        function otpForm() {
            return {
                digits: ['', '', '', '', '', ''],
                countdown: 60,
                timer: null,
                init() {
                    // Auto-focus first digit box
                    this.$nextTick(() => {
                        const firstInput = document.getElementById('digit-0');
                        if (firstInput) firstInput.focus();
                    });

                    // Start 60s countdown timer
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

                    // Auto-submit if all 6 filled
                    if (this.fullCode.length === 6) {
                        this.$nextTick(() => {
                            document.getElementById('otp-form').submit();
                        });
                    }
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
                        this.$nextTick(() => {
                            document.getElementById('otp-form').submit();
                        });
                    }
                }
            }
        }
    </script>
</x-guest-layout>
