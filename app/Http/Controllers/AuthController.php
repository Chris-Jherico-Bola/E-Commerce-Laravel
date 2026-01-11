<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password_hash)) {
            return response()->json(['error' => 'Invalid email or password'], 401);
        }

        Auth::login($user, $request->has('remember'));

        $user->update(['last_login_at' => now()]);

        return response()->json([
            'user' => $user,
            'token' => base64_encode(random_bytes(24)),
        ]);
    }

    public function signup(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'firstName' => 'required|string|min:2',
            'lastName' => 'required|string|min:2',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'contact' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $user = User::create([
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'contact' => $validated['contact'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => 'customer',
        ]);

        Auth::login($user);

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
        ], 201);
    }

    public function logout(Request $request): \Illuminate\Http\JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out successfully']);
    }
}
