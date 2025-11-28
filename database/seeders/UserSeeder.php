<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Asignar rol 'user' a todos los usuarios que no tienen rol
        $userRole = Role::firstOrCreate(['name' => 'user']);
        
        $usersWithoutRole = User::doesntHave('roles')->get();
        
        foreach ($usersWithoutRole as $user) {
            if (!$user->is_admin) {
                $user->assignRole($userRole);
            }
        }
    }
}
