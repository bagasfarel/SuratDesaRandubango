<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create default permissions
        Permission::create(['name' => 'list pengajuans']);
        Permission::create(['name' => 'view pengajuans']);
        Permission::create(['name' => 'create pengajuans']);
        Permission::create(['name' => 'update pengajuans']);
        Permission::create(['name' => 'delete pengajuans']);

        Permission::create(['name' => 'list surats']);
        Permission::create(['name' => 'view surats']);
        Permission::create(['name' => 'create surats']);
        Permission::create(['name' => 'update surats']);
        Permission::create(['name' => 'delete surats']);

        $currentPermissions = Permission::all();
        $kepdesRole = Role::create(['name' => 'kepdes']);
        $kepdesRole->givePermissionTo($currentPermissions);
        $wargaRole = Role::create(['name' => 'warga']);
        $wargaRole->givePermissionTo($currentPermissions);
        
        Permission::create(['name' => 'list jenispengajuans']);
        Permission::create(['name' => 'view jenispengajuans']);
        Permission::create(['name' => 'create jenispengajuans']);
        Permission::create(['name' => 'update jenispengajuans']);
        Permission::create(['name' => 'delete jenispengajuans']);
        // Create user role and assign existing permissions
        $currentPermissions = Permission::all();
        $userRole = Role::create(['name' => 'admin']);
        $userRole->givePermissionTo($currentPermissions);

        Permission::create(['name' => 'list allidentitas']);
        Permission::create(['name' => 'view allidentitas']);
        Permission::create(['name' => 'create allidentitas']);
        Permission::create(['name' => 'update allidentitas']);
        Permission::create(['name' => 'delete allidentitas']);
        // Create admin exclusive permissions
        Permission::create(['name' => 'list roles']);
        Permission::create(['name' => 'view roles']);
        Permission::create(['name' => 'create roles']);
        Permission::create(['name' => 'update roles']);
        Permission::create(['name' => 'delete roles']);

        Permission::create(['name' => 'list permissions']);
        Permission::create(['name' => 'view permissions']);
        Permission::create(['name' => 'create permissions']);
        Permission::create(['name' => 'update permissions']);
        Permission::create(['name' => 'delete permissions']);

        Permission::create(['name' => 'list users']);
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'create users']);
        Permission::create(['name' => 'update users']);
        Permission::create(['name' => 'delete users']);

        // Create admin role and assign all permissions
        $allPermissions = Permission::all();
        $adminRole = Role::create(['name' => 'super-admin']);
        $adminRole->givePermissionTo($allPermissions);

        $user = \App\Models\User::whereEmail('admin@admin.com')->first();

        if ($user) {
            $user->assignRole($adminRole);
        }
    }
}
