<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\AuthLoginRequest;
use App\Http\Requests\Api\V1\Auth\AuthRegisterRequest;
use App\Http\Resources\Api\V1\Auth\AuthUserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function login(AuthLoginRequest $request){
        $validated=$request->validated();
        $user=User::where('email',$request->email)->first();
        if($user && Hash::check($request->password,$user->password)){
            $token=$user->createToken('api-token')->plainTextToken;
            return response()->json([
                'message' => 'Login successful',
                'user' =>AuthUserResource::make($user),
                'token' => $token,
            ],200);
        }
        return response()->json([
            'message'=>'invalid credentials',
        ],401);
    }

    public function register(AuthRegisterRequest $request){
        $validated=$request->validated();
        $user=User::create([
            "name"=>$request->name,
            "email"=>$request->email,
            "password"=>Hash::make($request->password),
        ]);

        $token=$user->createToken('api-token')->plainTextToken;
        return response()->json([
            'message' => 'User registered successfully',
            'user' => AuthUserResource::make($user),
            'token' => $token,
        ], 201);
    }

    public function logout(Request $request){
        $user=$request->user();
        if($user){
            $user->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logged out successfully',
            ], 200);
        }
        return response()->json([
            'message' => 'Unauthenticated',
        ], 401);
    }

    public function me(){
        $user=Auth::user();
        if($user){
            return response()->json([
                'message' => 'User retrieved successfully',
                'user' =>AuthUserResource::make($user)
            ], 200);
        }
        return response()->json([
            'message' => 'Unauthenticated',
        ], 401);
        
    }
}
