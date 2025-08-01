<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected $roles;

    public function __construct()
    {
        // Mengambil semua role dan menyimpannya dalam properti
        $this->roles = Role::all();
    }

    /**
     * Display a listing of the users.
     */
    // This method retrieves all users with their roles and paginates the results.
    public function index()
    {
        $users = User::with('role')->paginate(10);
        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    // This method returns a view to create a new user, passing the available roles.
    public function create()
    {
        $roles = Role::all();
        return view('user.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    // This method validates the request data and creates a new user with the provided role, name, email, and password.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'role_id' => $validated ['role_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified user.
     */
    // This method retrieves a user by ID and returns a view to edit the user's details, passing the available roles.
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('user.edit', compact('user', 'roles'));
    }

    public function show(User $user)
    {
        $user->load('role');
        return view('user.show', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    // This method validates the request data and updates the specified user's role, name, email, and password if provided.
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->role_id = $validated ['role_id'];
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    // This method deletes the specified user and all associated room borrowings.
    public function destroy(User $user)
    {
        // Hapus semua pinjaman ruangan yang memiliki user_id sama
        \App\Models\PinjamRuangan::where('user_id', $user->id)->delete();

        // Hapus user
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
