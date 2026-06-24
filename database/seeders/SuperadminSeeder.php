<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SuperadminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@ptims.co.id'],
            [
                'nama' => 'Super Admin',
                'password' => bcrypt('superadmin123'),
                'role' => 'superadmin',
            ]
        );
    }
}
