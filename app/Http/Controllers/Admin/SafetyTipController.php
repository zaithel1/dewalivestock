<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SafetyTip;
use Illuminate\Http\Request;

class SafetyTipController extends Controller
{
    public function index()
    {
        $safetyTips = SafetyTip::latest()->paginate(10);
        return view('admin.safetytips.index', compact('safetyTips'));
    }

    public function create()
    {
        return view('admin.safetytips.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tip' => 'required|string|max:255',
        ]);

        SafetyTip::create($request->only('tip'));

        return redirect()->route('admin.safetytips.index')
                         ->with('success', 'Safety tip created successfully.');
    }

    public function show(SafetyTip $safetyTip)
    {
        return view('admin.safetytips.show', compact('safetyTip'));
    }

    public function edit(SafetyTip $safetyTip)
    {
        return view('admin.safetytips.edit', compact('safetyTip'));
    }

    public function update(Request $request, SafetyTip $safetyTip)
    {
        $request->validate([
            'tip' => 'required|string|max:255',
        ]);

        $safetyTip->update($request->only('tip'));

        return redirect()->route('admin.safetytips.index')
                         ->with('success', 'Safety tip updated successfully.');
    }

    public function destroy(SafetyTip $safetyTip)
    {
        $safetyTip->delete();

        return redirect()->route('admin.safetytips.index')
                         ->with('success', 'Safety tip deleted successfully.');
    }
}
