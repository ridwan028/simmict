@php
    $layouts = auth()->user()->role === 'admin' ? 'admin-layout' : 'user-layout';
@endphp

<x-dynamic-component :component="$layouts">
    <header class="h-16 bg-white border-b flex items-center px-6 shadow-sm">
        <h1 class="text-xl font-semibold">Profil</h1>
    </header>

    <div class="p-6 space-y-8">
        <!-- Update Profile Information -->
        <div class="bg-white shadow rounded-2xl p-6">
            <h3 class="text-lg font-semibold mb-4">Profile Information</h3>
            <p class="text-sm text-gray-600 mb-6">
                Update your account's profile information and email address.
            </p>
            <div class="max-w-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Update Password -->
        <div class="bg-white shadow rounded-2xl p-6">
            <h3 class="text-lg font-semibold mb-4">Update Password</h3>
            <p class="text-sm text-gray-600 mb-6">
                Ensure your account is using a long, random password to stay secure.
            </p>
            <div class="max-w-2xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="bg-white shadow rounded-2xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-red-600">Delete Account</h3>
            <p class="text-sm text-gray-600 mb-6">
                Permanently delete your account. This action cannot be undone.
            </p>
            <div class="max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-dynamic-component>
