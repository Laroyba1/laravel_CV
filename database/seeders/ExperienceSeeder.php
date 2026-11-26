<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;

class ExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $experiences = [
            [
                'perusahaan' => 'Kingblox',
                'posisi' => 'Content Creator & Graphic Designer',
                'periode' => 'Desember 2025–Sekarang',
                'logo' => 'assets/images/logo-kingblox.png',
                'detail' => [
                    'Merancang konten visual dan materi promosi media sosial.',
                    'Membuat desain sesuai identitas visual Kingblox.',
                    'Menyusun konsep dan naskah video pendek seputar Roblox.',
                ],
            ],
            [
                'perusahaan' => 'Gamelab Indonesia',
                'posisi' => '3D Generalist',
                'periode' => 'Juli–Desember 2024',
                'logo' => 'assets/images/logo-gamelab.png',
                'detail' => [
                    'Membuat model dan aset tiga dimensi untuk kebutuhan proyek.',
                    'Mengerjakan modeling, material, texturing, lighting, dan rendering.',
                    'Mengembangkan keterampilan produksi aset digital dengan Blender.',
                ],
            ],
            [
                'perusahaan' => 'Ebisee',
                'posisi' => '3D/2D Animator',
                'periode' => 'Oktober 2024–Sekarang',
                'logo' => 'assets/images/logo-ebisee.png',
                'detail' => [
                    'Intern 3D/2D Animator pada Oktober–Desember 2024.',
                    'Menjadi 3D/2D Animator sejak Januari 2025.',
                    'Membuat aset visual dan animasi sesuai kebutuhan proyek.',
                ],
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['perusahaan' => $exp['perusahaan'], 'posisi' => $exp['posisi']],
                $exp
            );
        }
    }
}
