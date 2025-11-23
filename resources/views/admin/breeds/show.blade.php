@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10 max-w-md mx-auto bg-white shadow-md rounded-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Breed Details</h1>

    <div class="space-y-4">
        <div>
            <span class="font-semibold text-gray-700">Name:</span>
            <span class="text-gray-800">{{ $breed->name }}</span>
        </div>

        <div>
            <span class="font-semibold text-gray-700">Livestock:</span>
            <span class="text-gray-800">{{ $breed->livestock->name ?? 'N/A' }}</span>
        </div>

        <div>
            <span class="font-semibold text-gray-700">Description:</span>
            <span class="text-gray-800">{{ $breed->description }}</span>
        </div>
    </div>

    <div class="mt-6 flex justify-end gap-2">
        <a href="{{ route('admin.breeds.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md">Back</a>
        <a href="{{ route('admin.breeds.edit', $breed->id) }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md">Edit</a>
    </div>
</div>
@endsection
