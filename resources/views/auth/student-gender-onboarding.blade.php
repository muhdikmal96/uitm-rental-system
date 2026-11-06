<x-guest-layout>
    <!-- Top Icon Badge (Squircle) -->
    <div class="flex justify-center mb-4">
        <div class="w-12 h-12 rounded-2xl bg-purple-100/80 border border-purple-200/80 flex items-center justify-center text-purple-800 shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
    </div>

    <!-- Header Text -->
    <div class="text-center mb-5">
        <h1 class="text-xl font-extrabold text-[#3b0764] tracking-tight">
            Confirm Student Gender
        </h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed max-w-sm mx-auto">
            UiTM Non-Resident regulations mandate strict single-gender housing. Please select your gender to personalize eligible properties and housemates.
        </p>
    </div>

    <!-- Student Account Info Strip -->
    <div class="mb-5 p-3 rounded-2xl bg-purple-50/70 border border-purple-100 flex items-center gap-3">
        @if ($user->avatar)
            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-full object-cover border border-purple-200 shadow-xs flex-shrink-0">
        @else
            <div class="w-9 h-9 rounded-full bg-purple-200 text-purple-900 font-bold text-xs flex items-center justify-center flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-1.5">
                <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 bg-purple-200 text-purple-900 rounded">UiTM Student</span>
            </div>
            <p class="text-xs font-bold text-slate-800 truncate mt-0.5">{{ $user->name }}</p>
            <p class="text-[10px] text-slate-500 truncate">{{ $user->email }}</p>
        </div>
    </div>

    <!-- Flash Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if (session('info'))
        <div class="flash-alert mb-4 p-3 bg-purple-50 border border-purple-200 rounded-xl text-xs font-medium text-purple-800">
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
            <span class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                Select Your Gender *
            </span>

            <!-- Male Option Card -->
            <label class="relative flex items-center p-4 rounded-2xl border-2 border-slate-200 hover:border-purple-300 has-checked:border-purple-600 has-checked:bg-purple-50/60 cursor-pointer transition shadow-2xs group">
                <input type="radio" name="gender" value="Male" required
                    {{ old('gender') === 'Male' ? 'checked' : '' }}
                    class="w-4 h-4 text-[#3b0764] focus:ring-purple-600 border-slate-300">
                <div class="ml-3.5 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center text-xl flex-shrink-0">
                        👨
                    </span>
                    <div>
                        <span class="block text-xs font-extrabold text-slate-800 group-hover:text-purple-950">
                            Male Student
                        </span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">
                            Browse male-only properties & male roommate compatibility board
                        </span>
                    </div>
                </div>
            </label>

            <!-- Female Option Card -->
            <label class="relative flex items-center p-4 rounded-2xl border-2 border-slate-200 hover:border-purple-300 has-checked:border-purple-600 has-checked:bg-purple-50/60 cursor-pointer transition shadow-2xs group">
                <input type="radio" name="gender" value="Female" required
                    {{ old('gender') === 'Female' ? 'checked' : '' }}
                    class="w-4 h-4 text-[#3b0764] focus:ring-purple-600 border-slate-300">
                <div class="ml-3.5 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-pink-100 text-pink-800 flex items-center justify-center text-xl flex-shrink-0">
                        👩
                    </span>
                    <div>
                        <span class="block text-xs font-extrabold text-slate-800 group-hover:text-purple-950">
                            Female Student
                        </span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">
                            Browse female-only properties & female roommate compatibility board
                        </span>
                    </div>
                </div>
            </label>
        </div>

        <!-- Institutional Security Notice -->
        <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl text-[11px] text-amber-900 flex items-start gap-2">
            <span class="text-xs">🔒</span>
            <span>
                <strong>Institutional Policy:</strong> To maintain strict campus non-resident isolation standards, your gender selection is permanently locked upon confirmation.
            </span>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="w-full py-3.5 px-4 bg-[#3b0764] hover:bg-[#2c054b] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                <span>Confirm Gender & Enter Portal</span> &rarr;
            </button>
        </div>
    </form>
</x-guest-layout>
