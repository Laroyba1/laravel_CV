<?php include_once __DIR__ . "/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Daftar Pesan Masuk</title>
</head>
<body>
 <h1>Daftar Pesan Masuk</h1>
 <?php
 if (!empty($koneksi)) {
     $query = "SELECT * FROM pesan_kontak ORDER BY id DESC";
     $hasil = mysqli_query($koneksi, $query);
     if ($hasil) {
         while ($baris = mysqli_fetch_assoc($hasil)):
 ?>
 <p>
 <strong><?= $baris['nama'] ?></strong> (<?= $baris['email'] ?>) — <?= $baris['tanggal'] ?><br>
 <?= $baris['pesan'] ?>
 </p>
 <hr>
 <?php 
         endwhile;
     }
 } else {
     echo "<p>Database belum terhubung.</p>";
 }
 ?>
</body>
</html>