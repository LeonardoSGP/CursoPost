<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles usando firstOrCreate para evitar duplicados
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // Crear permisos usando firstOrCreate
        $createPosts = Permission::firstOrCreate(['name' => 'create posts']);
        $editPosts = Permission::firstOrCreate(['name' => 'edit posts']);
        $deletePosts = Permission::firstOrCreate(['name' => 'delete posts']);
        $viewPosts = Permission::firstOrCreate(['name' => 'view posts']);

        // Asignar permisos a roles
        $admin->syncPermissions([$createPosts, $editPosts, $deletePosts, $viewPosts]);
        $editor->syncPermissions([$createPosts, $editPosts, $viewPosts]);
        $user->syncPermissions([$createPosts, $viewPosts]);
    }
}
