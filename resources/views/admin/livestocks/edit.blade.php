@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10 bg-gradient-to-br from-gray-50 via-white to-gray-100 min-h-screen">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight flex items-center gap-2">
            🐄 Edit Livestock
        </h1>
        <a href="{{ route('admin.livestocks.index') }}"
            class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 hover:shadow-md transition-all duration-200">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl shadow-sm animate-fade-in">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100 hover:shadow-2xl transition-all duration-300">
        <form action="{{ route('admin.livestocks.update', $livestock->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Title / Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-800 mb-2">Title / Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $livestock->name) }}"
                    class="w-full bg-gray-50 border border-gray-300 text-gray-800 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 p-3 shadow-sm hover:border-gray-400 transition-all duration-200"
                    placeholder="e.g. Friesian Cow - 3 years old">
            </div>

            <!-- Category & Breed -->
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-gray-800 mb-2">Livestock Type</label>
                    <select name="category_id" id="category_id"
                        class="w-full bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 p-3 shadow-sm hover:border-gray-400 transition-all duration-200">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $livestock->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="breed_id" class="block text-sm font-semibold text-gray-800 mb-2">Breed</label>
                    <select name="breed_id" id="breed_id"
                        class="w-full bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 p-3 shadow-sm hover:border-gray-400 transition-all duration-200">
                        <option value="">Select Breed</option>
                        @foreach($breeds as $breed)
                            <option value="{{ $breed->id }}" {{ old('breed_id', $livestock->breed_id) == $breed->id ? 'selected' : '' }}>
                                {{ $breed->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Location -->
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <label for="county" class="block text-sm font-semibold text-gray-800 mb-2">County</label>
                    <input type="text" name="county" id="county" value="{{ old('county', $livestock->county) }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm"
                        placeholder="Enter county (e.g. Nakuru)">
                </div>
                <div>
                    <label for="location" class="block text-sm font-semibold text-gray-800 mb-2">Location / Town <span class="text-red-500">*</span></label>
                    <input type="text" name="location" id="location" value="{{ old('location', $livestock->location) }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm"
                        placeholder="Enter location or town">
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-800 mb-2">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full bg-gray-50 border border-gray-300 text-gray-800 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm hover:border-gray-400 transition-all duration-200"
                    placeholder="Provide a brief overview of the livestock...">{{ old('description', $livestock->description) }}</textarea>
            </div>

            <!-- Main Vaccines -->
            <div>
                <label for="main_vaccines" class="block text-sm font-semibold text-gray-800 mb-2">Main Vaccines</label>
                <textarea name="main_vaccines" id="main_vaccines" rows="2"
                    class="w-full bg-gray-50 border border-gray-300 text-gray-800 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm hover:border-gray-400 transition-all duration-200"
                    placeholder="E.g. FMD, LSD, Brucellosis">{{ old('main_vaccines', $livestock->main_vaccines) }}</textarea>
            </div>

            <!-- Age & Weight -->
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <label for="age" class="block text-sm font-semibold text-gray-800 mb-2">Age (in months)</label>
                    <input type="number" name="age" id="age" value="{{ old('age', $livestock->age) }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm"
                        placeholder="Enter age">
                </div>
                <div>
                    <label for="weight" class="block text-sm font-semibold text-gray-800 mb-2">Weight (kg)</label>
                    <input type="number" name="weight" id="weight" value="{{ old('weight', $livestock->weight) }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm"
                        placeholder="Enter weight">
                </div>
            </div>

            <!-- Gender & Price -->
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <label for="gender" class="block text-sm font-semibold text-gray-800 mb-2">Gender</label>
                    <select name="gender" id="gender"
                        class="w-full bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm">
                        <option value="">Select Gender</option>
                        <option value="Male" {{ old('gender', $livestock->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $livestock->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-800 mb-2">Price (KES)</label>
                    <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $livestock->price) }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-3 shadow-sm"
                        placeholder="Enter price">
                </div>
            </div>

            <!-- Images -->
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <label for="cover_image" class="block text-sm font-semibold text-gray-800 mb-2">Cover Image</label>
                    <input type="file" name="cover_image" id="cover_image" accept="image/*"
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-2.5 text-gray-700 hover:border-gray-400 transition-all duration-200 shadow-sm">
                    <p class="text-xs text-gray-500 mt-2">Upload one main image (front view).</p>
                    @if($livestock->cover_image)
                        <img id="cover_preview" src="{{ asset('storage/'.$livestock->cover_image) }}" class="mt-3 w-40 h-40 object-cover rounded-xl border border-gray-200 shadow-sm" />
                    @else
                        <img id="cover_preview" class="hidden mt-3 w-40 h-40 object-cover rounded-xl border border-gray-200 shadow-sm" />
                    @endif
                </div>
                <div>
                    <label for="gallery_images" class="block text-sm font-semibold text-gray-800 mb-2">Gallery Images</label>
                    <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple
                        class="w-full bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 p-2.5 text-gray-700 hover:border-gray-400 transition-all duration-200 shadow-sm">
                    <p class="text-xs text-gray-500 mt-2">Upload multiple images showcasing the livestock.</p>
                    <div id="gallery_preview" class="mt-3 flex flex-wrap gap-3">
                        @if($livestock->gallery_images)
                            @foreach(json_decode($livestock->gallery_images) as $image)
                                <img src="{{ asset('storage/'.$image) }}" class="w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm" />
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.livestocks.index') }}"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-xl transition-all duration-200 shadow-sm">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl shadow-md transition-all duration-200 hover:shadow-lg focus:ring-2 focus:ring-green-500 focus:ring-offset-1">
                    <i class="fas fa-save mr-2"></i> Update Livestock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Live Preview Script -->
<script>
document.getElementById('cover_image').addEventListener('change', function(event) {
    const img = document.getElementById('cover_preview');
    const file = event.target.files[0];
    if (file) {
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
    }
});

document.getElementById('gallery_images').addEventListener('change', function(event) {
    const previewContainer = document.getElementById('gallery_preview');
    previewContainer.innerHTML = '';
    Array.from(event.target.files).forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm';
        previewContainer.appendChild(img);
    });
});
</script>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fade-in 0.4s ease-in-out; }
</style>
@endsection
