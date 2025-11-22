<?php

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Models\permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //create Owner Role
        $ownerRole = Role::firstOrCreate(["name" => 'Owner']);


        //upload all permmisios in DB
        $permissions=PermissionEnum::cases();
        foreach($permissions as $permissionEnum){
            Permission::firstOrCreate([
                'name' => $permissionEnum->value,
            ]);        }

        $ownerRole->permissions()->attach(permission::all());

    }
}
