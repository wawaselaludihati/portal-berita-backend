<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Register
    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $token = $user->createToken('NewsApp')->accessToken;
        return response()->json(['token' => $token, 'user' => $user], 200);
    }

    // Login
    public function login(Request $request) {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($data)) {
            return response()->json(['message' => 'Login gagal'], 401);
        }

        // --- PERBAIKAN DI SINI ---
        // Kita beritahu Editor bahwa $user adalah Model User kita
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $token = $user->createToken('NewsApp')->accessToken;
        
        return response()->json(['token' => $token, 'user' => $user], 200);
    }
}