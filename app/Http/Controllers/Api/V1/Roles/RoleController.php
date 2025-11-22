<?php

namespace App\Http\Controllers\Api\V1\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Roles\AssignPermissionRequest;
use App\Http\Requests\Api\V1\Roles\StoreRoleRequest;
use App\Http\Requests\Api\V1\Roles\UpdateRoleRequest;
use App\Http\Resources\Api\V1\Roles\RoleResource;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    
    public function index(){
        $roles=Role::paginate(8);
        if($roles->count() > 0){
            return response()->json([
                "message"=>'Roles fetched successfully',
                'users'=>RoleResource::collection($roles),
            ],200);
        }
        return response()->json([
            "message"=>'No Roles To Fetch',
            
        ],404);
    }

    public function show( Role $role){
        if($role){
            return response()->json([
                "message"=>'Role fetched successfully',
                'user'=>new RoleResource($role->load('permissions')),
            ],200);
        }
    }

    public function store(StoreRoleRequest $request){
        $role= Role::create($request->validated());
        return response()->json([
            "message"=>'Role created successfully',
            'user'=>new RoleResource($role),
        ],201);
    }

    public function update(UpdateRoleRequest $request,Role $role){
        $role->update($request->validated());
        return response()->json([
            "message"=>'Role updated successfully',
            'user'=>new RoleResource($role),
        ],200);
    }

    public function destroy(Role $role){
        $role->delete();
        return response()->json([
            "message"=>'Role deleted successfully',
        ],200);
    }

    public function assignPermissions(AssignPermissionRequest $request,Role $role){
        $permissions=$request->input('permissions',[]);
        $role->permissions()->sync($permissions);
        return response()->json([
            "message"=>"permissions assigned successfully",
            "role"=>RoleResource::make($role->load('permissions')),
        ],200);
    }

    public function removePermissions(AssignPermissionRequest $request,Role $role){
        $permissions=$request->input('permissions',[]);
        $role->permissions()->detach($permissions);
        return response()->json([
            "message"=>"permissions removed successfully",
            "role"=>RoleResource::make($role->load('permissions')),
        ],200);
    }
}
