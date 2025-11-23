@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h3 class="text-2xl font-semibold text-gray-800">Edit Category</h3>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center justify-center px-4 py-3 bg-airbnb-pink text-white text-sm font-medium rounded-lg shadow hover:bg-pink-600 transition w-full sm:w-auto">
           <i class="fas fa-arrow-left mr-2"></i> Back to Categories
        </a>
    </div>

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-400 rounded-lg p-4 mb-6">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-xl p-4 md:p-6">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-base">Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base focus:ring-2 focus:ring-airbnb-pink focus:outline-none focus:border-transparent"
                    placeholder="Enter category name">
            </div>

            <!-- Icon -->
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-base">Icon (Font Awesome class)</label>
                <input type="text" name="icon" value="{{ old('icon', $category->icon) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base focus:ring-2 focus:ring-airbnb-pink focus:outline-none focus:border-transparent"
                    placeholder="fa-solid fa-icon">
                <p class="text-sm text-gray-500 mt-2">
                    Example: <code class="bg-gray-100 px-2 py-1 rounded">fa-solid fa-cow</code>
                </p>
            </div>

            <!-- Color -->
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-base">Color</label>
                <div class="flex items-center gap-4">
                    <input type="color" name="color" value="{{ old('color', $category->color) }}"
                        class="w-16 h-12 border border-gray-300 rounded-lg cursor-pointer">
                    <span class="text-sm text-gray-600">Click to choose a color</span>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-base">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base focus:ring-2 focus:ring-airbnb-pink focus:outline-none focus:border-transparent"
                    placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4">
                <button type="submit"
                    class="bg-airbnb-pink hover:bg-pink-600 text-white font-medium px-6 py-3 rounded-lg shadow transition w-full sm:w-auto text-center">
                    <i class="fas fa-save mr-2"></i> Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection