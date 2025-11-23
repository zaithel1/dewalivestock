@extends('layouts.app')

@section('content')
<main class="flex-1 overflow-y-auto pt-16 md:pt-0 transition-all duration-300 bg-gradient-to-br from-gray-50 via-white to-pink-50">
    <div class="py-8 md:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Single Unified Card -->
            <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">

                <!-- Header with Profile -->
                <div class="bg-gradient-to-r from-pink-500 via-rose-500 to-red-500 px-6 md:px-8 py-8 md:py-12">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                        <div class="relative flex-shrink-0">
                            <img
                                id="profilePhotoPreview"
                                class="h-32 w-32 md:h-40 md:w-40 rounded-full object-cover border-4 border-white shadow-xl"
                                src="{{ $user->profile_photo_url ?? asset('default-avatar.png') }}"
                                alt="{{ $user->name }}" />
                            <div class="absolute bottom-1 right-1 h-12 w-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                                <svg class="h-6 w-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <h1 class="text-3xl md:text-4xl font-bold text-white">{{ $user->name }}</h1>
                            <p class="text-white/90 mt-2 text-lg">{{ $user->email }}</p>
                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && $user->hasVerifiedEmail())
                            <span class="inline-flex items-center mt-3 px-4 py-1.5 rounded-full text-sm font-medium bg-white/20 text-white backdrop-blur-sm">
                                <svg class="h-4 w-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                Verified Account
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Content Sections -->
                <div class="divide-y divide-gray-200">

                    <!-- Profile Information Section -->
                    <div class="px-6 md:px-8 py-8">
                        <div class="flex items-center mb-6">
                            <div class="h-10 w-10 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Profile Information</h2>
                                <p class="text-sm text-gray-500">Update your profile details and photo</p>
                            </div>
                        </div>

                        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                            @csrf
                        </form>

                        <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
                            @csrf
                            @method('patch')

                            <!-- Profile Photo Upload -->
                            <div>
                                <x-input-label for="profile_photo" :value="__('Profile Photo')" class="text-sm font-medium text-gray-700 mb-3" />
                                <div class="flex items-center space-x-4">
                                    <label for="profile_photo" class="cursor-pointer">
                                        <div class="px-6 py-3 bg-gradient-to-r from-pink-500 to-rose-500 text-white rounded-xl font-medium text-sm hover:from-pink-600 hover:to-rose-600 transition-all duration-200 shadow-md hover:shadow-lg flex items-center">
                                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            Choose Photo
                                        </div>
                                    </label>
                                    <input
                                        type="file"
                                        name="profile_photo"
                                        id="profile_photo"
                                        class="hidden"
                                        accept="image/*"
                                        onchange="previewProfilePhoto(event)" />
                                    <span class="text-xs text-gray-500">JPG, PNG or GIF (max 2MB)</span>
                                </div>
                                <x-input-error class="mt-2 text-sm" :messages="$errors->get('profile_photo')" />
                            </div>

                            <!-- Name -->
                            <div>
                                <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700 mb-2" />
                                <x-text-input
                                    id="name"
                                    name="name"
                                    type="text"
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 shadow-sm focus:border-pink-500 focus:ring-0 transition-all px-4 py-3"
                                    :value="old('name', $user->name)"
                                    required autofocus autocomplete="name" />
                                <x-input-error class="mt-2 text-sm" :messages="$errors->get('name')" />
                            </div>

                            <!-- Email -->
                            <div>
                                <x-input-label for="email" :value="__('Email Address')" class="text-sm font-medium text-gray-700 mb-2" />
                                <x-text-input
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 shadow-sm focus:border-pink-500 focus:ring-0 transition-all px-4 py-3"
                                    :value="old('email', $user->email)"
                                    required autocomplete="username" />
                                <x-input-error class="mt-2 text-sm" :messages="$errors->get('email')" />

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <p class="text-sm text-yellow-800 flex items-start">
                                        <svg class="h-5 w-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                        <span>
                                            {{ __('Your email address is unverified.') }}
                                            <button form="send-verification" class="font-medium text-yellow-900 underline hover:text-yellow-700">
                                                {{ __('Click here to re-send the verification email.') }}
                                            </button>
                                        </span>
                                    </p>
                                </div>

                                @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 text-sm text-green-600 flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </p>
                                @endif
                                @endif
                            </div>

                            <!-- Save Button -->
                            <div class="flex items-center gap-4 pt-2">
                                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-pink-500 to-rose-500 text-white rounded-xl font-medium hover:from-pink-600 hover:to-rose-600 transition-all duration-200 shadow-md hover:shadow-lg">
                                    {{ __('Save Changes') }}
                                </button>

                                @if (session('status') === 'profile-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm text-green-600 flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    {{ __('Saved successfully!') }}
                                </p>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Update Password Section -->
                    <div class="px-6 md:px-8 py-8 bg-gray-50/50">
                        <div class="flex items-center mb-6">
                            <div class="h-10 w-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Security</h2>
                                <p class="text-sm text-gray-500">Update your password to keep your account secure</p>
                            </div>
                        </div>

                        <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                            @csrf
                            @method('put')

                            <div>
                                <x-input-label for="current_password" :value="__('Current Password')" class="text-sm font-medium text-gray-700 mb-2" />
                                <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl border-2 border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-0 transition-all px-4 py-3" autocomplete="current-password" />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password" :value="__('New Password')" class="text-sm font-medium text-gray-700 mb-2" />
                                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full rounded-xl border-2 border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-0 transition-all px-4 py-3" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" :value="__('Confirm New Password')" class="text-sm font-medium text-gray-700 mb-2" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-2 border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-0 transition-all px-4 py-3" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="flex items-center gap-4 pt-2">
                                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-xl font-medium hover:from-indigo-600 hover:to-purple-600 transition-all duration-200 shadow-md hover:shadow-lg">
                                    {{ __('Update Password') }}
                                </button>

                                @if (session('status') === 'password-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm text-green-600 flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    {{ __('Password updated successfully!') }}
                                </p>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Delete Account Section -->
                    <!-- <div class="px-6 md:px-8 py-8">
                        <div class="flex items-center mb-6">
                            <div class="h-10 w-10 bg-gradient-to-br from-red-500 to-rose-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Danger Zone</h2>
                                <p class="text-sm text-gray-500">Permanently delete your account and all data</p>
                            </div>
                        </div>

                        <p class="text-sm text-gray-600 mb-6">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                        </p>

                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="px-6 py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            {{ __('Delete Account') }}
                        </button>

                        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                                @csrf
                                @method('delete')

                                <div class="flex items-center justify-center mb-4">
                                    <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center">
                                        <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                </div>

                                <h2 class="text-xl font-bold text-gray-900 text-center">{{ __('Are you sure you want to delete your account?') }}</h2>
                                <p class="mt-3 text-sm text-gray-600 text-center">{{ __('This action cannot be undone. Please enter your password to confirm.') }}</p>

                                <div class="mt-6">
                                    <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 focus:border-red-500 focus:ring-0 transition-all" placeholder="{{ __('Enter your password') }}" />
                                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                                </div>

                                <div class="mt-6 flex justify-end gap-3">
                                    <button type="button" x-on:click="$dispatch('close')" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                                        {{ __('Cancel') }}
                                    </button>
                                    <button type="submit" class="px-5 py-2.5 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors">
                                        {{ __('Delete Account') }}
                                    </button>
                                </div>
                            </form>
                        </x-modal>
                    </div> -->

                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function previewProfilePhoto(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('profilePhotoPreview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush