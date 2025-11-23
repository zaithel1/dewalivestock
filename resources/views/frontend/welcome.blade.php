@extends('frontend.layout.app')

@section('content')

<!-- Hero Section with Rugged Bottom + Modern Search -->
<section class="hero-gradient text-white py-12 md:py-16 relative overflow-hidden">
    <div class="container mx-auto px-4">
        <!-- Title -->
        <div class="max-w-3xl mx-auto text-center mb-8 md:mb-10">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold mb-4 leading-tight">
                Find Quality Livestock
            </h1>
            <p class="text-base md:text-lg lg:text-xl text-green-100 opacity-90">
                Buy and sell animals from trusted farmers near you
            </p>
        </div>

        <!-- Modern Search Bar -->
        <div class="bg-white/95 backdrop-blur-md shadow-2xl rounded-xl md:rounded-2xl p-4 md:p-5 max-w-4xl mx-auto border border-green-100">
            <form action="{{ route('search') }}" method="GET"
                class="flex flex-col sm:flex-row items-stretch gap-3 md:gap-2">

                <!-- Location -->
                <div class="flex items-center flex-grow border border-gray-200 rounded-lg md:rounded-xl px-3 md:px-4 py-2 md:py-3 bg-gray-50 hover:bg-gray-100 transition duration-200">
                    <i class="fas fa-map-marker-alt text-green-500 mr-2 md:mr-3 text-sm"></i>
                    <input
                        type="text"
                        name="location"
                        placeholder="Enter location e.g. Nakuru"
                        value="{{ request('location') }}"
                        class="w-full bg-transparent focus:outline-none text-gray-700 text-sm placeholder-gray-400">
                </div>

                <!-- Category -->
                <div class="flex items-center border border-gray-200 rounded-lg md:rounded-xl px-3 md:px-4 py-2 md:py-3 bg-gray-50 hover:bg-gray-100 transition duration-200 sm:w-48">
                    <i class="fas fa-cow text-green-500 mr-2 md:mr-3 text-sm"></i>
                    <select
                        name="category"
                        class="w-full bg-transparent focus:outline-none text-gray-700 text-sm">
                        <option value="">All Types</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->name }}" {{ request('category') == $category->name ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Button -->
                <button
                    type="submit"
                    class="flex items-center justify-center bg-green-600 hover:bg-green-700 text-white font-semibold py-2 md:py-3 px-4 md:px-6 rounded-lg md:rounded-xl shadow-md transition duration-300 sm:w-auto w-full text-sm md:text-base">
                    <i class="fas fa-search mr-2"></i> Search
                </button>
            </form>
        </div>
    </div>

    <!-- Rugged Bottom Edge -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-[0]">
        <svg viewBox="0 0 500 100" preserveAspectRatio="none" class="w-full h-16 md:h-20">
            <path d="M0,60 C150,120 350,0 500,60 L500,100 L0,100 Z" fill="#ffffff"></path>
        </svg>
    </div>
</section>


