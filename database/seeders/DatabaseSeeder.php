<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Database\Seeders\KelasSeeder;
use Database\Seeders\KriteriaSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat 1 user sebagai penilai
        User::create([
            'name' => 'Admin Penilai',
            'email' => 'admin@smkn1maja.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Panggil Seeder lainnya
        $this->call([
            KelasSeeder::class,
            KriteriaSeeder::class,
        ]);
    }
}
