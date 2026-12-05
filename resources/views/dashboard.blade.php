<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-[var(--to-deepest)] leading-tight tracking-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 animate-enter">
            <div class="card-clay overflow-hidden">
                <div class="p-6 text-sm font-semibold text-[var(--to-deepest)]">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
