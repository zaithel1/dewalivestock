@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-3 sm:mb-0">Add New User</h3>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-airbnb-pink text-white text-sm font-medium rounded-lg shadow hover:bg-pink-600 transition">
           <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-400 rounded-lg p-4 mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-xl p-6">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Grid layout: 1 column on mobile, 2 on medium screens -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Name -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Enter user name" required>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Enter phone number" required>
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">WhatsApp</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Enter WhatsApp number (optional)">
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Enter location (optional)">
                </div>

                <!-- Vehicle Type -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Vehicle Type</label>
                    <input type="text" name="vehicle_type" value="{{ old('vehicle_type') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="e.g., Truck, Van (for transporters)">
                </div>

                <!-- Experience -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Experience</label>
                    <input type="text" name="experience" value="{{ old('experience') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Years of experience (optional)">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Enter user email">
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Role</label>
                    <select name="role_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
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
                           placeholder="Enter password" required>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                           placeholder="Confirm password" required>
                </div>

                <!-- Notes (full width) -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">Notes</label>
                    <textarea name="notes" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                              placeholder="Additional notes about the user (optional)">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-3 mt-4">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-medium rounded-lg transition">
                   Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-airbnb-pink hover:bg-pink-600 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-save mr-2"></i> Save User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
