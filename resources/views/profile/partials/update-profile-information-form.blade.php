<section>
    <header class="mb-8">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">📝 Profile Information</h3>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __("Update your account's profile information and email address.") }}</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Full Name') }}</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" placeholder="Your full name" class="w-full px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#0F3D2E] focus:border-transparent transition">
                @error('name')<span class="text-red-500 text-sm font-medium mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Email Address') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" placeholder="your@example.com" class="w-full px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#0F3D2E] focus:border-transparent transition">
                @error('email')<span class="text-red-500 text-sm font-medium mt-1 block">{{ $message }}</span>@enderror
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border-l-4 border-amber-500 rounded">
                <p class="text-sm text-amber-800 dark:text-amber-300">
                    {{ __('Your email address is unverified.') }}
                    <button form="send-verification" class="font-semibold hover:underline">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            </div>
        @endif

        <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#0F3D2E] to-[#1a5c43] text-white font-semibold shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">✓ Save Changes</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm text-green-600 dark:text-green-400 font-medium">✓ {{ __('Profile updated successfully!') }}</p>
            @endif
        </div>
    </form>
</section>
