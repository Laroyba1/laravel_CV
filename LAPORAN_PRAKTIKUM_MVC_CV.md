# LAPORAN PRAKTIKUM PEMROGRAMAN WEB
## IMPLEMENTASI MODEL-VIEW-CONTROLLER (MVC), DATABASE MIGRATION, DAN ELOQUENT ORM PADA APLIKASI CV PORTOFOLIO

---

### IDENTITAS MAHASISWA
* **Nama Mahasiswa** : Jonzeven La Royba
* **NIM** : 5325600066
* **Program Studi** : Sarjana Terapan Teknologi Rekayasa Multimedia (TRM)
* **Jurusan** : Teknologi Multimedia Kreatif
* **Perguruan Tinggi** : Politeknik Elektronika Negeri Surabaya (PENS)
* **Tahun Akademik** : 2026/2027

---

## I. TUJUAN PRAKTIKUM
1. Memahami konsep dan implementasi pola arsitektur **Model-View-Controller (MVC)** pada framework Laravel.
2. Mampu merancang dan mengeksekusi **Database Migration** untuk membuat skema tabel secara terstruktur dan terversi.
3. Mampu mengimplementasikan **Eloquent ORM** untuk merepresentasikan tabel database menjadi objek Model.
4. Mampu menggunakan fitur **Database Seeder** untuk melakukan pengisian data awal (*data seeding*) secara otomatis.
5. Mampu menghubungkan **Controller** dengan Model untuk mengambil data dari database, lalu mengirimkannya (*inject*) ke template **Blade View**.
6. Menampilkan data keahlian (*skills*) dan riwayat pengalaman (*experiences*) secara dinamis dari database ke antarmuka web CV tanpa merusak tampilan CSS dan interaktivitas JavaScript yang telah ada.

---

## II. DASAR TEORI

### 2.1 Arsitektur Model-View-Controller (MVC)
MVC adalah pola desain perangkat lunak yang memisahkan aplikasi ke dalam tiga komponen utama:
- **Model**: Bertanggung jawab atas pengelolaan data, logika bisnis, dan interaksi langsung dengan database melalui *Active Record* atau ORM.
- **View**: Bertanggung jawab untuk menyajikan antarmuka pengguna (*User Interface*) dan menampilkan data kepada pengguna menggunakan template engine (Blade pada Laravel).
- **Controller**: Bertindak sebagai penghubung dan pengendali alur aplikasi, menerima permintaan HTTP dari rute (*route*), berinteraksi dengan Model untuk memproses data, dan memilih View mana yang akan dirender.

### 2.2 Laravel Migration
Migration berfungsi seperti sistem kendali versi (*version control*) untuk skema basis data. Migration memungkinkan pengembang mendefinisikan struktur tabel menggunakan kode PHP tanpa perlu menulis query SQL manual (`CREATE TABLE`), sehingga mempermudah kolaborasi tim dan reproduksibilitas skema database.

### 2.3 Eloquent ORM
Eloquent adalah Object-Relational Mapper bawaan Laravel yang menyediakan antarmuka berorientasi objek yang elegan untuk berinteraksi dengan tabel database. Setiap tabel basis data memiliki "Model" terkait yang digunakan untuk melakukan operasi CRUD (*Create, Read, Update, Delete*).

### 2.4 Database Seeding
Seeder memungkinkan pengisian basis data dengan data dummy atau data inisial secara otomatis menggunakan perintah CLI, mempercepat proses pengujian dan penyusunan prototipe aplikasi.

---

## III. ALAT DAN BAHAN
1. **Perangkat Lunak**:
   - PHP versi 8.2+
   - Laravel Framework versi 12.x
   - SQLite Database Engine
   - Web Server (PHP Built-in Server / Artisan Serve)
   - Web Browser (Google Chrome / Mozilla Firefox)
2. **Aset Proyek**:
   - Aset CSS (`assets/css/style.css`)
   - Aset JavaScript (`assets/js/script.js`)
   - Aset Gambar dan Foto Profil (`assets/images/*`)

---

## IV. LANGKAH-LANGKAH PRAKTIKUM

### 4.1 Pembuatan Model, Migration, dan Seeder
Langkah awal adalah membuat Model, file migrasi skema tabel, dan file seeder secara bersamaan menggunakan perintah Artisan:

```bash
php artisan make:model Skill -m -s
php artisan make:model Experience -m -s
php artisan make:controller CvController
```

Perintah di atas secara otomatis menghasilkan berkas:
1. `app/Models/Skill.php` & `database/migrations/*_create_skills_table.php` & `database/seeders/SkillSeeder.php`
2. `app/Models/Experience.php` & `database/migrations/*_create_experiences_table.php` & `database/seeders/ExperienceSeeder.php`
3. `app/Http/Controllers/CvController.php`

---

### 4.2 Perancangan Skema Database (Migration)

#### a. Migrasi Tabel `skills`
File: `database/migrations/2026_11_23_065404_create_skills_table.php`
Tabel ini dirancang untuk menampung dua kategori keahlian, yaitu keahlian bidang dan software pendukung:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->default('bidang'); // 'bidang' atau 'software'
            $table->string('deskripsi')->nullable();
            $table->string('tingkat')->nullable(); // 'Pemula', 'Menengah', 'Mahir', 'Ahli'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
