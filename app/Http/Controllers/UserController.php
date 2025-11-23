<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('role');
        if ($request->role_id) {
            $query->where('role_id', $request->role_id);
        }
        $users = $query->paginate(10);
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:6|confirmed',
            'location' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'vehicle_type' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'password' => Hash::make($request->password),
            'location' => $request->location,
            'whatsapp' => $request->whatsapp,
            'vehicle_type' => $request->vehicle_type,
            'license_number' => $request->license_number,
            'experience' => $request->experience,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('role')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => "required|string|max:20|unique:users,phone,$id",
            'email' => "required|email|unique:users,email,$id",
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:6|confirmed',
            'location' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'vehicle_type' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'location' => $request->location,
            'whatsapp' => $request->whatsapp,
            'vehicle_type' => $request->vehicle_type,
            'license_number' => $request->license_number,
            'experience' => $request->experience,
            'notes' => $request->notes,
            'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
