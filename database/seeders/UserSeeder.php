<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'id_personal'      => null,
                'password'         => Hash::make('12345678'),
                'activo'           => true,
                'eliminado'        => false,
                'create_user_id'   => null,
                'update_user_id'   => null,
                'delete_user_id'   => null,
            ]
        );

        $lectura = User::firstOrCreate(
            ['username' => 'lectura'],
            [
                'id_personal'      => null,
                'password'         => Hash::make('12345678'),
                'activo'           => true,
                'eliminado'        => false,
                'create_user_id'   => $admin->id,
                'update_user_id'   => null,
                'delete_user_id'   => null,
            ]
        );

        $usuario = User::firstOrCreate(
            ['username' => 'usuario'],
            [
                'id_personal'      => null,
                'password'         => Hash::make('12345678'),
                'activo'           => true,
                'eliminado'        => false,
                'create_user_id'   => $admin->id,
                'update_user_id'   => null,
                'delete_user_id'   => null,
            ]
        );

        $admin->assignRole('Administrador');
        $lectura->assignRole('Lector');
        $usuario->assignRole('Usuario');
    }
}