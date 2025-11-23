@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 max-w-lg mx-auto bg-white shadow-md rounded-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Breed</h1>

    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.breeds.update', $breed->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-medium mb-2 text-base">Name</label>
            <input type="text" name="name" value="{{ old('name', $breed->name) }}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-base"
                placeholder="Enter breed name">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2 text-base">Livestock</label>
            <select name="livestock_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-base">
                <option value="">Select Livestock</option>
                @foreach($livestock as $item)
                    <option value="{{ $item->id }}" {{ old('livestock_id', $breed->livestock_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2 text-base">Description</label>
            <textarea name="description" rows="4"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-base"
                placeholder="Enter breed description">{{ old('description', $breed->description) }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-end pt-4">
            <a href="{{ route('admin.breeds.index') }}" 
               class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg text-center font-medium transition-colors">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                Update Breed
            </button>
        </div>
    </form>
</div>
@endsection