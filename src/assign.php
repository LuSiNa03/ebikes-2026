<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

$role = Role::firstOrCreate(['name' => 'pemilik_rental', 'guard_name' => 'web']);

$permissions = [
    'view_any_bike', 'view_bike', 'create_bike', 'update_bike', 'delete_bike',
    'view_any_rental', 'view_rental', 'update_rental',
    'view_any_review', 'view_review',
    'view_any_payment', 'view_payment', 'view_any_user', 'view_user'
];

foreach ($permissions as $perm) {
    Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
}

$role->syncPermissions($permissions);

echo "Permissions synced to pemilik_rental\n";
