<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../koneksi.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { header("Location: dashboard.php"); exit(); }
$stmt = mysqli_prepare($koneksi, "SELECT nama_skill, tingkat FROM skill WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$row) { header("Location: dashboard.php"); exit(); }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_skill"] ?? "");
    $tingkat = trim($_POST["tingkat"] ?? "");
    if ($nama === "" || $tingkat === "") $error = "Semua kolom wajib diisi.";
    else {
        $update = mysqli_prepare($koneksi, "UPDATE skill SET nama_skill = ?, tingkat = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "ssi", $nama, $tingkat, $id);
        mysqli_stmt_execute($update);
        header("Location: dashboard.php"); exit();
    }
}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Keahlian</title>
<style>body{font:15px Arial;background:#f5f7fb;color:#172033;margin:0;padding:30px}.panel{max-width:560px;margin:auto;background:white;border:1px solid #e5e9f1;border-radius:16px;padding:26px}h1{margin-top:0}label{display:block;margin:18px 0 7px;font-weight:bold}input,select{width:100%;padding:12px;border:1px solid #d9deea;border-radius:8px}button,a{display:inline-block;margin-top:20px;padding:11px 15px;border:0;border-radius:8px;text-decoration:none;background:#172033;color:white;cursor:pointer}.back{background:#edf0f6;color:#172033}.error{color:#b42318}</style></head><body><main class="panel"><h1>Edit Keahlian</h1><?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post"><label for="nama_skill">Nama Keahlian</label><input id="nama_skill" name="nama_skill" required value="<?= e($_POST["nama_skill"] ?? $row["nama_skill"]) ?>">
<label for="tingkat">Tingkat</label><select id="tingkat" name="tingkat" required><?php foreach(["Pemula","Menengah","Mahir","Ahli"] as $t): ?><option value="<?= e($t) ?>" <?= (($_POST["tingkat"]??$row["tingkat"])===$t)?"selected":"" ?>><?= e($t) ?></option><?php endforeach; ?></select>
<button type="submit">Simpan Perubahan</button><a class="back" href="dashboard.php">Batal</a></form></main></body></html>
