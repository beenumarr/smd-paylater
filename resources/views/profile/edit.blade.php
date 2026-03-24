<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">👤 My Profile</h2>
            <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition">← Back to Dashboard</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Profile Information Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 md:p-8">
                <div class="flex items-center gap-6 mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-r from-[#0F3D2E] to-[#1a5c43] flex items-center justify-center text-white font-bold text-2xl">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-600 dark:text-gray-400">{{ auth()->user()->email }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Admin Account</p>
                    </div>
                </div>
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Password Update Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 md:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Delete Account Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 md:p-8 border-l-4 border-red-500">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
