@php
$nama = $profile['nama'] ?? "Jonzeven La Royba";
$nim = $profile['nim'] ?? "5325600066";
$prodi = $profile['prodi'] ?? "Teknologi Rekayasa Multimedia";
$email = $profile['email'] ?? "zevgame7@email.com";
$deskripsi = $profile['deskripsi'] ?? ("Saya adalah mahasiswa " . $prodi . " di Politeknik Elektronika Negeri Surabaya yang memiliki minat dan pengalaman dalam desain grafis, 3D art, motion graphics, serta animasi 2D dan 3D. Saya terbiasa membuat aset visual untuk kebutuhan branding, media sosial, animasi, dan konten digital. Saya ingin terus mengembangkan kemampuan kreatif dan teknis serta menghasilkan karya visual yang sesuai dengan kebutuhan audiens.");
$status = $profile['status_mahasiswa'] ?? true;
$fallbackSkills = [
    "Blender",
    "Adobe Photoshop",
    "Adobe After Effects",
    "CorelDRAW",
    "Figma",
    "Capcut",
    "Unreal Engine",
];
if (!function_exists('greeting')) {
    function greeting($nama)
    {
        return "Halo, saya " . $nama;
    }
}
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="CV dan portofolio {{ $nama }}, Graphic Designer, 3D Artist, serta 2D dan 3D Animator.">
  <title>CV {{ $nama }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
  <header class="site-header">
    <nav class="navbar container" aria-label="Navigasi utama">
      <a class="brand" href="#beranda">{{ $nama }} - {{ $nim }}</a>
      <div class="nav-actions">
        <button id="btnTema" class="control-button" type="button" aria-pressed="false">Mode Gelap</button>
        <button id="btnMenu" class="control-button menu-button" type="button" aria-controls="menuNavigasi" aria-expanded="false" aria-label="Buka menu navigasi">☰</button>
      </div>
      <ul class="nav-links" id="menuNavigasi">
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="#pendidikan">Pendidikan</a></li>
        <li><a href="#pengalaman">Pengalaman</a></li>
        <li><a href="#keahlian">Keahlian</a></li>
        <li><a href="#prestasi">Prestasi</a></li>
        <li><a href="#kontak">Kontak</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section id="beranda" class="hero container section-card">
      <div class="hero-decoration" aria-hidden="true"></div>
      <div class="hero-copy">
        <h2>{{ greeting($nama) }}</h2>
        <h1 id="header-title">{{ $nama }}</h1>
        <p class="hero-role">{{ $profile['role'] ?? 'Graphic Designer · 3D Artist · 2D & 3D Animator' }}{{ $status ? ' · Mahasiswa Aktif' : ' · Bukan Mahasiswa Aktif' }}</p>
        <p class="hero-description">
          {{ $profile['slogan'] ?? 'Menggabungkan kreativitas dan teknologi untuk menciptakan karya visual yang menarik, komunikatif, dan bermakna.' }}
        </p>
        <a class="button" href="#pengalaman">Lihat Pengalaman</a>
      </div>

      <div class="profile-frame">
        <img src="{{ asset('assets/images/profile.jpg') }}" alt="Foto profil {{ $nama }}">
      </div>
    </section>

    <section id="tentang" class="content-section container">
      <div class="section-heading">
        <p class="eyebrow">Tentang saya</p>
        <h2>Tentang Saya</h2>
      </div>
      <p class="highlight about-text">
        {{ $deskripsi }}
      </p>
    </section>

    <section id="pendidikan" class="content-section container">
      <div class="section-heading">
        <p class="eyebrow">Riwayat akademik</p>
        <h2>Pendidikan</h2>
      </div>

      <div class="education-grid">
        <article class="info-card education-card">
          <div class="logo-box">
            <img src="{{ asset('assets/images/logo-smkn2-jember.webp') }}" alt="Logo SMKN 2 Jember">
          </div>
          <div>
            <p class="card-year">2021–2024</p>
            <h3>SMKN 2 Jember</h3>
            <p class="card-subtitle">Desain Komunikasi Visual</p>
            <button class="accordion-toggle control-button" type="button" aria-expanded="false" aria-controls="detail-1">Lihat detail</button>
            <div class="accordion-detail" id="detail-1" hidden><p>
              Mempelajari desain grafis, komunikasi visual, branding,
              ilustrasi, dan produksi media kreatif.
            </p></div>
          </div>
        </article>

        <article class="info-card education-card">
          <div class="logo-box">
            <img src="{{ asset('assets/images/logo-pens.png') }}" alt="Logo Politeknik Elektronika Negeri Surabaya">
          </div>
          <div>
            <p class="card-year">2025–2029</p>
            <h3>Politeknik Elektronika Negeri Surabaya</h3>
            <p class="card-subtitle">Sarjana Terapan {{ $prodi }}</p>
            <button class="accordion-toggle control-button" type="button" aria-expanded="false" aria-controls="detail-2">Lihat detail</button>
            <div class="accordion-detail" id="detail-2" hidden><p>
              Mempelajari desain multimedia, animasi, pemodelan 3D,
              pengembangan konten digital, dan teknologi kreatif.
            </p></div>
          </div>
        </article>
      </div>
    </section>

    <section id="pengalaman" class="content-section container">
      <div class="section-heading">
        <p class="eyebrow">Perjalanan profesional</p>
        <h2>Pengalaman</h2>
      </div>

      <div class="experience-list">
        @if(isset($experiences) && $experiences->count() > 0)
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
              <button class="accordion-toggle control-button" type="button" aria-expanded="false" aria-controls="detail-exp-{{ $exp->id ?? $index }}">Lihat detail</button>
              <div class="accordion-detail" id="detail-exp-{{ $exp->id ?? $index }}" hidden>
                <ul>
                  @if(is_array($exp->detail))
                    @foreach($exp->detail as $item)
                      <li>{{ $item }}</li>
                    @endforeach
                  @else
                    <li>{{ $exp->detail }}</li>
                  @endif
                </ul>
              </div>
            </article>
          @endforeach
        @else
          <article class="info-card experience-card">
            <div class="logo-box">
              <img src="{{ asset('assets/images/logo-kingblox.png') }}" alt="Logo Kingblox">
            </div>
            <div class="experience-main">
              <p class="card-year">Desember 2025–Sekarang</p>
              <h3>Kingblox</h3>
              <p class="card-subtitle">Content Creator &amp; Graphic Designer</p>
            </div>
            <button class="accordion-toggle control-button" type="button" aria-expanded="false" aria-controls="detail-3">Lihat detail</button>
            <div class="accordion-detail" id="detail-3" hidden><ul>
              <li>Merancang konten visual dan materi promosi media sosial.</li>
              <li>Membuat desain sesuai identitas visual Kingblox.</li>
              <li>Menyusun konsep dan naskah video pendek seputar Roblox.</li>
            </ul></div>
          </article>
        @endif
      </div>
    </section>

    <section id="keahlian" class="content-section container">
      <div class="section-heading">
        <p class="eyebrow">Kemampuan</p>
        <h2>Keahlian</h2>
      </div>

      <div class="skills-grid">
        @if(isset($keahlian) && $keahlian->count() > 0)
          @foreach($keahlian as $skill)
            <div class="skill-card" role="button" tabindex="0" aria-pressed="false">
              <h3>{{ $skill->nama }}</h3>
              <p>{{ $skill->deskripsi }}</p>
            </div>
          @endforeach
        @else
          <div class="skill-card" role="button" tabindex="0" aria-pressed="false"><h3>Graphic Design</h3><p>Desain visual dan materi promosi.</p></div>
          <div class="skill-card" role="button" tabindex="0" aria-pressed="false"><h3>Branding</h3><p>Identitas dan konsistensi visual.</p></div>
          <div class="skill-card" role="button" tabindex="0" aria-pressed="false"><h3>3D Modeling</h3><p>Pemodelan aset dan objek 3D.</p></div>
          <div class="skill-card" role="button" tabindex="0" aria-pressed="false"><h3>Texturing</h3><p>Material dan tekstur untuk aset 3D.</p></div>
          <div class="skill-card" role="button" tabindex="0" aria-pressed="false"><h3>2D &amp; 3D Animation</h3><p>Animasi untuk berbagai kebutuhan.</p></div>
          <div class="skill-card" role="button" tabindex="0" aria-pressed="false"><h3>Motion Graphics</h3><p>Gerak visual untuk konten digital.</p></div>
        @endif
      </div>

      <div class="software-box">
        <h3>Software</h3>
        <div class="software-list">
          @if(isset($software) && $software->count() > 0)
            @foreach ($software as $item)
              <span>{{ $item->nama }}</span>
            @endforeach
          @else
            @foreach ($fallbackSkills as $skill)
              <span>{{ $skill }}</span>
            @endforeach
          @endif
        </div>
      </div>
    </section>

    <section id="prestasi" class="content-section container">
      <div class="section-heading">
        <p class="eyebrow">Pencapaian</p>
        <h2>Prestasi &amp; Sertifikasi</h2>
      </div>

      <div class="achievement-grid">
        <article class="achievement-card">
          <span class="achievement-number">01</span>
          <p class="card-year">2026</p>
          <h3>Juara 1 KMIPN</h3>
          <p>Bidang E-Government.</p>
        </article>
        <article class="achievement-card">
          <span class="achievement-number">02</span>
          <p class="card-year">2024</p>
          <h3>Juara 1 3D Photography</h3>
          <p>Immersive Fiesta 2024.</p>
        </article>
        <article class="achievement-card">
          <span class="achievement-number">03</span>
          <p class="card-year">2023</p>
          <h3>Juara 3 Design Packaging</h3>
          <p>Expo Pekan Ilmiah Mahasiswa, Politeknik Negeri Jember.</p>
        </article>
      </div>

      <div class="certificate-list">
        <article class="certificate-card">
          <div><p class="card-year">2024</p><h3>Menguasai 3D Material dan Texturing</h3></div>
          <strong>Nilai 87,5</strong>
        </article>
        <article class="certificate-card">
          <div><p class="card-year">2023</p><h3>3D Modeling</h3></div>
          <strong>Nilai 93,7</strong>
        </article>
        <article class="certificate-card">
          <div><p class="card-year">2023</p><h3>On Boarding Kelas Industri Gamelab</h3></div>
          <strong>Nilai 91,1</strong>
        </article>
        <article class="certificate-card">
          <div><p class="card-year">2023</p><h3>Lomba Desain Poster Digital</h3></div>
          <strong>Peserta</strong>
        </article>
      </div>
    </section>

    <section id="kontak" class="content-section container">
      <div class="section-heading">
        <p class="eyebrow">Hubungi saya</p>
        <h2>Kontak</h2>
      </div>

      <address class="contact-grid">
        <a href="mailto:{{ $email }}">
          <span>Email</span>
          <strong>{{ $email }}</strong>
        </a>
        <a href="tel:+6281335297180">
          <span>Telepon</span>
          <strong>+62 813-3529-7180</strong>
        </a>
        <a href="https://www.linkedin.com/in/jonzeven-la-royba-184762284" target="_blank" rel="noopener noreferrer">
          <span>LinkedIn</span>
          <strong>{{ $nama }}</strong>
        </a>
        <div>
          <span>Lokasi</span>
          <strong>Jember, Jawa Timur</strong>
        </div>
      </address>

      <form id="formKontak" class="contact-form" action="" method="GET" novalidate>
        <h3>Kirim Pesan</h3>
        <p>Isi formulir berikut untuk mencoba fitur kontak. Pengiriman ini berupa simulasi.</p>

        <label for="nama">Nama</label>
        <input 
            id="nama" 
            name="nama" 
            type="text" 
            autocomplete="name" 
            required 
            aria-describedby="errorNama"
        >
        <span id="errorNama" class="field-error" aria-live="polite"></span>

        <label for="email">Email</label>
        <input 
            id="email" 
            name="email" 
            type="email" 
            autocomplete="email" 
            required 
            aria-describedby="errorEmail"
        >
        <span id="errorEmail" class="field-error" aria-live="polite"></span>

        <label for="pesan">Pesan</label>
        <textarea 
            id="pesan" 
            name="pesan" 
            rows="4" 
            required 
            aria-describedby="errorPesan"
        ></textarea>
        <span id="errorPesan" class="field-error" aria-live="polite"></span>

        <button type="submit" class="button">Kirim Pesan</button>

        <p id="statusForm" role="status" aria-live="polite"></p>
      </form>

      @if(request()->has('nama'))
        <p>Halo, {{ request('nama') }}! Pesan Anda berhasil diterima.</p>
        <p>Email: {{ request('email') }}</p>
        <p>Pesan: {{ request('pesan') }}</p>
      @else
        <p>Silakan isi formulir di atas untuk mengirim pesan.</p>
      @endif
    </section>
  </main>

  <footer class="site-footer container">
    <p>© 2026 {{ $nama }}.</p>
    <p>Berkarya · Belajar · Bertumbuh</p>
  </footer>
  <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
