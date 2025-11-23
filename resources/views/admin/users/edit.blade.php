@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-3 sm:mb-0">Edit User</h3>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-airbnb-pink text-white text-sm font-medium rounded-lg shadow hover:bg-pink-600 transition">
           <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-400 rounded-lg p-4 mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Name -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Enter user name">
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Enter phone number">
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">WhatsApp</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Enter WhatsApp number (optional)">
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location', $user->location) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Enter location (optional)">
                </div>

                <!-- Vehicle Type -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Vehicle Type</label>
                    <input type="text" name="vehicle_type" value="{{ old('vehicle_type', $user->vehicle_type) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="e.g., Truck, Van (for transporters)">
                </div>

                <!-- Experience -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Experience</label>
                    <input type="text" name="experience" value="{{ old('experience', $user->experience) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Years of experience (optional)">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Enter user email">
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Role</label>
                    <select name="role_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }} - {{ $role->description }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Enter new password (leave blank to keep current)">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Confirm new password">
                </div>

                <!-- Notes (full width) -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">Notes</label>
                    <textarea name="notes" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                        placeholder="Additional notes about the user (optional)">{{ old('notes', $user->notes) }}</textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end mt-4">
                <button type="submit"
                    class="bg-airbnb-pink hover:bg-pink-600 text-white font-medium px-6 py-2 rounded-lg shadow transition">
                    <i class="fas fa-save mr-2"></i> Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
