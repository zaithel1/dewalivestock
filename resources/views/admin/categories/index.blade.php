@extends('layouts.app')

@section('content')
<div class="p-4 md:p-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Categories</h1>
        <a href="{{ route('admin.categories.create') }}"
            class="mt-3 sm:mt-0 inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow transition">
            <i class="fas fa-plus mr-2"></i> Add Category
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Cards for Mobile, Table for Desktop -->
    <div class="block md:hidden">
        <!-- Mobile Card View -->
        <div class="space-y-4">
            @forelse ($categories as $category)
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3" 
                                     style="background-color: {{ $category->color }}20">
                                    <i class="{{ $category->icon }} text-lg" style="color: {{ $category->color }}"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800">{{ $category->name }}</h3>
                                    <span class="text-xs text-gray-500">#{{ $loop->iteration }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.categories.show', $category->id) }}"
                                   class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition">
                                   <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="p-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md transition">
                                   <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this category?')"
                                        class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-md transition">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-white rounded-md"
                                style="background-color: {{ $category->color }}">
                                {{ $category->color }}
                            </span>
                        </div>
                        
                        @if($category->description)
                        <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                            {{ $category->description }}
                        </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm p-6 text-center text-gray-500">
                    No categories found.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Table for Desktop -->
    <div class="hidden md:block overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Icon</th>
                    <th class="px-4 py-3 text-left">Color</th>
                    <th class="px-4 py-3 text-left">Description</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $category->name }}</td>
                        <td class="px-4 py-3"><i class="{{ $category->icon }} text-lg"></i></td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-white rounded-md"
                                style="background-color: {{ $category->color }}">
                                {{ $category->color }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $category->description }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.categories.show', $category->id) }}"
                                   class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs font-medium transition">
                                   <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-xs font-medium transition">
                                   <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this category?')"
                                        class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-md text-xs font-medium transition">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection