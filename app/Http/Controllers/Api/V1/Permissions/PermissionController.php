<?php

namespace App\Http\Controllers\Api\V1\Permissions;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Permissions\PermissionResource;
use App\Models\permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index(){
        return response()->json([ PermissionResource::collection(permission::all())]);
    }
}
