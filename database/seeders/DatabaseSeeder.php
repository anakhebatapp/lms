<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin LMS',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'institution' => 'Universitas Indonesia',
        ]);

        // Create Dosen
        User::create([
            'name' => 'Dr. Siti Nurhayati',
            'email' => 'dosen@lms.com',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'institution' => 'Universitas Indonesia',
            'phone' => '08123456789',
        ]);

        // Create Mahasiswa
        User::create([
            'name' => 'Budi Santoso',
            'nis' => '2024001',
            'email' => 'mahasiswa@lms.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'institution' => 'Universitas Indonesia',
            'phone' => '08987654321',
        ]);

        // Call other seeders
        $this->call([
            FixedModulesSeeder::class,
            ChapterSeeder::class,
            PretestPosttestSeeder::class,
            ChapterMaterialSeeder::class,
        ]);
    }
}
