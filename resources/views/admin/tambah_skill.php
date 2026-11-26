<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../koneksi.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_skill"] ?? "");
    $tingkat = trim($_POST["tingkat"] ?? "");
    if ($nama === "" || $tingkat === "") {
        $error = "Semua kolom wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO skill (nama_skill, tingkat) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nama, $tingkat);
        mysqli_stmt_execute($stmt);
        header("Location: dashboard.php"); exit();
    }
}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Keahlian</title>
<style>body{font:15px Arial;background:#f5f7fb;color:#172033;margin:0;padding:30px}.panel{max-width:560px;margin:auto;background:white;border:1px solid #e5e9f1;border-radius:16px;padding:26px}h1{margin-top:0}label{display:block;margin:18px 0 7px;font-weight:bold}input,select{width:100%;padding:12px;border:1px solid #d9deea;border-radius:8px}button,a{display:inline-block;margin-top:20px;padding:11px 15px;border:0;border-radius:8px;text-decoration:none;background:#172033;color:white;cursor:pointer}.back{background:#edf0f6;color:#172033}.error{color:#b42318}</style></head><body><main class="panel"><h1>Tambah Keahlian</h1><?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post"><label for="nama_skill">Nama Keahlian</label><input id="nama_skill" name="nama_skill" required value="<?= e($_POST["nama_skill"] ?? "") ?>">
<label for="tingkat">Tingkat</label><select id="tingkat" name="tingkat" required><option value="">Pilih tingkat</option><?php foreach(["Pemula","Menengah","Mahir","Ahli"] as $t): ?><option value="<?= e($t) ?>" <?= (($_POST["tingkat"]??"")===$t)?"selected":"" ?>><?= e($t) ?></option><?php endforeach; ?></select>
<button type="submit">Simpan</button><a class="back" href="dashboard.php">Kembali</a></form></main></body></html>
