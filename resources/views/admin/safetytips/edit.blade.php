@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Safety Tip</h1>
        <a href="{{ route('admin.safetytips.index') }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition">
           <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.safetytips.update', $safetyTip->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-2">Tip</label>
                <textarea name="tip" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none"
                          placeholder="Enter safety tip">{{ old('tip', $safetyTip->tip) }}</textarea>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.safetytips.index') }}"
                   class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition">
                   Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow transition">
                    <i class="fas fa-edit mr-1"></i> Update Tip
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
