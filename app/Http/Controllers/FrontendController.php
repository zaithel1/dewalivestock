<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Livestock;
use App\Models\SafetyTip;
use Illuminate\Http\Request;

class FrontendController extends Controller
{

    public function index()
    {
        $categories = Category::all();
        $livestocks = Livestock::latest()->get();
        return view('frontend.welcome', compact('categories', 'livestocks'));
    }

   
public function show($id)
{
    // Fetch the animal with relationships
    $animal = Livestock::with(['category', 'breed', 'user'])->findOrFail($id);

    // 🧮 Increment views safely once per session
    $sessionKey = 'viewed_livestock_' . $animal->id;
    if (!session()->has($sessionKey)) {
        $animal->increment('views');
        session([$sessionKey => true]);
    }

     $safetyTips = SafetyTip::all();
    // 🚚 Get users whose role is 'transporter'
    $transporters = User::whereHas('role', function ($query) {
        $query->where('name', 'transporter');
    })->get();

    // 🔄 Get similar livestock: same category, exclude current animal, limit 6
    $similarLivestocks = Livestock::where('category_id', $animal->category_id)
                                  ->where('id', '!=', $animal->id)
                                  ->take(6)
                                  ->get();

    // 🧑‍💼 Seller additional info
    $seller = $animal->user;
    $totalListings = Livestock::where('user_id', $seller->id)->count();

    return view('frontend.livestock.show', compact(
        'animal',
        'transporters',
        'similarLivestocks',
        'totalListings',
        'safetyTips'
    ));
}



public function search(Request $request)
{
    $query = Livestock::query();

    if ($request->filled('location')) {
        $query->where('description', 'like', '%' . $request->location . '%');
    }

    if ($request->filled('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('name', $request->category);
        });
    }

    if ($request->filled('breed')) {
        $query->whereHas('breed', function ($q) use ($request) {
            $q->where('name', $request->breed);
        });
    }

    $livestocks = $query->with(['category', 'breed'])->get();

    if ($request->ajax()) {
        // Return only the listings HTML for AJAX
        $html = view('frontend.components.listings', compact('livestocks'))->render();
        return response()->json(['html' => $html]);
    }

    // Fallback for normal requests
    $categories = Category::all();
    return view('frontend.welcome', compact('livestocks', 'categories'));
}

}
