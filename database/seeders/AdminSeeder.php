<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear el usuario admin si no existe
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Crear rol admin si no existe
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);

        // Crear permisos
        $permisos = [
            // Posts
            'create posts', 'edit posts', 'delete posts', 'view posts',
            // Categories
            'create categories', 'edit categories', 'delete categories', 'view categories',
            // Users
            'create users', 'edit users', 'delete users', 'view users',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Asignar permisos al rol admin
        $roleAdmin->syncPermissions(Permission::all());

        // Asignar rol admin al usuario
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
