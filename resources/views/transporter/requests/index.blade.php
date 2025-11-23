@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 lg:p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Transport Requests</h1>

    @if($requests->isNotEmpty())
    {{-- Filters --}}
    <form method="GET" class="mb-6 bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4 items-end">
            <div class="flex flex-col">
                <label class="text-gray-700 text-sm mb-1 font-medium">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" 
                       class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
            </div>

            <div class="flex flex-col">
                <label class="text-gray-700 text-sm mb-1 font-medium">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" 
                       class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
            </div>

            <div class="flex flex-col">
                <label class="text-gray-700 text-sm mb-1 font-medium">Interest Type</label>
                <select name="interest_type" 
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                    <option value="">All Types</option>
                    <option value="visit" {{ request('interest_type') == 'visit' ? 'selected' : '' }}>Visit</option>
                    <option value="buy" {{ request('interest_type') == 'buy' ? 'selected' : '' }}>Buy</option>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-gray-700 text-sm mb-1 font-medium">Sort By</label>
                <select name="sort_field" 
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                    <option value="created_at" {{ request('sort_field') == 'created_at' ? 'selected' : '' }}>Date</option>
                    <option value="interest_type" {{ request('sort_field') == 'interest_type' ? 'selected' : '' }}>Interest Type</option>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-gray-700 text-sm mb-1 font-medium">Order</label>
                <select name="sort_order" 
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                </select>
            </div>

            <div class="flex flex-col sm:flex-row gap-2 sm:col-span-2 lg:col-span-1">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition-colors flex-1">
                    Apply Filters
                </button>
                <a href="{{ route('transporter.requests') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition-colors flex-1 text-center">
                    Reset
                </a>
            </div>
        </div>
    </form>
    @endif

    @if($requests->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-truck text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Transport Requests</h3>
                <p class="text-gray-500 mb-4">There are no transport requests matching your criteria.</p>
            </div>
        </div>
    @else
        {{-- Tablet and Desktop Table --}}
        <div class="hidden md:block overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Animal</th>
                        <th class="px-4 py-3 text-left">Seller</th>
                        <th class="px-4 py-3 text-left">Requested By</th>
                        <th class="px-4 py-3 text-left">Notes</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($requests as $request)
                        <tr x-data="{ open: false }" class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-gray-800">{{ $request->animal->name ?? 'N/A' }}</span>
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                        {{ $request->animal->category->name ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $request->seller->name ?? 'N/A' }}</p>
                                    <p class="text-gray-500 text-xs">{{ $request->seller->county ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $request->user->name ?? 'N/A' }}</p>
                                    <p class="text-gray-500 text-xs">{{ $request->interest_type ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-gray-600 max-w-xs truncate">{{ $request->notes ?? 'No notes' }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-sm">
                                {{ $request->created_at->format('M j, Y') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button @click="open = true" 
                                        class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                                    View Details
                                </button>

                                {{-- Modal --}}
                                <div x-show="open" x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                     x-transition:leave="transition ease-in duration-200"
                                     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                     class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" 
                                     style="display: none;">
                                    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                                        <div class="p-6 border-b border-gray-200">
                                            <div class="flex items-center justify-between">
                                                <h2 class="text-xl font-bold text-gray-800">Transport Request Details</h2>
                                                <button @click="open = false" 
                                                        class="text-gray-400 hover:text-gray-600 transition-colors">
                                                    <i class="fas fa-times text-xl"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="p-6">
                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                                {{-- Animal Details --}}
                                                <div class="space-y-4">
                                                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Animal Information</h3>
                                                    <div class="grid grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Name</label>
                                                            <p class="text-gray-800">{{ $request->animal->name ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Category</label>
                                                            <p class="text-gray-800">{{ $request->animal->category->name ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Breed</label>
                                                            <p class="text-gray-800">{{ $request->animal->breed->name ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Age</label>
                                                            <p class="text-gray-800">{{ $request->animal->age ?? '-' }} years</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Gender</label>
                                                            <p class="text-gray-800">{{ $request->animal->gender ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Weight</label>
                                                            <p class="text-gray-800">{{ $request->animal->weight ?? '-' }} kg</p>
                                                        </div>
                                                        <div class="col-span-2">
                                                            <label class="text-sm font-medium text-gray-600">Price</label>
                                                            <p class="text-green-600 font-semibold">KES {{ number_format($request->animal->price ?? 0) }}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Seller Details --}}
                                                <div class="space-y-4">
                                                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Seller Information</h3>
                                                    <div class="space-y-3">
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Name</label>
                                                            <p class="text-gray-800">{{ $request->seller->name ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Email</label>
                                                            <p class="text-gray-800">{{ $request->seller->email ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Phone</label>
                                                            <p class="text-gray-800">{{ $request->seller->phone ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">County</label>
                                                            <p class="text-gray-800">{{ $request->seller->county ?? '-' }}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Request Details --}}
                                                <div class="lg:col-span-2 space-y-4">
                                                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Request Information</h3>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Requested By</label>
                                                            <p class="text-gray-800">{{ $request->user->name ?? '-' }}</p>
                                                            <p class="text-gray-600 text-sm">{{ $request->user->email ?? '-' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Interest Type</label>
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                                {{ $request->interest_type == 'buy' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                                                {{ $request->interest_type ?? '-' }}
                                                            </span>
                                                        </div>
                                                        <div class="md:col-span-2">
                                                            <label class="text-sm font-medium text-gray-600">Notes</label>
                                                            <p class="text-gray-800 bg-gray-50 p-3 rounded-lg mt-1">{{ $request->notes ?? 'No additional notes' }}</p>
                                                        </div>
                                                        <div>
                                                            <label class="text-sm font-medium text-gray-600">Request Date</label>
                                                            <p class="text-gray-800">{{ $request->created_at->format('F j, Y \\a\\t g:i A') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden space-y-4">
            @foreach($requests as $request)
                <div x-data="{ open: false }" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <h3 class="font-semibold text-gray-800 text-lg">{{ $request->animal->name ?? 'N/A' }}</h3>
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                    {{ $request->animal->category->name ?? '-' }}
                                </span>
                            </div>
                            <div class="space-y-1 text-sm text-gray-600">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user text-gray-400"></i>
                                    <span>Requested by {{ $request->user->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-store text-gray-400"></i>
                                    <span>Seller: {{ $request->seller->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-calendar text-gray-400"></i>
                                    <span>{{ $request->created_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <button @click="open = true" 
                                class="ml-3 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                            View
                        </button>
                    </div>

                    {{-- Notes Preview --}}
                    @if($request->notes)
                    <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $request->notes }}</p>
                    </div>
                    @endif

                    {{-- Mobile Modal --}}
                    <div x-show="open" x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" 
                         style="display: none;">
                        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm max-h-[85vh] overflow-y-auto">
                            <div class="p-4 border-b border-gray-200 sticky top-0 bg-white">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-lg font-bold text-gray-800">Request Details</h2>
                                    <button @click="open = false" 
                                            class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <i class="fas fa-times text-xl"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="p-4 space-y-4">
                                {{-- Animal Details --}}
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-2 text-sm uppercase tracking-wide">Animal Details</h3>
                                    <div class="grid grid-cols-2 gap-2 text-sm">
                                        <div><span class="text-gray-600">Name:</span> {{ $request->animal->name ?? '-' }}</div>
                                        <div><span class="text-gray-600">Category:</span> {{ $request->animal->category->name ?? '-' }}</div>
                                        <div><span class="text-gray-600">Breed:</span> {{ $request->animal->breed->name ?? '-' }}</div>
                                        <div><span class="text-gray-600">Age:</span> {{ $request->animal->age ?? '-' }}y</div>
                                        <div><span class="text-gray-600">Gender:</span> {{ $request->animal->gender ?? '-' }}</div>
                                        <div><span class="text-gray-600">Weight:</span> {{ $request->animal->weight ?? '-' }}kg</div>
                                        <div class="col-span-2"><span class="text-gray-600">Price:</span> KES {{ number_format($request->animal->price ?? 0) }}</div>
                                    </div>
                                </div>

                                {{-- Seller Details --}}
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-2 text-sm uppercase tracking-wide">Seller Details</h3>
                                    <div class="space-y-1 text-sm">
                                        <div><span class="text-gray-600">Name:</span> {{ $request->seller->name ?? '-' }}</div>
                                        <div><span class="text-gray-600">Email:</span> {{ $request->seller->email ?? '-' }}</div>
                                        <div><span class="text-gray-600">Phone:</span> {{ $request->seller->phone ?? '-' }}</div>
                                        <div><span class="text-gray-600">County:</span> {{ $request->seller->county ?? '-' }}</div>
                                    </div>
                                </div>

                                {{-- Request Details --}}
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-2 text-sm uppercase tracking-wide">Request Details</h3>
                                    <div class="space-y-1 text-sm">
                                        <div><span class="text-gray-600">User:</span> {{ $request->user->name ?? '-' }}</div>
                                        <div><span class="text-gray-600">Email:</span> {{ $request->user->email ?? '-' }}</div>
                                        <div><span class="text-gray-600">Type:</span> 
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                                {{ $request->interest_type == 'buy' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ $request->interest_type ?? '-' }}
                                            </span>
                                        </div>
                                        <div><span class="text-gray-600">Date:</span> {{ $request->created_at->format('M j, Y g:i A') }}</div>
                                        <div class="mt-2">
                                            <span class="text-gray-600 block mb-1">Notes:</span>
                                            <p class="text-gray-800 bg-gray-50 p-2 rounded">{{ $request->notes ?? 'No notes' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

       
    @endif
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection