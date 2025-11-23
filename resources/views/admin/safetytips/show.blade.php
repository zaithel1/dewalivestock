@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Safety Tip Details</h1>
        <a href="{{ route('admin.safetytips.index') }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition">
           <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-3">Tip</h2>
        <p class="text-gray-800">{{ $safetyTip->tip }}</p>

        <div class="flex justify-end gap-2 mt-6">
            <a href="{{ route('admin.safetytips.edit', $safetyTip->id) }}"
               class="px-6 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow transition">
               <i class="fas fa-edit mr-1"></i> Edit
            </a>
            <form action="{{ route('admin.safetytips.destroy', $safetyTip->id) }}" method="POST"
                  onsubmit="return confirm('Delete this tip?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-6 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
