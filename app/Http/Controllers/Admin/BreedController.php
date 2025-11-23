<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Breed;
use App\Models\Livestock;
use Illuminate\Http\Request;

class BreedController extends Controller
{
    public function index()
    {
        $breeds = Breed::with('livestock')->paginate(10);
        return view('admin.breeds.index', compact('breeds'));
    }

    public function create()
    {
        $livestock = Livestock::all();
        return view('admin.breeds.create', compact('livestock'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'livestock_id' => 'required|exists:livestocks,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Breed::create($request->all());

        return redirect()->route('admin.breeds.index')->with('success', 'Breed created successfully.');
    }

    public function show(Breed $breed)
    {
        return view('admin.breeds.show', compact('breed'));
    }

    public function edit(Breed $breed)
    {
        $livestock = Livestock::all();
        return view('admin.breeds.edit', compact('breed', 'livestock'));
    }

    public function update(Request $request, Breed $breed)
    {
        $request->validate([
            'livestock_id' => 'required|exists:livestocks,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $breed->update($request->all());

        return redirect()->route('admin.breeds.index')->with('success', 'Breed updated successfully.');
    }

    public function destroy(Breed $breed)
    {
        $breed->delete();
        return redirect()->route('admin.breeds.index')->with('success', 'Breed deleted successfully.');
    }
}
