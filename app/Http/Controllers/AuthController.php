<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 🔑 LOGIN
    public function login(Request $request)
    {
        try {
            $user = User::where('email', $request->email)->with('role')->first();

            if (!$user || !\Hash::check($request->password, $user->password)) {
                return response()->json(['message' => 'Email atau password salah'], 401);
            }

            $token = $user->createToken('api_token')->plainTextToken;

            return response()->json([
                'message' => 'Login berhasil',
                'token' => $token,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Server Hogwarts sedang bermasalah, coba beberapa saat lagi.'
            ], 500);
        }
    }

    // 👤 GET DATA USER LOGIN
    public function me(Request $request)
    {
        $user = $request->user()->load('role');
        return response()->json($user);
    }



    // 🚪 LOGOUT
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
}
