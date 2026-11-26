<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            // Keahlian bidang
            [
                'nama' => 'Graphic Design',
                'kategori' => 'bidang',
                'deskripsi' => 'Desain visual dan materi promosi.',
                'tingkat' => 'Mahir',
            ],
            [
                'nama' => 'Branding',
                'kategori' => 'bidang',
                'deskripsi' => 'Identitas dan konsistensi visual.',
                'tingkat' => 'Mahir',
            ],
            [
                'nama' => '3D Modeling',
                'kategori' => 'bidang',
                'deskripsi' => 'Pemodelan aset dan objek 3D.',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => 'Texturing',
                'kategori' => 'bidang',
                'deskripsi' => 'Material dan tekstur untuk aset 3D.',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => '2D & 3D Animation',
                'kategori' => 'bidang',
                'deskripsi' => 'Animasi untuk berbagai kebutuhan.',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => 'Motion Graphics',
                'kategori' => 'bidang',
                'deskripsi' => 'Gerak visual untuk konten digital.',
                'tingkat' => 'Menengah',
            ],
            // Software
            [
                'nama' => 'Blender',
                'kategori' => 'software',
                'deskripsi' => 'Software 3D Creation Suite',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => 'Adobe Photoshop',
                'kategori' => 'software',
                'deskripsi' => 'Digital Imaging & Graphic Design',
                'tingkat' => 'Mahir',
            ],
            [
                'nama' => 'Adobe After Effects',
                'kategori' => 'software',
                'deskripsi' => 'Motion Graphics & Visual Effects',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => 'CorelDRAW',
                'kategori' => 'software',
                'deskripsi' => 'Vector Illustration',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => 'Figma',
                'kategori' => 'software',
                'deskripsi' => 'UI/UX Design',
                'tingkat' => 'Menengah',
            ],
            [
                'nama' => 'Capcut',
                'kategori' => 'software',
                'deskripsi' => 'Video Editing',
                'tingkat' => 'Mahir',
            ],
            [
                'nama' => 'Unreal Engine',
                'kategori' => 'software',
                'deskripsi' => 'Real-Time 3D Creation',
                'tingkat' => 'Pemula',
            ],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['nama' => $skill['nama'], 'kategori' => $skill['kategori']],
                $skill
            );
        }
    }
}
