<?php

namespace App\Http\Controllers\Api\V1\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\users\StoreUsersRequest;
use App\Http\Requests\Api\V1\users\UpdateUsersRequest;
use App\Http\Resources\Api\V1\Auth\AuthUserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users=User::paginate(8);
        if($users->count() > 0){
            return response()->json([
                "message"=>'users fetched successfully',
                'users'=>AuthUserResource::collection($users),
            ],200);
        }
        return response()->json([
            "message"=>'No Users To Fetch',
            
        ],404);
    }

    public function show( User $user){
        if($user){
            return response()->json([
                "message"=>'user fetched successfully',
                'user'=>new AuthUserResource($user),
            ],200);
        }
    }

    public function store(StoreUsersRequest $request){
        $user= User::create($request->validated());
        return response()->json([
            "message"=>'user created successfully',
            'user'=>new AuthUserResource($user),
        ],201);
    }

    public function update(UpdateUsersRequest $request,User $user){
        $user->update($request->validated());
        return response()->json([
            "message"=>'user updated successfully',
            'user'=>new AuthUserResource($user),
        ],200);
    }

    public function destroy(User $user){
        $user->delete();
        return response()->json([
            "message"=>'user deleted successfully',
        ],200);
    }
}
