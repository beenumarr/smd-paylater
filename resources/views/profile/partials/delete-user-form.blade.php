<section class="space-y-6">
    <header class="mb-8">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">⚠️ Delete Account</h3>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}</p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-6 py-3 rounded-xl bg-red-500 text-white font-semibold hover:bg-red-600 transition"
    >{{ __('🗑️ Delete Account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 md:p-8">
            @csrf
            @method('delete')

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ __('Are you sure you want to delete your account?') }}
                </h2>

                <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>
            </div>

            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded">
                <p class="text-sm text-red-800 dark:text-red-300">
                    <strong>⚠️ Warning:</strong> This action cannot be undone. All your data will be lost forever.
                </p>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Confirm with your password') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                    placeholder="{{ __('Enter your password') }}"
                    required
                />
                @error('password', 'userDeletion')<span class="text-red-500 text-sm font-medium mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div class="flex gap-4 justify-end">
                <button x-on:click="$dispatch('close')" class="px-6 py-3 rounded-xl border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    {{ __('← Cancel') }}
                </button>

                <button type="submit" class="px-6 py-3 rounded-xl bg-red-500 text-white font-semibold hover:bg-red-600 transition">
                    {{ __('🗑️ Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
