@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-3 sm:mb-0">
            <i class="{{ $category->icon }} text-airbnb-pink mr-2"></i>
            Category Details
        </h3>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center px-4 py-2 bg-airbnb-pink text-white text-sm font-medium rounded-lg shadow hover:bg-pink-600 transition">
           <i class="fas fa-arrow-left mr-2"></i> Back to Categories
        </a>
    </div>

    <!-- Category Card -->
    <div class="bg-white shadow-xl rounded-xl p-6 md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Category Info -->
            <div>
                <h4 class="text-lg font-semibold text-gray-700 mb-2">Name</h4>
                <p class="text-gray-800 text-base capitalize">{{ $category->name }}</p>
            </div>

            <div>
                <h4 class="text-lg font-semibold text-gray-700 mb-2">Icon</h4>
                <p class="text-gray-800 flex items-center gap-2 text-base">
                    <i class="{{ $category->icon }} text-airbnb-pink text-xl"></i>
                    <span>{{ $category->icon }}</span>
                </p>
            </div>

            <div>
                <h4 class="text-lg font-semibold text-gray-700 mb-2">Color</h4>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full border border-gray-300"
                         style="background-color: {{ $category->color }}"></div>
                    <span class="text-gray-800">{{ $category->color }}</span>
                </div>
            </div>

            <div>
                <h4 class="text-lg font-semibold text-gray-700 mb-2">Created At</h4>
                <p class="text-gray-800 text-base">{{ $category->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>

        <div class="mt-8">
            <h4 class="text-lg font-semibold text-gray-700 mb-2">Description</h4>
            <p class="text-gray-800 leading-relaxed bg-gray-50 rounded-lg p-4 border border-gray-100">
                {{ $category->description ?? 'No description provided.' }}
            </p>
        </div>

        <!-- Actions -->
        <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-end">
            <a href="{{ route('admin.categories.edit', $category->id) }}"
               class="inline-flex items-center justify-center px-5 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
               <i class="fas fa-edit mr-2"></i> Edit
            </a>

            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this category?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