<section class="py-8 md:py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-6 md:gap-8">

            <!-- 🧭 Sidebar (Categories) -->
            <aside class="lg:w-1/4">
                <div class="bg-white rounded-xl md:rounded-2xl shadow-sm border border-gray-100 p-4 md:p-5 lg:sticky lg:top-24">
                    <h2 class="text-base md:text-lg font-semibold text-gray-800 mb-3 md:mb-4 flex items-center gap-2">
                        <i class="fas fa-list text-green-600"></i> Categories
                    </h2>

                    <ul class="space-y-1 md:space-y-2">
                        @forelse($categories as $category)
                        <li>
                            <a href="{{ route('search', ['category' => $category->name]) }}"
                                class="flex items-center justify-between p-2 md:p-2.5 rounded-lg hover:bg-green-50 hover:text-green-700 text-gray-700 text-sm transition">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 md:w-2.5 md:h-2.5 rounded-full {{ $category->color }}"></span>
                                    <span class="text-xs md:text-sm">{{ $category->name }}</span>
                                </div>
                                <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                            </a>
                        </li>
                        @empty
                        <li class="text-gray-400 text-xs md:text-sm text-center py-3 md:py-4">No categories found 😕</li>
                        @endforelse
                    </ul>
                </div>
            </aside>

            <!-- 🐄 Livestock Listings -->
            <div class="lg:w-3/4">
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8">
                    @forelse($livestocks as $animal)
                    <a href="{{ route('livestock.show', $animal->id) }}" class="group block bg-white rounded-xl md:rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <div class="relative h-40 md:h-52 bg-gray-100">
                            @if($animal->cover_image)
                            <img src="{{ asset('storage/' . $animal->cover_image) }}"
                                alt="{{ $animal->breed->name ?? 'Livestock' }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                            <div class="flex items-center justify-center w-full h-full bg-gray-50">
                                <i class="fas fa-cow text-gray-300 text-3xl md:text-5xl"></i>
                            </div>
                            @endif

                            <span class="absolute top-2 left-2 md:top-3 md:left-3 bg-green-600/90 text-white text-xs font-semibold px-2 py-1 md:px-3 md:py-1.5 rounded-full backdrop-blur-sm shadow-sm">
                                {{ $animal->category->name ?? 'Animal' }}
                            </span>

                            @if($animal->featured)
                            <span class="absolute top-2 right-2 md:top-3 md:right-3 bg-yellow-500 text-white text-xs font-semibold px-2 py-1 md:px-3 md:py-1.5 rounded-full shadow-sm flex items-center gap-1">
                                <i class="fas fa-star text-xs"></i> <span class="hidden sm:inline">Featured</span>
                            </span>
                            @endif
                        </div>

                        <div class="p-3 md:p-4 lg:p-5">
                            <h3 class="text-sm md:text-base lg:text-lg font-semibold text-gray-800 truncate group-hover:text-green-600 transition-colors duration-200">
                                {{ $animal->breed->name ?? 'Unknown Breed' }}
                            </h3>

                            <p class="text-gray-600 text-xs md:text-sm mt-1 flex items-center gap-1">
                                <i class="fas fa-map-marker-alt text-gray-400 text-xs"></i>
                                <span class="truncate">{{ $animal->location ?? 'Location not specified' }}</span>
                            </p>

                            <p class="text-gray-500 text-xs md:text-sm mt-2 line-clamp-2 leading-relaxed">
                                {{ Str::limit($animal->description, 70, '...') }}
                            </p>

                            <div class="flex justify-between items-center mt-3 md:mt-4">
                                <span class="text-green-600 font-bold text-base md:text-lg">
                                    KSh {{ number_format($animal->price) }}
                                </span>
                                <span class="text-gray-400 text-xs">
                                    {{ $animal->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center mt-3 md:mt-4 pt-2 md:pt-3 border-t border-gray-100">
                                <span class="text-xs text-gray-400">#{{ $animal->id }}</span>
                                <span class="text-green-600 text-xs md:text-sm font-medium flex items-center gap-1">
                                    View <i class="fas fa-arrow-right text-xs"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-2 sm:col-span-2 lg:col-span-3 text-center py-12 md:py-16">
                        <div class="w-16 h-16 md:w-24 md:h-24 mx-auto mb-3 md:mb-4 bg-gray-100 rounded-full flex items-center justify-center shadow-inner">
                            <i class="fas fa-search text-gray-400 text-xl md:text-3xl"></i>
                        </div>
                        <h3 class="text-base md:text-lg font-semibold text-gray-700 mb-2">No animals found</h3>
                        <p class="text-gray-500 text-sm md:text-base mb-4 md:mb-5">Be the first to list your livestock today!</p>
                        <a href="{{ route('admin.livestocks.create') }}"
                            class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 md:px-6 md:py-2.5 rounded-lg md:rounded-xl font-semibold shadow-md transition-all duration-200 text-sm md:text-base">
                            <i class="fas fa-plus mr-1"></i> List Your Animal
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.hero-gradient {
    background: linear-gradient(135deg, #059669 0%, #047857 50%, #065f46 100%);
}

@media (max-width: 640px) {
    .grid-cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>