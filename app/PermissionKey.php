<?php

namespace App;

enum PermissionKey: string
{
    case ManageRoles = 'manage_roles';
    case ManagePermissions = 'manage_permissions';
    case ManageStudents = 'manage_students';
    case ViewStudents = 'view_students';
}
