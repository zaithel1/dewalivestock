@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-3 sm:mb-0">Add New Category</h3>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center px-4 py-2 bg-airbnb-pink text-white text-sm font-medium rounded-lg shadow hover:bg-pink-600 transition">
           <i class="fas fa-arrow-left mr-2"></i> Back to Categories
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

    <div class="bg-white shadow-lg rounded-xl p-6">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Category Name -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                    placeholder="Enter category name">
            </div>

            <!-- Icon -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Icon (Font Awesome class)</label>
                <input type="text" name="icon" value="{{ old('icon') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                    placeholder="e.g., fa-solid fa-cow">
                <p class="text-sm text-gray-500 mt-1">
                    Example: <code>fa-solid fa-cow</code>
                </p>
            </div>

            <!-- Color -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Color</label>
                <input type="color" name="color" value="{{ old('color', '#FF385C') }}"
                    class="w-16 h-10 border border-gray-300 rounded-lg cursor-pointer">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-airbnb-pink focus:outline-none"
                    placeholder="Describe this category...">{{ old('description') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-airbnb-pink hover:bg-pink-600 text-white font-medium px-6 py-2 rounded-lg shadow transition">
                    <i class="fas fa-save mr-2"></i> Save Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
