<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permisos = [
            // PERSONAL
            'personal.index',
            'personal.create',
            'personal.store',
            'personal.show',
            'personal.edit',
            'personal.update',
            'personal.destroy',

            // USUARIOS
            'users.index',
            'users.create',
            'users.show',
            'users.edit',
            'users.destroy',
            'users.change_password',

            // FAMILIARES
            'familiar.index',
            'familiar.create',
            'familiar.store',
            'familiar.show',
            'familiar.edit',
            'familiar.update',
            'familiar.destroy',

            //ROLES
            'roles.index',
    'roles.create',
    'roles.show',
    'roles.edit',
    'roles.destroy',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }

        $rolAdministrador = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        $rolUsuario = Role::firstOrCreate([
            'name' => 'Usuario',
            'guard_name' => 'web',
        ]);

        $rolLector = Role::firstOrCreate([
            'name' => 'Lector',
            'guard_name' => 'web',
        ]);

        // ADMINISTRADOR: todos los permisos
        $rolAdministrador->syncPermissions(Permission::where('guard_name', 'web')->get());

        // USUARIO: permisos operativos
        $rolUsuario->syncPermissions([
            // Personal
            'personal.index',
            'personal.create',
            'personal.store',
            'personal.show',
            'personal.edit',
            'personal.update',

            // Familiares
            'familiar.index',
            'familiar.create',
            'familiar.store',
            'familiar.show',
            'familiar.edit',
            'familiar.update',
        ]);

        // LECTOR: solo lectura
        $rolLector->syncPermissions([
            'personal.index',
            'personal.show',
            'familiar.index',
            'familiar.show',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}