<x-app-layout>
    <div class="py-8 bg-slate-100 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Executive Greeting Banner -->
            <div
                class="bg-[#1e1b4b] rounded-2xl shadow-sm p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span
                            class="text-[10px] font-bold tracking-widest uppercase bg-purple-900/90 text-purple-200 px-2.5 py-0.5 rounded border border-purple-700/50">
                            UPNR Management Portal
                        </span>
                        <span class="text-xs text-indigo-300 font-medium">Session 2026/2027</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight mt-2">
                        Welcome back, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-xs text-indigo-200 mt-1">
                        UiTM Cawangan Melaka Kampus Jasin Accommodation Verification & Governance Overview.
                    </p>
                </div>

                <div>
                    <a href="{{ route('admin.properties') }}"
                        class="px-4 py-2.5 bg-[#6b21a8] hover:bg-[#581c87] text-white text-xs font-bold rounded-xl shadow-sm transition inline-flex items-center gap-2">
                        <span>Review Pending Queue</span>
                        <span class="bg-white/20 text-white text-[10px] px-2 py-0.5 rounded-full font-bold">
                            {{ $pendingCount }}
                        </span>
                    </a>
                </div>
            </div>

            <!-- Operational Metrics (Flex Grid Kalis Pecah) -->
            <div class="flex flex-wrap -mx-2">
                <!-- Pending Queue Metric -->
                <div class="w-full sm:w-1/2 lg:w-1/4 px-2 mb-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-full">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Pending
                                Review</span>
                            @if ($pendingCount > 0)
                                <span
                                    class="px-2 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-800">Action
                                    Needed</span>
                            @endif
                        </div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-800">{{ $pendingCount }}</span>
                            <span class="text-xs font-semibold text-slate-400">Listings</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Awaiting ownership verification</p>
                    </div>
                </div>

                <!-- Verified Properties Metric -->
                <div class="w-full sm:w-1/2 lg:w-1/4 px-2 mb-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-full">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Verified
                                Units</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        </div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-800">{{ $verifiedCount }}</span>
                            <span class="text-xs font-semibold text-slate-400">Live</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Available on Student Directory</p>
                    </div>
                </div>

                <!-- Landlords Count Metric -->
                <div class="w-full sm:w-1/2 lg:w-1/4 px-2 mb-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-full">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#3b0764]">Landlords</span>
                            <span class="text-[10px] text-slate-400 font-semibold">Registered</span>
                        </div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-800">{{ $landlordCount }}</span>
                            <span class="text-xs font-semibold text-slate-400">Users</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Active property owners</p>
                    </div>
                </div>

                <!-- Registered Students Metric -->
                <div class="w-full sm:w-1/2 lg:w-1/4 px-2 mb-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-full">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Students</span>
                            <span class="text-[10px] text-slate-400 font-semibold">NR Database</span>
                        </div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-800">{{ $studentCount }}</span>
                            <span class="text-xs font-semibold text-slate-400">Enrolled</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Using accommodation finder</p>
                    </div>
                </div>
            </div>

            <!-- Administrative Quick Links -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-[10px] font-bold tracking-wider uppercase text-slate-400 block mb-3">
                    Administrative Quick Links
                </span>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <a href="{{ route('admin.properties') }}"
                        class="p-3.5 rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Verification Pipeline</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Validate ownership bills</p>
                    </a>

                    <a href="{{ route('admin.properties.all') }}"
                        class="p-3.5 rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Master Properties</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Browse all housing records</p>
                    </a>

                    <a href="{{ route('admin.landlords') }}"
                        class="p-3.5 rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Landlords Directory</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Manage property owners</p>
                    </a>

                    <a href="{{ route('chat.index') }}"
                        class="p-3.5 rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Direct Enquiries</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Communicate with users</p>
                    </a>
                </div>
            </div>

            <!-- Main Content Area: Split 70% / 30% Menggunakan Flexbox -->
            <div class="flex flex-col lg:flex-row gap-6 items-start">

                <!-- Left Panel: Pending Verifications (Kekal Lebar 68%) -->
                <div
                    class="w-full lg:w-8/12 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                                Pending Ownership Verifications
                            </h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">Submissions awaiting administrative approval
                            </p>
                        </div>
                        <a href="{{ route('admin.properties') }}"
                            class="text-xs font-bold text-[#6b21a8] hover:underline">
                            View All Queue &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Property</th>
                                    <th class="py-3 px-4 font-bold">Landlord</th>
                                    <th class="py-3 px-4 font-bold">Rent</th>
                                    <th class="py-3 px-4 font-bold text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-600">
                                @forelse($recentPending as $prop)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="py-3.5 px-4">
                                            <p class="font-bold text-slate-800">{{ $prop->title }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ $prop->address }}</p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-slate-700">{{ $prop->landlord->name }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ $prop->landlord->phone_number }}
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-[#3b0764]">
                                            RM {{ number_format($prop->monthly_rent, 0) }}/mo
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <a href="{{ route('admin.properties') }}"
                                                class="px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-lg transition inline-block">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-slate-400 text-xs">
                                            No listings currently awaiting verification in the queue.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Panel: Recent Landlords (Lebar 32%) -->
                <div class="w-full lg:w-4/12 bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                            Recent Landlords
                        </h2>
                        <a href="{{ route('admin.landlords') }}"
                            class="text-xs font-bold text-[#6b21a8] hover:underline">
                            Directory &rarr;
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($recentLandlords as $landlord)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-8 h-8 rounded-full bg-purple-100 text-[#3b0764] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                        {{ strtoupper(substr($landlord->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $landlord->name }}</p>
                                        <p class="text-[10px] text-slate-400 truncate">{{ $landlord->email }}</p>
                                    </div>
                                </div>
                                <span
                                    class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-600 rounded flex-shrink-0">
                                    {{ $landlord->properties_count }} unit(s)
                                </span>
                            </div>
                        @empty
                            <div class="p-6 text-center text-slate-400 text-xs">
                                No registered landlords yet.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 p-3 bg-slate-50 border border-slate-200 rounded-xl text-[11px] text-slate-500">
                        <span class="font-bold text-slate-700 block">Governance Policy:</span>
                        All off-campus listings require utility bill validation before approval to safeguard UiTM
                        students.
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
