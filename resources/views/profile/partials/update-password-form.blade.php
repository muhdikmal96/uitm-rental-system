<section>
    <header class="mb-8 border-b border-slate-100 pb-5">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">
            {{ __('Update Password') }}
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            {{ __('Ensure your account is using a secure, random password.') }}
        </p>
    </header>

    @if ($user->google_id)
        <!-- Google SSO Protected Notice -->
        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-start gap-4">
            <svg class="w-6 h-6 flex-shrink-0 mt-0.5" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
            </svg>
            <div>
                <p class="font-bold text-slate-800 text-sm">{{ __('Google Single Sign-On Active') }}</p>
                <p class="text-slate-500 mt-1 leading-relaxed">
                    {{ __('Your account is authenticated via Google. Password and credentials security are managed directly by your Google account.') }}
                </p>
            </div>
        </div>
    @else
        <!-- Manual Password Update Form -->
        <form method="post" action="{{ route('password.update') }}" class="space-y-6" x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
            @csrf
            @method('put')

            <!-- Row 1: Current Password (Full Width) -->
            <div>
                <label for="update_password_current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    {{ __('Current Password') }} <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input id="update_password_current_password" name="current_password"
                        :type="showCurrent ? 'text' : 'password'"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-[#3b0764] focus:ring-[#3b0764] px-4 pr-11 py-3 shadow-2xs font-medium text-slate-900 transition"
                        autocomplete="current-password" required />
                    <button type="button" @click="showCurrent = !showCurrent"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                        <template x-if="!showCurrent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </template>
                        <template x-if="showCurrent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </template>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            </div>

            <!-- Row 2: New & Confirm Password (2 Columns) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="update_password_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        {{ __('New Password') }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="update_password_password" name="password"
                            :type="showNew ? 'text' : 'password'"
                            class="w-full text-sm rounded-xl border-slate-300 focus:border-[#3b0764] focus:ring-[#3b0764] px-4 pr-11 py-3 shadow-2xs font-medium text-slate-900 transition"
                            autocomplete="new-password" required />
                        <button type="button" @click="showNew = !showNew"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                            <template x-if="!showNew">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </template>
                            <template x-if="showNew">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </template>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>

                <div>
                    <label for="update_password_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        {{ __('Confirm Password') }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="update_password_password_confirmation" name="password_confirmation"
                            :type="showConfirm ? 'text' : 'password'"
                            class="w-full text-sm rounded-xl border-slate-300 focus:border-[#3b0764] focus:ring-[#3b0764] px-4 pr-11 py-3 shadow-2xs font-medium text-slate-900 transition"
                            autocomplete="new-password" required />
                        <button type="button" @click="showConfirm = !showConfirm"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                            <template x-if="!showConfirm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </template>
                            <template x-if="showConfirm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </template>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <p class="text-xs text-slate-500">
                {{ __('Must contain at least 8 characters, including 1 uppercase letter, 1 number, and 1 symbol.') }}
            </p>

            <!-- Submit Button -->
            <div class="pt-4 flex items-center gap-4">
                <button type="submit"
                    class="px-6 py-3 bg-[#3b0764] hover:bg-[#2c054b] text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer">
                    {{ __('Update Password') }}
                </button>

                @if (session('status') === 'password-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="text-xs font-semibold text-emerald-600">
                        {{ __('Password updated successfully.') }}
                    </p>
                @endif
            </div>
        </form>
    @endif
</section>
