@extends('layouts.app')

@section('content')
<div class="p-4 md:p-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Breeds</h1>
        <a href="{{ route('admin.breeds.create') }}"
            class="mt-3 sm:mt-0 inline-flex items-center justify-center px-4 py-3 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow transition w-full sm:w-auto">
            <i class="fas fa-plus mr-2"></i> Add Breed
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Cards for Mobile, Table for Desktop -->
    <div class="block md:hidden">
        <!-- Mobile Card View -->
        <div class="space-y-4">
            @forelse ($breeds as $breed)
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg">{{ $breed->name }}</h3>
                                <span class="text-sm text-gray-500">#{{ $loop->iteration }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.breeds.show', $breed->id) }}"
                                   class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition">
                                   <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.breeds.edit', $breed->id) }}"
                                   class="p-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md transition">
                                   <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.breeds.destroy', $breed->id) }}"
                                      method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this breed?')"
                                        class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-md transition">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-700 w-20">Livestock:</span>
                                <span class="text-sm text-gray-600">{{ $breed->livestock->name ?? 'N/A' }}</span>
                            </div>
                            
                            @if($breed->description)
                            <div>
                                <span class="text-sm font-medium text-gray-700 block mb-1">Description:</span>
                                <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                                    {{ $breed->description }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm p-6 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                    <p>No breeds found.</p>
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
                    <th class="px-4 py-3 text-left">Livestock</th>
                    <th class="px-4 py-3 text-left">Description</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($breeds as $breed)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $breed->name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $breed->livestock->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $breed->description }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.breeds.show', $breed->id) }}"
                                   class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs font-medium transition">
                                   <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.breeds.edit', $breed->id) }}"
                                   class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-xs font-medium transition">
                                   <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.breeds.destroy', $breed->id) }}"
                                      method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this breed?')"
                                        class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-md text-xs font-medium transition">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No breeds found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $breeds->links() }}
    </div>
</div>
@endsection