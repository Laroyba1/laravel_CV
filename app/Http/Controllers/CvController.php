<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Experience;
use Illuminate\Http\Request;

class CvController extends Controller
{
    /**
     * Menampilkan halaman CV Jonzeven La Royba dengan data dari Database.
     */
    public function index()
    {
        // Profil Biodata (dikirim ke View dari Controller)
        $profile = [
            'nama' => 'Jonzeven La Royba',
            'nim' => '5325600066',
            'prodi' => 'Teknologi Rekayasa Multimedia',
            'kampus' => 'Politeknik Elektronika Negeri Surabaya',
            'email' => 'zevgame7@email.com',
            'telepon' => '+62 813-3529-7180',
            'linkedin' => 'https://www.linkedin.com/in/jonzeven-la-royba-184762284',
            'lokasi' => 'Jember, Jawa Timur',
            'status_mahasiswa' => true,
            'role' => 'Graphic Designer · 3D Artist · 2D & 3D Animator',
            'slogan' => 'Menggabungkan kreativitas dan teknologi untuk menciptakan karya visual yang menarik, komunikatif, dan bermakna.',
            'deskripsi' => 'Saya adalah mahasiswa Teknologi Rekayasa Multimedia di Politeknik Elektronika Negeri Surabaya yang memiliki minat dan pengalaman dalam desain grafis, 3D art, motion graphics, serta animasi 2D dan 3D. Saya terbiasa membuat aset visual untuk kebutuhan branding, media sosial, animasi, dan konten digital. Saya ingin terus mengembangkan kemampuan kreatif dan teknis serta menghasilkan karya visual yang sesuai dengan kebutuhan audiens.',
        ];

        // Ambil Data Keahlian dari Database via Eloquent Model Skill
        $keahlian = Skill::where('kategori', 'bidang')->get();
        $software = Skill::where('kategori', 'software')->get();

        // Ambil Data Pengalaman dari Database via Eloquent Model Experience
        $experiences = Experience::all();

        return view('index', compact('profile', 'keahlian', 'software', 'experiences'));
    }
}
