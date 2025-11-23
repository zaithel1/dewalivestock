@forelse($livestocks as $animal)
<div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
    <div class="relative h-52 bg-gray-100">
        @if($animal->cover_image)
            <img src="{{ asset('storage/' . $animal->cover_image) }}"
                 alt="{{ $animal->breed->name ?? 'Livestock' }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="flex items-center justify-center w-full h-full bg-gray-50">
                <i class="fas fa-cow text-gray-300 text-5xl"></i>
            </div>
        @endif

        <span class="absolute top-3 left-3 bg-green-600/90 text-white text-xs font-semibold px-3 py-1.5 rounded-full backdrop-blur-sm shadow-sm">
            {{ $animal->category->name ?? 'Animal' }}
        </span>

        @if($animal->featured)
            <span class="absolute top-3 right-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1">
                <i class="fas fa-star"></i> Featured
            </span>
        @endif
    </div>

    <div class="p-5">
        <h3 class="text-lg font-semibold text-gray-800 truncate group-hover:text-green-600 transition-colors duration-200">
            {{ $animal->breed->name ?? 'Unknown Breed' }}
        </h3>

        <p class="text-gray-600 text-sm mt-1 flex items-center gap-1">
            <i class="fas fa-map-marker-alt text-gray-400"></i>
            {{ $animal->location ?? 'Location not specified' }}
        </p>

        <p class="text-gray-500 text-sm mt-2 line-clamp-2 leading-relaxed">
            {{ Str::limit($animal->description, 80, '...') }}
        </p>

        <div class="flex justify-between items-center mt-4">
            <span class="text-green-600 font-bold text-lg">
                KSh {{ number_format($animal->price) }}
            </span>
            <span class="text-gray-400 text-xs">
                {{ $animal->created_at->diffForHumans() }}
            </span>
        </div>

        <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-400">#{{ $animal->id }}</span>
            <a href="{{ route('livestock.show', $animal->id) }}"
               class="text-green-600 hover:text-green-700 text-sm font-medium flex items-center gap-1 transition">
                View Details <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</div>
@empty
<div class="col-span-full text-center py-16">
    <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center shadow-inner">
        <i class="fas fa-search text-gray-400 text-3xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">No animals found</h3>
    <p class="text-gray-500 mb-5">Be the first to list your livestock today!</p>
    <a href="{{ route('admin.livestocks.create') }}"
       class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-xl font-semibold shadow-md transition-all duration-200">
        <i class="fas fa-plus mr-1"></i> List Your Animal
    </a>
</div>
@endforelse
