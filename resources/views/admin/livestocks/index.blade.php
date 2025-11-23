@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 bg-gradient-to-br from-gray-50 via-white to-gray-100 min-h-screen">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2 mb-4 sm:mb-0">
            🐄 Livestock Management
        </h1>
        <a href="{{ route('admin.livestocks.create') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl shadow-md transition-all duration-200 hover:shadow-lg w-full sm:w-auto">
            <i class="fas fa-plus"></i> Add Livestock
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl shadow-sm animate-fade-in">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Cards for Mobile, Table for Desktop -->
    <div class="block md:hidden">
        <!-- Mobile Card View - 2 columns -->
        <div class="grid grid-cols-2 gap-3">
            @forelse ($livestocks as $livestock)
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col">
                    <!-- Cover Image -->
                    <div class="relative">
                        @if($livestock->cover_image)
                            <img src="{{ asset('storage/' . $livestock->cover_image) }}"
                                 alt="Cover"
                                 class="w-full h-32 object-cover">
                        @else
                            <div class="w-full h-32 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400 italic text-xs">No Image</span>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2 bg-black bg-opacity-50 text-white px-1.5 py-0.5 rounded text-xs font-semibold">
                            #{{ $loop->iteration }}
                        </div>
                    </div>

                    <div class="p-3 flex-1 flex flex-col">
                        <!-- Title -->
                        <h3 class="font-bold text-gray-800 text-sm mb-2 line-clamp-2 leading-tight">
                            {{ $livestock->name ?? '—' }}
                        </h3>

                        <!-- Basic Info -->
                        <div class="space-y-1.5 mb-3 flex-1">
                            <div class="flex items-start gap-1">
                                <span class="text-gray-500 text-xs">🐄</span>
                                <span class="text-gray-700 text-xs leading-tight">{{ $livestock->category->name ?? '—' }}</span>
                            </div>
                            <div class="flex items-start gap-1">
                                <span class="text-gray-500 text-xs">🏷️</span>
                                <span class="text-gray-700 text-xs leading-tight">{{ $livestock->breed->name ?? '—' }}</span>
                            </div>
                            <div class="flex items-start gap-1">
                                <span class="text-gray-500 text-xs">📍</span>
                                <span class="text-gray-700 text-xs leading-tight line-clamp-1">{{ $livestock->location ?? '—' }}</span>
                            </div>
                            @if($livestock->age)
                            <div class="flex items-start gap-1">
                                <span class="text-gray-500 text-xs">📅</span>
                                <span class="text-gray-700 text-xs leading-tight">{{ $livestock->age }} years</span>
                            </div>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="mb-3 p-2 bg-green-50 rounded-lg">
                            <span class="font-semibold text-green-700 text-xs">KES</span>
                            <span class="text-green-800 font-bold text-sm block">{{ number_format($livestock->price ?? 0) }}</span>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                            <div class="flex gap-1">
                                <a href="{{ route('admin.livestocks.show', $livestock->id) }}"
                                   class="p-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs transition-all duration-200">
                                   <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.livestocks.edit', $livestock->id) }}"
                                   class="p-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-xs transition-all duration-200">
                                   <i class="fas fa-edit"></i>
                                </a>
                            </div>
                            <form action="{{ route('admin.livestocks.destroy', $livestock->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this livestock?')"
                                    class="p-1.5 bg-red-500 hover:bg-red-600 text-white rounded text-xs transition-all duration-200">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-xl shadow-sm p-6 text-center text-gray-500">
                    <i class="fas fa-box-open text-3xl mb-3 text-gray-400"></i>
                    <p class="font-medium text-sm mb-3">No livestock found.</p>
                    <a href="{{ route('admin.livestocks.create') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg shadow-sm transition w-full">
                       <i class="fas fa-plus"></i> Add New Livestock
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Table for Desktop -->
    <div class="hidden md:block overflow-x-auto bg-white shadow-xl rounded-2xl border border-gray-100 hover:shadow-2xl transition-all duration-300">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-100 border-b border-gray-200 text-gray-600 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-5 py-3 text-left">#</th>
                    <th class="px-5 py-3 text-left">Cover</th>
                    <th class="px-5 py-3 text-left">Title</th>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-left">Breed</th>
                    <th class="px-5 py-3 text-left">Location</th>
                    <th class="px-5 py-3 text-left">Price (KES)</th>
                    <th class="px-5 py-3 text-left">Age</th>
                    <th class="px-5py-3 text-left">Main Vaccines</th>
                    <th class="px-5 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($livestocks as $livestock)
                    <tr class="border-b hover:bg-gray-50 transition-all duration-200">
                        <td class="px-5 py-4">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4">
                            @if($livestock->cover_image)
                                <img src="{{ asset('storage/' . $livestock->cover_image) }}"
                                     alt="Cover"
                                     class="w-16 h-16 object-cover rounded-lg border shadow-sm">
                            @else
                                <span class="text-gray-400 italic">No Image</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ $livestock->name ?? '—' }}
                        </td>
                        <td class="px-5 py-4">
                            {{ $livestock->category->name ?? '—' }}
                        </td>
                        <td class="px-5 py-4">
                            {{ $livestock->breed->name ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-gray-600">
                            {{ $livestock->location ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-gray-800 font-medium">
                            {{ number_format($livestock->price ?? 0) }}
                        </td>
                        <td class="px-5 py-4 text-gray-600">
                            {{ $livestock->age ? $livestock->age . ' years' : '—' }}
                        </td>
                        <td class="px-5 py-4 text-gray-600">
                            {{ Str::limit($livestock->main_vaccines, 40) ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.livestocks.show', $livestock->id) }}"
                                   class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs font-semibold transition-all duration-200">
                                   <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.livestocks.edit', $livestock->id) }}"
                                   class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-xs font-semibold transition-all duration-200">
                                   <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.livestocks.destroy', $livestock->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this livestock?')"
                                        class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-md text-xs font-semibold transition-all duration-200">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-box-open text-3xl mb-2 text-gray-400"></i>
                                <p class="font-medium">No livestock found.</p>
                                <a href="{{ route('admin.livestocks.create') }}"
                                   class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                                   <i class="fas fa-plus"></i> Add New Livestock
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-end">
        {{ $livestocks->links('pagination::tailwind') }}
    </div>
</div>

<!-- Optional Animation and Styles -->
<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.35s ease-in-out;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection