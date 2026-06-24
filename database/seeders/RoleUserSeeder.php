<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Super Admin Manual',
                'email' => 'superadmin.manual@ptims.co.id',
                'password' => bcrypt('password123'),
                'role' => 'superadmin',
            ],
            [
                'nama' => 'Admin Manual',
                'email' => 'admin.manual@ptims.co.id',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ],
            [
                'nama' => 'Pimpinan Manual',
                'email' => 'pimpinan.manual@ptims.co.id',
                'password' => bcrypt('password123'),
                'role' => 'pimpinan',
            ],
            [
                'nama' => 'Owner Manual',
                'email' => 'owner.manual@ptims.co.id',
                'password' => bcrypt('password123'),
                'role' => 'owner',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
