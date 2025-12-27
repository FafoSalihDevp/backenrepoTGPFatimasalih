<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{

    // --------- Sign in -----------
    public function login(Request $request)
{
    
    $inputs = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'min:4'],
    ]);

    $user = User::where('email', $inputs['email'])->first();

    if (!$user || !Hash::check($inputs['password'], $user->password)) {
        return response()->json([
            'message' => 'Wrong email or password'
        ], 401);
    }

    $user->tokens()->delete();
    $token = $user->createToken('token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type'   => 'Bearer',
        'user'         => $user
    ]);

}

public function logout(Request $request)
{
     $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'You logged out'
    ]);
}

// ---------- Sign Up -------------

 public function register(Request $request)
    {
        $inputs = $request->validate([
            // 'name'     => ['nullable', 'string', 'max:255'],
            'username' => ['required'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:4'],
        ]);
       
        // dd($inputs); 

         $user = User::create([
            // 'name'     => $inputs['name'],
            'username' => $inputs['username'],
            'email'    => $inputs['email'],
            'password' => Hash::make($inputs['password']),
        ]);

        // dd($user);
        
        return response()->json([
            'message' => 'Sign up completed',
            'user'=> $user
        ],201);
        
        }


}