<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|',
            'email' => 'required|string|max:255|email|unique:users,email',
            'password' => 'required|min:8|string|confirmed'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return response()->json(['create user successfully', $user], 200);
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);
        if (!Auth::attempt($request->only('email', 'password')))
            return response()->json('invalid email or password', 200);
        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['message' => 'login successfully', 'user' => $user, 'token' => $token], 200);
    }


    public function logout(Request $request)
    {
        // $token = $request->user()->currentAccessToken();

        // if ($token) {
        //     $token->delete();
        // }
        $token = $request->user()?->currentAccessToken();

        if ($token && method_exists($token, 'delete')) {
            $token->delete();
            return response()->json(['message' => 'Logout successfully'], 200);
        }

        return response()->json(['error' => 'Token not found or cannot be deleted'], 401);
    }
    public function getProfile($id)
    {
        $profile = User::findOrFail($id)->profile;
        return response()->json($profile, 200);
    }

    public function getTasks($id)
    {
        $tasks = User::findOrFail($id)->tasks;
        return response()->json($tasks, 200);
    }
}