```

#### b. Migrasi Tabel `experiences`
File: `database/migrations/2026_11_23_065405_create_experiences_table.php`
Tabel ini menyimpan data riwayat pekerjaan/proyek, termasuk array detail kegiatan yang disimpan dalam format JSON:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('perusahaan');
            $table->string('posisi');
            $table->string('periode');
            $table->string('logo')->nullable();
            $table->json('detail')->nullable(); // Menyimpan poin rincian kegiatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
```

---

### 4.3 Konfigurasi Eloquent Model

#### a. Model `Skill`
File: `app/Models/Skill.php`
Mendefinisikan atribut yang diizinkan untuk diisi secara massal (*mass assignable*):

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'tingkat',
    ];
}
```

#### b. Model `Experience`
File: `app/Models/Experience.php`
Menambahkan fitur *attribute casting* agar kolom JSON `detail` secara otomatis diubah menjadi tipe data `array` PHP saat diakses:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'perusahaan',
        'posisi',
        'periode',
        'logo',
        'detail',
    ];

    protected $casts = [
        'detail' => 'array',
    ];
}
```

---

### 4.4 Pengisian Data Awal (Database Seeder)

#### a. File `SkillSeeder.php`
Mengisi 13 data keahlian (6 keahlian bidang visual dan 7 perangkat lunak kreatif):
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Keahlian Bidang
            ['nama' => 'Graphic Design', 'kategori' => 'bidang', 'deskripsi' => 'Desain visual dan materi promosi.', 'tingkat' => 'Mahir'],
            ['nama' => 'Branding', 'kategori' => 'bidang', 'deskripsi' => 'Identitas dan konsistensi visual.', 'tingkat' => 'Mahir'],
            ['nama' => '3D Modeling', 'kategori' => 'bidang', 'deskripsi' => 'Pemodelan aset dan objek 3D.', 'tingkat' => 'Menengah'],
            ['nama' => 'Texturing', 'kategori' => 'bidang', 'deskripsi' => 'Material dan tekstur untuk aset 3D.', 'tingkat' => 'Menengah'],
            ['nama' => '2D & 3D Animation', 'kategori' => 'bidang', 'deskripsi' => 'Animasi untuk berbagai kebutuhan.', 'tingkat' => 'Menengah'],
            ['nama' => 'Motion Graphics', 'kategori' => 'bidang', 'deskripsi' => 'Gerak visual untuk konten digital.', 'tingkat' => 'Menengah'],
            // Software Pendukung
            ['nama' => 'Blender', 'kategori' => 'software', 'deskripsi' => 'Software 3D Creation Suite', 'tingkat' => 'Menengah'],
            ['nama' => 'Adobe Photoshop', 'kategori' => 'software', 'deskripsi' => 'Digital Imaging & Graphic Design', 'tingkat' => 'Mahir'],
            ['nama' => 'Adobe After Effects', 'kategori' => 'software', 'deskripsi' => 'Motion Graphics & Visual Effects', 'tingkat' => 'Menengah'],
            ['nama' => 'CorelDRAW', 'kategori' => 'software', 'deskripsi' => 'Vector Illustration', 'tingkat' => 'Menengah'],
            ['nama' => 'Figma', 'kategori' => 'software', 'deskripsi' => 'UI/UX Design', 'tingkat' => 'Menengah'],
            ['nama' => 'Capcut', 'kategori' => 'software', 'deskripsi' => 'Video Editing', 'tingkat' => 'Mahir'],
            ['nama' => 'Unreal Engine', 'kategori' => 'software', 'deskripsi' => 'Real-Time 3D Creation', 'tingkat' => 'Pemula'],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['nama' => $skill['nama'], 'kategori' => $skill['kategori']],
                $skill
            );
        }
    }
}
```

#### b. File `ExperienceSeeder.php`
Mengisi data riwayat kerja profesional di Kingblox, Gamelab Indonesia, dan Ebisee:
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;

class ExperienceSeeder extends Seeder
{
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
```

#### c. Eksekusi Migrasi dan Seeding
Dijalankan melalui terminal CLI:
```bash
php artisan migrate
php artisan db:seed
```

---

### 4.5 Pembuatan Controller dan Konfigurasi Routing

#### a. Controller `CvController`
File: `app/Http/Controllers/CvController.php`
Berfungsi mengambil data dari Model `Skill` dan `Experience` serta menyatukannya dengan data profil untuk dikirimkan ke view:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Experience;
use Illuminate\Http\Request;

class CvController extends Controller
{
    public function index()
    {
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
            'deskripsi' => 'Saya adalah mahasiswa Teknologi Rekayasa Multimedia di Politeknik Elektronika Negeri Surabaya...',
        ];

        // Query ke database via Eloquent Model
        $keahlian = Skill::where('kategori', 'bidang')->get();
        $software = Skill::where('kategori', 'software')->get();
        $experiences = Experience::all();

