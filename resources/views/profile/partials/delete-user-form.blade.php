<section class="space-y-4">
    <header>
        <h2 class="text-base font-semibold text-rose-900">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            {{ __('Permanently delete your account and all associated listings and data.') }}
        </p>
    </header>

    <div class="p-4 bg-rose-50/50 border border-rose-200/60 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="text-xs text-rose-800 leading-relaxed">
            <p class="font-medium">
                {{ __('Once your account is deleted, all resources and data will be permanently removed.') }}
            </p>
        </div>

        <button type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer flex-shrink-0 self-start sm:self-auto">
            {{ __('Delete Account') }}
        </button>
    </div>

    <!-- Confirmation Modal -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-base font-semibold text-slate-900">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm account deletion.') }}
            </p>

            <div class="mt-5">
                <label for="delete_password" class="sr-only">{{ __('Password') }}</label>
                <input
                    id="delete_password"
                    name="password"
                    type="password"
                    class="w-full text-xs rounded-xl border-slate-300 focus:border-rose-600 focus:ring-rose-600 px-3.5 py-2.5 shadow-2xs text-slate-800"
                    placeholder="{{ __('Enter your password to confirm') }}"
                    required
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button" x-on:click="$dispatch('close')"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition cursor-pointer">
                    {{ __('Cancel') }}
                </button>

                <button type="submit"
                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
