@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Orders (Want To Visit)</h1>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    {{-- Table for desktop --}}
    <div class="hidden md:block overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Animal</th>
                    <th class="px-4 py-3 text-left">Seller</th>
                    <th class="px-4 py-3 text-left">Checked By</th>
                    <th class="px-4 py-3 text-left">Interest Type</th>
                    <th class="px-4 py-3 text-left">Notes</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($interests as $interest)
                <tr x-data="{ open: false }" class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $interest->animal->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $interest->seller->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $interest->user->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-gray-700 capitalize">{{ $interest->interest_type }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $interest->notes ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <button @click="open = true"
                            class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs font-medium transition">
                            View Details
                        </button>

                        {{-- Modal --}}
                        <div
                            x-show="open"
                            x-transition
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                            style="display: none;">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-2/3 p-6 relative">
                                <h2 class="text-xl font-bold mb-4">Order Details</h2>
                                <button @click="open = false"
                                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    {{-- Animal Details --}}
                                    <div>
                                        <h3 class="font-semibold mb-2">Animal Details</h3>
                                        <p><strong>Name:</strong> {{ $interest->animal->name ?? '-' }}</p>
                                        <p><strong>Category:</strong> {{ $interest->animal->category->name ?? '-' }}</p>
                                        <p><strong>Breed:</strong> {{ $interest->animal->breed->name ?? '-' }}</p>
                                        <p><strong>Age:</strong> {{ $interest->animal->age ?? '-' }} years</p>
                                        <p><strong>Gender:</strong> {{ $interest->animal->gender ?? '-' }}</p>
                                        <p><strong>Weight:</strong> {{ $interest->animal->weight ?? '-' }} kg</p>
                                        <p><strong>Price:</strong> KES {{ $interest->animal->price ?? '-' }}</p>
                                    </div>

                                    {{-- Seller Details --}}
                                    <div>
                                        <h3 class="font-semibold mb-2">Seller Details</h3>
                                        <p><strong>Name:</strong> {{ $interest->seller->name ?? '-' }}</p>
                                        <p><strong>Email:</strong> {{ $interest->seller->email ?? '-' }}</p>
                                        <p><strong>Phone:</strong> {{ $interest->seller->phone ?? '-' }}</p>
                                        <p><strong>County:</strong> {{ $interest->seller->county ?? '-' }}</p>
                                    </div>

                                    {{-- Checked By / Notes --}}
                                    <div class="md:col-span-2">
                                        <h3 class="font-semibold mb-2">Checked By & Notes</h3>
                                        <p><strong>User:</strong> {{ $interest->user->name ?? '-' }}</p>
                                        <p><strong>Email:</strong> {{ $interest->user->email ?? '-' }}</p>
                                        <p><strong>Notes:</strong> {{ $interest->notes ?? '-' }}</p>
                                        <p><strong>Date:</strong> {{ $interest->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Modal --}}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Cards for mobile --}}
    <div class="md:hidden space-y-4">
        @forelse ($interests as $interest)
        <div x-data="{ open: false }" class="bg-white shadow rounded-lg overflow-hidden">
            {{-- Card Header --}}
            <div class="flex justify-between items-center p-4 bg-gray-50 border-b">
                <div>
                    <h3 class="font-semibold text-gray-800">{{ $interest->animal->name ?? 'N/A' }}</h3>
                    <p class="text-gray-600 text-sm capitalize">{{ $interest->interest_type }} by {{ $interest->user->name ?? 'N/A' }}</p>
                </div>
                <button @click="open = true"
                    class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs font-medium transition">
                    View
                </button>
            </div>

            {{-- Mobile Modal --}}
            <div
                x-show="open"
                x-transition
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                style="display: none;">
                <div class="bg-white rounded-lg shadow-lg w-11/12 p-4 relative max-h-[90vh] overflow-y-auto">
                    <h2 class="text-xl font-bold mb-4">Order Details</h2>
                    <button @click="open = false"
                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>

                    {{-- Animal Details --}}
                    <div class="border-b pb-3 mb-3">
                        <h3 class="font-semibold mb-2 text-gray-700">Animal Details</h3>
                        <p><strong>Name:</strong> {{ $interest->animal->name ?? '-' }}</p>
                        <p><strong>Category:</strong> {{ $interest->animal->category->name ?? '-' }}</p>
                        <p><strong>Breed:</strong> {{ $interest->animal->breed->name ?? '-' }}</p>
                        <p><strong>Age:</strong> {{ $interest->animal->age ?? '-' }} years</p>
                        <p><strong>Gender:</strong> {{ $interest->animal->gender ?? '-' }}</p>
                        <p><strong>Weight:</strong> {{ $interest->animal->weight ?? '-' }} kg</p>
                        <p><strong>Price:</strong> KES {{ $interest->animal->price ?? '-' }}</p>
                    </div>

                    {{-- Seller Details --}}
                    <div class="border-b pb-3 mb-3">
                        <h3 class="font-semibold mb-2 text-gray-700">Seller Details</h3>
                        <p><strong>Name:</strong> {{ $interest->seller->name ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $interest->seller->email ?? '-' }}</p>
                        <p><strong>Phone:</strong> {{ $interest->seller->phone ?? '-' }}</p>
                        <p><strong>County:</strong> {{ $interest->seller->county ?? '-' }}</p>
                    </div>

                    {{-- Checked By & Notes --}}
                    <div>
                        <h3 class="font-semibold mb-2 text-gray-700">Checked By & Notes</h3>
                        <p><strong>User:</strong> {{ $interest->user->name ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $interest->user->email ?? '-' }}</p>
                        <p><strong>Notes:</strong> {{ $interest->notes ?? '-' }}</p>
                        <p><strong>Date:</strong> {{ $interest->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center">No orders found.</p>
        @endforelse
    </div>

</div>
@endsection