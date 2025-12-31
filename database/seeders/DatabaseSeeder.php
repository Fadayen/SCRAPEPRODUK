<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kalau masih mau seed user, boleh biarkan
        // \App\Models\User::factory(10)->create();

        // Tambahkan pemanggilan ProductSeeder
        $this->call(ProductSeeder::class);
    }
}
