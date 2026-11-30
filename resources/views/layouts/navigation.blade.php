<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm print:hidden">
    <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <!-- UiTM Official Branding Logo & Portal Title -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-10 w-auto object-contain">
                    <div class="border-l border-slate-300 pl-3">
                        <span
                            class="text-xs sm:text-sm font-extrabold tracking-wider text-[#3b0764] block leading-tight">
                            NR ACCOMMODATION PORTAL
                        </span>
                        <span class="text-[10px] text-slate-500 font-semibold tracking-wide block uppercase">
                            UiTM Melaka Jasin Campus
                        </span>
                    </div>
                </a>

                <!-- Navigation Links Based on User Roles (Clean, No Emojis) -->
                <div class="hidden sm:flex sm:items-center sm:gap-2">
                    @if (Auth::user()->role === 'admin')
                        <!-- Admin Navigation Tabs -->
                        <x-nav-link :href="route('admin.properties')" :active="request()->routeIs('admin.properties')">
                            {{ __('Verification Queue') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.properties.all')" :active="request()->routeIs('admin.properties.all')">
                            {{ __('All Properties') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.landlords')" :active="request()->routeIs('admin.landlords')">
                            {{ __('Landlords') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.landlord-reports.index')" :active="request()->routeIs('admin.landlord-reports*')">
                            {{ __('Landlord Reports') }}
                        </x-nav-link>
                    @elseif(Auth::user()->role === 'landlord')
                        <!-- Landlord Navigation Tabs -->
                        <x-nav-link :href="route('landlord.properties')" :active="request()->routeIs('landlord.properties') || request()->routeIs('landlord.dashboard')">
                            {{ __('My Listed Houses') }}
                        </x-nav-link>
                        <x-nav-link :href="route('landlord.properties.create')" :active="request()->routeIs('landlord.properties.create')">
                            {{ __('Register New House') }}
                        </x-nav-link>
                    @else
                        <!-- Student Navigation Tabs -->
                        <x-nav-link :href="route('properties.directory')" :active="request()->routeIs('properties.directory')">
                            {{ __('Find Houses') }}
                        </x-nav-link>
                        <x-nav-link :href="route('housemates.index')" :active="request()->routeIs('housemates*')">
                            {{ __('Find Housemates') }}
                        </x-nav-link>
                        <x-nav-link :href="route('student.accommodation')" :active="request()->routeIs('student.accommodation*')">
                            {{ __('My Accommodation') }}
                        </x-nav-link>
                    @endif

                    <!-- Shared Direct Messages Tab for All Roles -->
                    <x-nav-link :href="route('chat.index')" :active="request()->routeIs('chat*')">
                        {{ __('Messages') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- User Profile Dropdown, Notification Bell & Role Badge -->
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Universal Notification Bell -->
                @include('components.notification-bell')

                <!-- Clean Role Pill -->
                <span
                    class="text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider
                    {{ Auth::user()->role === 'admin' ? 'bg-purple-100 text-[#3b0764] border border-purple-200' : '' }}
                    {{ Auth::user()->role === 'landlord' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                    {{ Auth::user()->role === 'student' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}">
                    {{ Auth::user()->role }}
                </span>

                <x-dropdown align="right" width="64">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-xs font-semibold rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition"
                            title="{{ Auth::user()->name }}">
                            @if (Auth::user()->avatar)
                                <img id="nav-user-avatar" src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}" class="w-6 h-6 rounded-full object-cover flex-shrink-0 border border-slate-200">
                            @else
                                <span id="nav-user-avatar"
                                    class="w-6 h-6 rounded-full bg-[#3b0764] text-white flex-shrink-0 flex items-center justify-center text-[10px] font-bold uppercase">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="inline-block truncate max-w-[170px] whitespace-nowrap text-left align-middle">
                                {{ \Illuminate\Support\Str::words(Auth::user()->name, 3, '...') }}
                            </span>
                            <svg class="fill-current h-3.5 w-3.5 text-slate-400 flex-shrink-0" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- User Identity Summary Header -->
                        <div class="px-4 py-2.5 border-b border-slate-100 bg-slate-50/70">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Signed in as</p>
                            <p class="text-xs font-bold text-slate-800 truncate mt-0.5" title="{{ Auth::user()->name }}">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div class="py-1">
                            <x-dropdown-link :href="route('profile.edit')" class="text-xs">
                                {{ __('My Profile') }}
                            </x-dropdown-link>
                            @if (Auth::user()->role === 'student')
                                <x-dropdown-link :href="route('landlord-reports.index')" class="text-xs">
                                    {{ __('My Landlord Reports') }}
                                </x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('notifications.preferences')" class="text-xs flex items-center justify-between">
                                <span>{{ __('Notification Settings') }}</span>
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-purple-100 text-[#3b0764]">Email</span>
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-xs text-rose-600 font-semibold hover:bg-rose-50">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
