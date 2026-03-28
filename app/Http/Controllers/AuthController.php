<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ], 200);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful',
        ], 200);
    }

    /**
     * Get all users
     */
    public function getAllUsers()
    {
        $users = User::all();

        return response()->json([
            'data' => $users,
        ], 200);
    }

    /**
     * Add a new user
     */
    public function addUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'data' => $user,
        ], 201);
    }

    /**
     * Edit/Update a user
     */
    public function editUser(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $fields = $request->only(['name', 'email', 'password', 'password_confirmation']);
        $validated = [];

        if (!empty($fields['name'])) {
            $validated['name'] = $fields['name'];
        }

        if (!empty($fields['email'])) {
            $request->validate(['email' => 'string|email|max:255|unique:users,email,' . $id]);
            $validated['email'] = $fields['email'];
        }

        if (!empty($fields['password'])) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = Hash::make($fields['password']);
        }

        if (!empty($validated)) {
            foreach ($validated as $key => $value) {
                $user->{$key} = $value;
            }
            $user->save();
        }

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user->fresh(),
        ], 200);
    }

    /**
     * Delete a user
     */
    public function deleteUser(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ], 200);
    }
}
