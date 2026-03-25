<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
   public function login(Request $request){
     $request->validate([
        'email'=>'required|email',
        'password' => 'required',
    ]);
    if(!Auth::attempt($request->only('email', 'password'))){
        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials',
        ], 401);
    }
    $user = Auth::user();

    $token = $user->createToken('auth_token')->plainTextToken;
    return response()->json([
        'success' => true,
        'user' => $user,
        'token' => $token,
    ]);
   }
   public function register(Request $request){
        $request->validate([
            'name'=>'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'success' => true,
            'user' => $user,
            'token' => $token,
        ]);
   }
   public function logout(Request $request){
    $request->user()->currentAccessToken()->delete();
    return response()->json([
        'success' => true,
        'message' => 'Logged out successfully'
    ]);
   }

   public function me(Request $request){
        return response()->json([
            'success' => true,
            'user' => $request->user(),
        ]);
   }
}
