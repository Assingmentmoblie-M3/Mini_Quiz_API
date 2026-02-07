<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;

class AuthController extends Controller
{

    public function login(Request $req)
    {
        $req->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $req->email)->first();
        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => 'User not found.',
            ], 404);
        }
        if ($user->role_id !== 1) {

            return response()->json([
                'result' => false,
                'message' => 'Access denied. Admin only.',
            ], 403);
        }

        $token = $user->createToken($req->email)->plainTextToken;
        return response()->json([
            'result' => true,
            'message' => 'User logged in successfully.',
            'data' => $user,
            'token' => $token,
        ]);
    }
    public function logout(Request $req)
    {
        $user = $req->user();
        if ($user) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully.'
        ]);
    }
}
