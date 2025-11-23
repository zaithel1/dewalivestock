<?php

namespace App\Http\Controllers;

use App\Models\Interest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterestController extends Controller
{
    //    admin sided one
    public function index()
    {
        $interests = Interest::with(['animal', 'seller'])
            ->where('user_id', Auth::id())
            ->where('interest_type', 'visit') // optional filter for "Want To Visit"
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.interests.index', compact('interests'));
    }

    public function transporterindex(Request $request)
    {
        $user = Auth::user();

        // Base query
        $query = Interest::with(['animal.category', 'animal.breed', 'seller', 'user']);

        // Admin sees all, transporter sees only their requests
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        // Filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('interest_type')) {
            $query->where('interest_type', $request->interest_type);
        }

        // Sorting
        $sortField = $request->get('sort_field', 'created_at'); // default sort
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        $requests = $query->get();

        return view('transporter.requests.index', compact('requests'));
    }



    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'animal_id' => 'required|exists:livestocks,id',
            'seller_id' => 'required|exists:users,id',
            'interest_type' => 'required|in:visit,buy',
            'quantity' => 'required|integer|min:1|max:' . ($animal->stock ?? 1),
        ]);


        // Create the interest record
        Interest::create([
            'user_id' => Auth::id(),
            'animal_id' => $request->animal_id,
            'seller_id' => $request->seller_id,
            'interest_type' => $request->interest_type,
            'notes' => $request->notes,
            'quantity' => $request->quantity, // ✅ store quantity
        ]);

        return back()->with('success', 'Your interest has been recorded. You will be contacted soon. Thank you!');
    }
}
