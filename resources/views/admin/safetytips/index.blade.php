@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Safety Tips</h1>
        <a href="{{ route('admin.safetytips.create') }}"
           class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow transition">
           <i class="fas fa-plus mr-1"></i> Add Tip
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <ul class="divide-y divide-gray-200">
            @forelse($safetyTips as $tip)
                <li class="flex justify-between items-center px-6 py-4 hover:bg-gray-50 transition">
                    <span>{{ $tip->tip }}</span>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.safetytips.edit', $tip->id) }}"
                           class="text-yellow-500 hover:text-yellow-600"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.safetytips.destroy', $tip->id) }}" method="POST"
                              onsubmit="return confirm('Delete this tip?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="px-6 py-4 text-gray-500 text-center">No safety tips found.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $safetyTips->links() }}
    </div>
</div>
@endsection
