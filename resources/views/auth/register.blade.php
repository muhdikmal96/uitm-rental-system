<x-guest-layout>
    <!-- Registration Successful Modal Popup (3-Second Auto-Redirect) -->
    @if (session('registration_success'))
        <div x-data="{ countdown: 3 }" x-init="let timer = setInterval(() => {
            countdown--;
            if (countdown <= 0) {
                clearInterval(timer);
                window.location.href = '{{ route('login') }}';
            }
        }, 1000)"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl text-center space-y-4">

                <!-- Success Vector Icon -->
                <div
                    class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-inner">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-800 uppercase tracking-wide">
                        Registration Successful!
                    </h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Your account has been successfully created in the NR-AMS UiTM Jasin portal.
                    </p>
                </div>

                <!-- Live Countdown Notice -->
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-xs text-slate-700">
                    Redirecting to login portal in <span class="font-black text-[#3b0764] text-sm"
                        x-text="countdown"></span> second(s)...
                </div>

                <!-- Instant Manual Action Button -->
                <a href="{{ route('login') }}"
                    class="inline-block w-full py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition tracking-wider uppercase">
                    Log In Now
                </a>
            </div>
        </div>
    @endif

    <div x-data="{
        selectedRole: 'student',
        showPassword: false,
        showConfirmPassword: false
    }" class="space-y-6">

        <!-- Local UiTM Branding Header -->
        <div class="text-center space-y-2">
            <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-12 mx-auto object-contain">
            <h1 class="text-base font-extrabold text-[#3b0764] tracking-wide uppercase">
                Create New Account
            </h1>
            <p class="text-xs text-slate-500">
                NR Accommodation Management System &bull; UiTM Jasin
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Role Selector Tabs -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Register As:</label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="selectedRole = 'student'"
                        :class="selectedRole === 'student' ?
                            'border-[#3b0764] bg-purple-50 text-[#3b0764] font-bold shadow-sm' :
                            'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                        class="py-2.5 px-3 rounded-xl border text-xs text-center transition">
                        UiTM Student
                    </button>
                    <button type="button" @click="selectedRole = 'landlord'"
                        :class="selectedRole === 'landlord' ?
                            'border-[#3b0764] bg-purple-50 text-[#3b0764] font-bold shadow-sm' :
                            'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                        class="py-2.5 px-3 rounded-xl border text-xs text-center transition">
                        Property Landlord
                    </button>
                </div>
                <input type="hidden" name="role" :value="selectedRole">
                <x-input-error :messages="$errors->get('role')" class="mt-1" />
            </div>

            <!-- Full Name -->
            <div>
                <x-input-label for="name" :value="__('Full Name')" class="text-xs font-bold uppercase text-slate-700" />
                <x-text-input id="name" class="block mt-1 w-full text-xs rounded-xl border-slate-300"
                    type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold uppercase text-slate-700" />
                <x-text-input id="email" class="block mt-1 w-full text-xs rounded-xl border-slate-300"
                    type="email" name="email" :value="old('email')" required autocomplete="username"
                    ::placeholder="selectedRole === 'student' ? 'e.g. 202412345678@student.uitm.edu.my' : 'e.g. landlord@gmail.com'" />
                <p x-show="selectedRole === 'student'" class="text-[10px] text-slate-500 mt-1">
                    * Must use official UiTM student domain: <span
                        class="font-bold text-[#3b0764]">@student.uitm.edu.my</span>
                </p>
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Phone Number -->
            <div>
                <x-input-label for="phone_number" :value="__('Phone Number')"
                    class="text-xs font-bold uppercase text-slate-700" />
                <x-text-input id="phone_number" class="block mt-1 w-full text-xs rounded-xl border-slate-300"
                    type="text" name="phone_number" :value="old('phone_number')" required placeholder="e.g. 0123456789" />
                <x-input-error :messages="$errors->get('phone_number')" class="mt-1" />
            </div>

            <!-- Student ID (12-Digit Numeric Constraint) -->
            <div x-show="selectedRole === 'student'" x-transition>
                <x-input-label for="student_id" :value="__('UiTM Student ID Number (10 Digits)')" class="text-xs font-bold uppercase text-slate-700" />
                <input id="student_id" type="text" inputmode="numeric" maxlength="10" name="student_id"
                    value="{{ old('student_id') }}" placeholder="e.g. 2024123456"
                    @input="$el.value = $el.value.replace(/[^0-9]/g, '').slice(0, 10)"
                    class="block mt-1 w-full text-xs rounded-xl border-slate-300 focus:border-purple-600 focus:ring-purple-600 shadow-sm" />
                <p class="text-[10px] text-slate-400 mt-1">Exactly 10 numeric digits required.</p>
                <x-input-error :messages="$errors->get('student_id')" class="mt-1" />
            </div>

            <!-- Password with Show/Hide Eye Toggle -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-xs font-bold uppercase text-slate-700" />
                <div class="relative mt-1">
                    <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                        autocomplete="new-password"
                        class="block w-full text-xs rounded-xl border-slate-300 pr-10 focus:border-purple-600 focus:ring-purple-600 shadow-sm" />
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Confirm Password with Show/Hide Eye Toggle -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')"
                    class="text-xs font-bold uppercase text-slate-700" />
                <div class="relative mt-1">
                    <input id="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'"
                        name="password_confirmation" required autocomplete="new-password"
                        class="block w-full text-xs rounded-xl border-slate-300 pr-10 focus:border-purple-600 focus:ring-purple-600 shadow-sm" />
                    <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <svg x-show="!showConfirmPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showConfirmPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <!-- Submit Button & Login Link -->
            <div class="pt-2 flex flex-col gap-3">
                <button type="submit"
                    class="w-full py-3 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition tracking-wider uppercase">
                    Register Account
                </button>

                <div class="text-center">
                    <a class="text-xs text-slate-500 hover:text-slate-800 underline font-semibold"
                        href="{{ route('login') }}">
                        {{ __('Already registered? Log in here') }}
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
