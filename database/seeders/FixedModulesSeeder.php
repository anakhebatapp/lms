<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FixedModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'order' => 1,
                'name' => 'Pendahuluan: Generasi Muda, Literasi Keuangan, dan Literasi Keuangan Berkelanjutan',
                'description' => 'Modul 1: Memahami konsep dasar generasi masa depan dan pentingnya literasi keuangan.',
            ],
            [
                'order' => 2,
                'name' => 'Pola Konsumsi Mahasiswa & Dampaknya pada Lingkungan',
                'description' => 'Modul 2: Evaluasi gaya hidup dan konsumsi serta jejak karbon.',
            ],
            [
                'order' => 3,
                'name' => 'Perencanaan Keuangan Mahasiswa',
                'description' => 'Modul 3: Strategi budgeting dan pencatatan keuangan yang sehat.',
            ],
            [
                'order' => 4,
                'name' => 'Tabungan dan Investasi untuk Generasi Muda',
                'description' => 'Modul 4: Pengenalan instrumen investasi dan membangun dana darurat.',
            ],
            [
                'order' => 5,
                'name' => 'Digitalisasi Keuangan bagi Mahasiswa',
                'description' => 'Modul 5: Navigasi era fintech, aplikasi keuangan, dan keamanannya.',
            ],
            [
                'order' => 6,
                'name' => 'Tanggung Jawab Sosial Mahasiswa dalam Keuangan',
                'description' => 'Modul 6: Berbagi nilai, donasi, dan keuangan berkelanjutan untuk masyarakat.',
            ],
        ];

        // Find an admin or a system user to act as the default teacher
        $teacher = \App\Models\User::where('role', 'admin')->first() 
                   ?? \App\Models\User::where('role', 'dosen')->first();

        $teacherId = $teacher ? $teacher->id : 1;

        foreach ($modules as $module) {
            \App\Models\Kelas::firstOrCreate(
                ['name' => $module['name']], // Search by name to prevent duplicates
                [
                    'description' => $module['description'],
                    'order' => $module['order'],
                    'dosen_id' => $teacherId,
                    'code' => 'MOD-' . $module['order'] . strtoupper(substr(uniqid(), -4)),
                    'academic_year' => date('Y') . '/' . (date('Y') + 1),
                    'semester' => 'Ganjil',
                ]
            );
        }
    }
}
