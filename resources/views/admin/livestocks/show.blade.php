@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10 bg-gradient-to-br from-gray-50 via-white to-gray-100 min-h-screen">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight flex items-center gap-2">
            🐄 Livestock Details
        </h1>
        <a href="{{ route('admin.livestocks.index') }}"
           class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 hover:shadow-md transition-all duration-200">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100 hover:shadow-2xl transition-all duration-300">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Basic Info -->
            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Title</h2>
                <p class="text-lg font-medium text-gray-800">{{ $livestock->name ?? 'N/A' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Slug</h2>
                <p class="text-lg text-gray-800">{{ $livestock->slug ?? 'N/A' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Category</h2>
                <p class="text-lg font-medium text-gray-800">{{ $livestock->category->name ?? 'N/A' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Breed</h2>
                <p class="text-lg font-medium text-gray-800">{{ $livestock->breed->name ?? 'N/A' }}</p>
            </div>

            <!-- Livestock Info -->
            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Age</h2>
                <p class="text-gray-800">{{ $livestock->age ? $livestock->age . ' years' : 'Not specified' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Gender</h2>
                <p class="text-gray-800 capitalize">{{ $livestock->gender ?? 'Not specified' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Weight</h2>
                <p class="text-gray-800">{{ $livestock->weight ? $livestock->weight . ' kg' : 'Not specified' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Color</h2>
                <p class="text-gray-800">{{ $livestock->color ?? 'Not specified' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Health Status</h2>
                <p class="text-gray-800">{{ $livestock->health_status ?? 'Not specified' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Main Vaccines</h2>
                <p class="text-gray-800">{{ $livestock->main_vaccines ?? 'Not specified' }}</p>
            </div>

            <!-- Price Info -->
            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Price</h2>
                <p class="text-lg font-semibold text-green-700">KES {{ number_format($livestock->price, 2) }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Discount Price</h2>
                <p class="text-lg text-yellow-600">
                    {{ $livestock->discount_price ? 'KES ' . number_format($livestock->discount_price, 2) : 'N/A' }}
                </p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Negotiable</h2>
                <p class="text-gray-800">{{ $livestock->negotiable ? 'Yes' : 'No' }}</p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Availability</h2>
                <p class="text-gray-800 capitalize">{{ $livestock->availability_status }}</p>
            </div>

            <!-- Location Info -->
            <div class="md:col-span-2 grid md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">County</h2>
                    <p class="text-gray-800">{{ $livestock->county ?? 'N/A' }}</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Sub-county</h2>
                    <p class="text-gray-800">{{ $livestock->sub_county ?? 'N/A' }}</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Location</h2>
                    <p class="text-gray-800">{{ $livestock->location ?? 'N/A' }}</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Address</h2>
                    <p class="text-gray-800">{{ $livestock->address ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Description</h2>
                <p class="text-gray-700 leading-relaxed">
                    {{ $livestock->description ?? 'No description provided.' }}
                </p>
            </div>

            <!-- Cover Image -->
            @if($livestock->cover_image)
            <div class="md:col-span-2">
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Cover Image</h2>
                <div class="relative w-full max-w-sm group">
                    <img src="{{ asset('storage/' . $livestock->cover_image) }}" 
                         alt="Cover Image"
                         class="w-full rounded-2xl shadow-md object-cover transform group-hover:scale-[1.02] transition duration-300">
                </div>
            </div>
            @endif

            <!-- Gallery Images -->
            @if($livestock->gallery_images)
            <div class="md:col-span-2">
                <h2 class="text-sm font-semibold text-gray-500 uppercase mb-3">Gallery</h2>
                <div class="flex flex-wrap gap-4">
                    @foreach(json_decode($livestock->gallery_images) as $image)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $image) }}" 
                                 alt="Gallery Image"
                                 class="w-32 h-32 object-cover rounded-xl shadow-sm transform group-hover:scale-105 transition duration-200">
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 mt-6">
            <a href="{{ route('admin.livestocks.edit', $livestock->id) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-xl shadow-sm transition-all duration-200">
                <i class="fas fa-edit"></i> Edit
            </a>

            <form action="{{ route('admin.livestocks.destroy', $livestock->id) }}" 
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this livestock?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-xl shadow-sm transition-all duration-200">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
