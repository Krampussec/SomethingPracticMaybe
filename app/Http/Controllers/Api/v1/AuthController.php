<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequests;
use App\Http\Requests\StoreUserRequests;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(StoreUserRequests $request){
        return User::create($request->all());
    }

    public function login(LoginUserRequests $request){
        if (!Auth::attempt($request->only("email","password"))) {
            return response()->json([
                'message' => 'Incorrect email or password'
            ], 401);
        }

        $user = Auth::user();

        return response()->json([
            'user' => $user,
            'token' => $user->createToken("Token: {$user->name}")->plainTextToken,
        ]);
    }

    public function logout()
    {

    }
}
