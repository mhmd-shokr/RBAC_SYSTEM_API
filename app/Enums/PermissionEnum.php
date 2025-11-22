<?php

namespace App\Enums;

enum PermissionEnum: string
{
    //user permissions
    case view_users = 'view_users';
    case create_user = 'create_user';
    case view_user = 'view_user';
    case update_user = 'update_user';
    case delete_user = 'delete_user';

    //role permissions
    case view_roles = 'view_roles';
    case create_role = 'create_role';
    case view_role = 'view_role';
    case update_role = 'update_role';
    case delete_role = 'delete_role';

    //permission permissions
    case view_permission = 'view_permission';

}
