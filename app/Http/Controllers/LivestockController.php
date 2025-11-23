<?php

namespace App\Http\Controllers;

use App\Models\Livestock;
use App\Models\Category;
use App\Models\Breed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LivestockController extends Controller
{
    /**
     * Display a listing of the livestock with relationships.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->role->name === 'admin') {
            // Admin sees all livestock
            $livestocks = Livestock::with(['category', 'breed', 'user'])->latest()->paginate(12);
        } else {
            // Seller sees only their own livestock
            $livestocks = Livestock::with(['category', 'breed', 'user'])
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(12);
        }

        return view('admin.livestocks.index', compact('livestocks'));
    }


    /**
     * Show the form for creating a new livestock.
     */
    public function create()
    {
        $categories = Category::all();
        $breeds = Breed::all();
        return view('admin.livestocks.create', compact('categories', 'breeds'));
    }

    /**
     * Store a newly created livestock in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'breed_id'            => 'nullable|exists:breeds,id',
            'description'         => 'nullable|string|max:1000',
            'main_vaccines'       => 'nullable|string|max:500',
            'age'                 => 'nullable|numeric|min:0',
            'weight'              => 'nullable|numeric|min:0',
            'gender'              => 'required|in:Male,Female',
            'price'               => 'required|numeric|min:0',
            'county'              => 'nullable|string|max:255',
            'sub_county'          => 'nullable|string|max:255',
            'location'            => 'required|string|max:255',
            'address'             => 'nullable|string|max:255',
            'availability_status' => 'nullable|in:available,sold,pending',
            'health_status'       => 'nullable|string|max:255',
            'is_featured'         => 'boolean',
            'cover_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery_images.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'name',
            'category_id',
            'breed_id',
            'description',
            'main_vaccines',
            'age',
            'weight',
            'gender',
            'price',
            'county',
            'sub_county',
            'location',
            'address',
            'availability_status',
            'health_status',
            'is_featured'
        ]);

        $data['slug'] = Str::slug($request->name) . '-' . uniqid();
        $data['user_id'] = Auth::id();

        // Handle cover image
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('livestocks', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('livestock_gallery', 'public');
            }
            $data['gallery_images'] = json_encode($galleryPaths);
        }

        Livestock::create($data);

        return redirect()
            ->route('admin.livestocks.index')
            ->with('success', '✅ Livestock added successfully.');
    }

    /**
     * Display the specified livestock.
     */
    public function show(Livestock $livestock)
    {
        $livestock->load(['category', 'breed', 'user']);
        return view('admin.livestocks.show', compact('livestock'));
    }

    /**
     * Show the form for editing the specified livestock.
     */
    public function edit(Livestock $livestock)
    {
        $categories = Category::all();
        $breeds = Breed::all();
        return view('admin.livestocks.edit', compact('livestock', 'categories', 'breeds'));
    }

    /**
     * Update the specified livestock in storage.
     */
    public function update(Request $request, Livestock $livestock)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'breed_id'            => 'nullable|exists:breeds,id',
            'description'         => 'nullable|string|max:1000',
            'main_vaccines'       => 'nullable|string|max:500',
            'age'                 => 'nullable|numeric|min:0',
            'weight'              => 'nullable|numeric|min:0',
            'gender'              => 'required|in:Male,Female',
            'price'               => 'required|numeric|min:0',
            'county'              => 'nullable|string|max:255',
            'sub_county'          => 'nullable|string|max:255',
            'location'            => 'required|string|max:255',
            'address'             => 'nullable|string|max:255',
            'availability_status' => 'nullable|in:available,sold,pending',
            'health_status'       => 'nullable|string|max:255',
            'is_featured'         => 'boolean',
            'cover_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery_images.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'name',
            'category_id',
            'breed_id',
            'description',
            'main_vaccines',
            'age',
            'weight',
            'gender',
            'price',
            'county',
            'sub_county',
            'location',
            'address',
            'availability_status',
            'health_status',
            'is_featured'
        ]);

        $data['slug'] = Str::slug($request->name) . '-' . uniqid();

        // Replace cover image if uploaded
        if ($request->hasFile('cover_image')) {
            if ($livestock->cover_image && Storage::disk('public')->exists($livestock->cover_image)) {
                Storage::disk('public')->delete($livestock->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('livestocks', 'public');
        }

        // Replace gallery images if uploaded
        if ($request->hasFile('gallery_images')) {
            if ($livestock->gallery_images) {
                foreach (json_decode($livestock->gallery_images, true) as $path) {
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('livestock_gallery', 'public');
            }
            $data['gallery_images'] = json_encode($galleryPaths);
        }

        $livestock->update($data);

        return redirect()
            ->route('admin.livestocks.index')
            ->with('success', '✅ Livestock updated successfully.');
    }

    /**
     * Remove the specified livestock from storage.
     */
    public function destroy(Livestock $livestock)
    {
        if ($livestock->cover_image && Storage::disk('public')->exists($livestock->cover_image)) {
            Storage::disk('public')->delete($livestock->cover_image);
        }

        if ($livestock->gallery_images) {
            foreach (json_decode($livestock->gallery_images, true) as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $livestock->delete();

        return redirect()
            ->route('admin.livestocks.index')
            ->with('success', '✅ Livestock deleted successfully.');
    }
}
