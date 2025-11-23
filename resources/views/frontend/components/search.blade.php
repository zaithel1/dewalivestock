<!-- Hero Section with Search -->
<section class="hero-gradient text-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center mb-6">
            <h1 class="text-3xl md:text-5xl font-bold mb-3">Find Quality Livestock Near You</h1>
            <p class="text-lg md:text-xl opacity-90">Connect with trusted farmers and ranchers across Kenya</p>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('search') }}" method="GET" class="bg-white rounded-2xl shadow-lg p-4 max-w-5xl mx-auto">
            <div class="flex flex-wrap gap-3 items-center justify-between">
                <!-- Location -->
                <div class="flex items-center flex-grow md:flex-1 border border-gray-300 rounded-lg px-3 py-2">
                    <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                    <input 
                        type="text" 
                        name="location" 
                        placeholder="Location" 
                        class="w-full focus:outline-none text-gray-700 text-sm"
                    >
                </div>

                <!-- Category -->
                <div class="flex items-center border border-gray-300 rounded-lg px-3 py-2 md:w-40 flex-grow">
                    <i class="fas fa-cow text-gray-400 mr-2"></i>
                    <select 
                        name="category" 
                        class="w-full focus:outline-none text-gray-700 text-sm bg-white"
                    >
                        <option value="">All Types</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Breed -->
                <div class="flex items-center border border-gray-300 rounded-lg px-3 py-2 md:w-40 flex-grow">
                    <i class="fas fa-dna text-gray-400 mr-2"></i>
                    <select 
                        name="breed" 
                        class="w-full focus:outline-none text-gray-700 text-sm bg-white"
                    >
                        <option value="">Any Breed</option>
                        @foreach(\App\Models\Breed::all() as $breed)
                            <option value="{{ $breed->name }}">{{ $breed->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Button -->
                <button 
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white py-2.5 px-6 rounded-lg font-medium text-sm flex items-center justify-center transition duration-300"
                >
                    <i class="fas fa-search mr-2"></i> Search
                </button>
            </div>
        </form>
    </div>
</section>
