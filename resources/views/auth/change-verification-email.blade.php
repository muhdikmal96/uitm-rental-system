<x-guest-layout>
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-purple-100/80 border border-purple-200/80 flex items-center justify-center text-purple-800 shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[#3b0764] tracking-tight">
            Update Email Address
        </h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Enter your correct email address below. We'll send a fresh 6-digit verification code right away.
        </p>
    </div>

    <!-- Read-Only Existing Details Card (Shows user they don't have to re-fill anything) -->
    <div class="mb-5 p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/80">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Account Details</span>
            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-full">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
                Details Preserved
            </span>
        </div>
        <div class="space-y-1.5 text-xs">
            <div class="flex items-center gap-2 text-slate-700">
                <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="font-semibold text-slate-900 truncate">{{ $user->name }}</span>
            </div>
            @if ($user->phone_number)
                <div class="flex items-center gap-2 text-slate-600">
                    <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span class="font-medium text-slate-700">{{ $user->phone_number }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if ($errors->any())
        <div class="flash-alert mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Change Email Form -->
    <form method="POST" action="{{ route('otp.change_email.save') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="current_email" value="{{ $currentEmail }}">

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                Correct Email Address *
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email', $currentEmail) }}" required autofocus
                    placeholder="e.g. yourname@example.com"
                    class="w-full text-xs rounded-xl border-slate-200 pl-10 pr-3.5 py-3 focus:ring-purple-600 focus:border-purple-600 bg-slate-50/60 shadow-xs">
            </div>
            <p class="text-[10px] text-slate-400 mt-1">Make sure you have active access to this inbox.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="w-full py-3.5 px-4 bg-[#3b0764] hover:bg-[#2c054b] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                <span>Update Email & Send Code</span> &rarr;
            </button>
        </div>

        <!-- Back to OTP Form -->
        <div class="pt-3 border-t border-slate-100 text-center">
            <a href="{{ route('otp.verify.form') }}" class="text-xs text-slate-500 hover:text-purple-800 font-medium hover:underline transition">
                &larr; Back to verification screen
            </a>
        </div>
    </form>
</x-guest-layout>
