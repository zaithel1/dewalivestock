@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">User Details</h1>
        <a href="{{ route('admin.users.index') }}"
            class="mt-3 sm:mt-0 inline-flex items-center justify-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-lg shadow transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to List
        </a>
    </div>

    <!-- User Details -->
    <div class="bg-white shadow-md rounded-lg p-6 space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Name</h2>
                <p class="text-gray-800">{{ $user->name }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Email</h2>
                <p class="text-gray-800">{{ $user->email }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Phone</h2>
                <p class="text-gray-800">{{ $user->phone ?? '—' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">WhatsApp</h2>
                <p class="text-gray-800">{{ $user->whatsapp ?? '—' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Location</h2>
                <p class="text-gray-800">{{ $user->location ?? '—' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Vehicle Type</h2>
                <p class="text-gray-800">{{ $user->vehicle_type ?? '—' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Experience</h2>
                <p class="text-gray-800">{{ $user->experience ?? '—' }} {{ $user->experience ? 'years' : '' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Role</h2>
                <p class="text-gray-800">{{ $user->role->name ?? '—' }}</p>
            </div>

            <div class="md:col-span-2">
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Notes</h2>
                <p class="text-gray-800 whitespace-pre-line">{{ $user->notes ?? '—' }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end gap-3 mt-4">
            <a href="{{ route('admin.users.edit', $user->id) }}"
                class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