        return view('index', compact('profile', 'keahlian', 'software', 'experiences'));
    }
}
```

#### b. Konfigurasi Rute Web
File: `routes/web.php`
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;

Route::get('/', [CvController::class, 'index'])->name('cv.index');
Route::get('/cv', [CvController::class, 'index'])->name('cv.alias');
```

---

### 4.6 Pembaruan Blade View (`index.blade.php`)

File: `resources/views/index.blade.php`
Mengubah bagian perulangan statis menjadi dinamis dari variabel database yang dikirimkan Controller:

```html
<!-- Rendering Data Pengalaman secara Dinamis -->
<div class="experience-list">
  @foreach($experiences as $index => $exp)
    <article class="info-card experience-card">
      <div class="logo-box">
        <img src="{{ asset($exp->logo) }}" alt="Logo {{ $exp->perusahaan }}">
      </div>
      <div class="experience-main">
        <p class="card-year">{{ $exp->periode }}</p>
        <h3>{{ $exp->perusahaan }}</h3>
        <p class="card-subtitle">{{ $exp->posisi }}</p>
      </div>
      <button class="accordion-toggle control-button" type="button" aria-expanded="false" aria-controls="detail-exp-{{ $exp->id }}">Lihat detail</button>
      <div class="accordion-detail" id="detail-exp-{{ $exp->id }}" hidden>
        <ul>
          @foreach($exp->detail as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ul>
      </div>
    </article>
  @endforeach
</div>

<!-- Rendering Data Keahlian secara Dinamis -->
<div class="skills-grid">
  @foreach($keahlian as $skill)
    <div class="skill-card" role="button" tabindex="0" aria-pressed="false">
      <h3>{{ $skill->nama }}</h3>
      <p>{{ $skill->deskripsi }}</p>
    </div>
  @endforeach
</div>

<!-- Rendering Software secara Dinamis -->
<div class="software-box">
  <h3>Software</h3>
  <div class="software-list">
    @foreach ($software as $item)
      <span>{{ $item->nama }}</span>
    @endforeach
  </div>
</div>
```

---

## V. HASIL DAN PEMBAHASAN

### 5.1 Verifikasi Status Rute dan Basis Data
Berdasarkan pengujian eksekusi rute dan basis data pada lingkungan lokal:
1. **Status HTTP**: `GET /` mengembalikan kode status **`200 OK`**.
2. **Kueri Data Model**:
   - Model `Skill` berhasil memuat **13 entitas** (6 keahlian bidang dan 7 software).
   - Model `Experience` berhasil memuat **3 entitas** (Kingblox, Gamelab Indonesia, Ebisee).
3. **Penyajian Data Dinamis**:
   - Kartu pengalaman kerja terisi otomatis dengan logo yang tersambung melalui fungsi `asset()`.
   - Tombol akordeon interaktif ("Lihat detail") tetap berfungsi normal karena ID unik (`detail-exp-{id}`) dihubungkan secara tepat dengan kontrol JavaScript.
   - Fitur dark mode, validasi formulir kontak sisi klien, dan navigasi responsif tetap berjalan tanpa gangguan.

### 5.2 Perbandingan Sebelum dan Sesudah MVC
| Aspek | Sebelum (PHP Prosedural Native) | Sesudah (Laravel MVC) |
| :--- | :--- | :--- |
| **Pola Arsitektur** | Tercampur dalam satu file `index.php` (logika, kueri database, dan HTML menyatu) | Terpisah rapi: Model (Database), View (Blade), Controller (Alur Logika) |
| **Skema Database** | File `.sql` dieksekusi manual melalui phpMyAdmin | Terstruktur dan terotomatisasi melalui Laravel Migration |
| **Pengisian Data** | Input manual via GUI database | Terotomatisasi dan terdokumentasi via Laravel Seeder |
| **Akses Database** | Fungsi native `mysqli_query` rentan error koneksi | Menggunakan Eloquent ORM yang aman, ekspresif, dan berorientasi objek |
| **Pemeliharaan Kode** | Sulit dikembangkan karena file panjang dan padat | Sangat mudah dikembangkan (*modular* dan *maintainable*) |

---

## VI. KESIMPULAN
1. Konversi aplikasi CV portofolio ke pola arsitektur **Model-View-Controller (MVC)** pada Laravel berhasil dilakukan tanpa mengubah tampilan visual (HTML & CSS) maupun fungsionalitas interaktif JavaScript.
2. Penggunaan **Migration** dan **Seeder** sangat mempermudah standarisasi skema basis data serta pengisian data awal secara cepat dan konsisten.
3. Fitur **Eloquent ORM** dengan teknik *attribute casting* (`'detail' => 'array'`) mempermudah manipulasi data kompleks seperti daftar poin kegiatan tanpa memerlukan pemrosesan JSON manual pada level tampilan.
4. Pemisahan logika aplikasi ke dalam **CvController** dan tampilan ke dalam **Blade View** menghasilkan kode yang bersih, mudah diuji, dan memenuhi kaidah rekayasa perangkat lunak modern.
