<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('created_at', 'desc')->get();
        return view('user-management.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('user-management.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('user-management.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load('role');
        return view('user-management.show', compact('user'));
    }

    public function edit(User $user_management)
    {
        $roles = Role::all();
        return view('user-management.edit', compact('user_management', 'roles'));
    }

    public function update(Request $request, User $user_management)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user_management->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user_management->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user_management->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ]);

        if ($request->filled('password')) {
            $user_management->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('user-management.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting the last admin
        if ($user->role->name === 'admin' && User::where('role_id', $user->role_id)->count() <= 1) {
            return redirect()->route('user-management.index')->with('error', 'Cannot delete the last admin user.');
        }

        $user->delete();
        return redirect()->route('user-management.index')->with('success', 'User deleted successfully.');
    }
}


