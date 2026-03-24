<section>
    <header class="mb-8">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">🔐 Update Password</h3>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="space-y-4">
            <div>
                <label for="update_password_current_password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Current Password') }}</label>
                <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" placeholder="Enter your current password" class="w-full px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#0F3D2E] focus:border-transparent transition">
                @error('current_password', 'updatePassword')<span class="text-red-500 text-sm font-medium mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div>
                <label for="update_password_password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('New Password') }}</label>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password" placeholder="Enter a strong new password" class="w-full px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#0F3D2E] focus:border-transparent transition">
                @error('password', 'updatePassword')<span class="text-red-500 text-sm font-medium mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Confirm Password') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirm your new password" class="w-full px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#0F3D2E] focus:border-transparent transition">
                @error('password_confirmation', 'updatePassword')<span class="text-red-500 text-sm font-medium mt-1 block">{{ $message }}</span>@enderror
            </div>
        </div>

        <!-- Password Requirements -->
        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 rounded">
            <p class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">💡 Password Requirements:</p>
            <ul class="text-xs text-blue-800 dark:text-blue-200 space-y-1">
                <li>✓ At least 8 characters long</li>
                <li>✓ Mix of uppercase and lowercase letters</li>
                <li>✓ At least one number</li>
                <li>✓ At least one special character (!@#$%)</li>
            </ul>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#0F3D2E] to-[#1a5c43] text-white font-semibold shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">✓ Update Password</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm text-green-600 dark:text-green-400 font-medium">✓ {{ __('Password updated successfully!') }}</p>
            @endif
        </div>
    </form>
</section>
