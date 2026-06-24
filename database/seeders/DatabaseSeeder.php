<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(0)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(RoleUserSeeder::class);
        $this->call(TarifSeeder::class);
        $this->call(SupirSeeder::class);
        $this->call(BiayaOperasionalSeeder::class);
        $this->call(InvoiceSeeder::class);
        $this->call(PembayaranSeeder::class);
        $this->call(GajiSupirSeeder::class);
    }
}
