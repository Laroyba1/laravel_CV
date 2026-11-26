<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../koneksi.php";
$skillResult = mysqli_query($koneksi, "SELECT id, nama_skill, tingkat FROM skill ORDER BY id DESC");
$pesanResult = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesan_kontak");
$totalPesan = $pesanResult ? (int)mysqli_fetch_assoc($pesanResult)["total"] : 0;
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin | CV Jonzeven</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f5f7fb;color:#172033;font:14px Arial,sans-serif}.wrap{max-width:1050px;margin:auto;padding:32px 20px}
.top{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:26px}h1{font-size:28px;margin:0 0 7px}.muted{color:#687386;margin:0}
nav{display:flex;gap:9px;flex-wrap:wrap}a,.btn{display:inline-block;text-decoration:none;padding:10px 14px;border-radius:9px;background:#172033;color:white;border:0;cursor:pointer;font-weight:600}.light{background:#fff;color:#172033;border:1px solid #dfe4ed}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:22px}.stat,.section{background:#fff;border:1px solid #e5e9f1;border-radius:14px;padding:20px}.stat span{display:block;color:#687386;margin-bottom:8px}.stat strong{font-size:26px}
.section{margin-bottom:20px;overflow-x:auto}.sectionhead{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px}h2{font-size:18px;margin:0}table{width:100%;border-collapse:collapse;min-width:500px}th,td{text-align:left;padding:13px 10px;border-bottom:1px solid #edf0f5}th{color:#687386;font-size:12px;text-transform:uppercase}td form{display:inline}.delete{background:#fff0f0;color:#b42318}.edit{background:#eef2ff;color:#263b80}
</style></head><body><div class="wrap">
<header class="top"><div><h1>Dashboard Admin</h1><p class="muted">Halo, <?= e($_SESSION["username"] ?? "admin") ?>. Kelola konten CV di sini.</p></div>
<nav><a class="light" href="../index.php">Lihat CV</a><a href="pesan.php">Pesan Kontak (<?= $totalPesan ?>)</a><a href="logout.php">Logout</a></nav></header>
<div class="stats"><div class="stat"><span>Total keahlian</span><strong><?= mysqli_num_rows($skillResult) ?></strong></div><div class="stat"><span>Total pesan masuk</span><strong><?= $totalPesan ?></strong></div></div>
<section class="section"><div class="sectionhead"><h2>Data Keahlian</h2><a href="tambah_skill.php">+ Tambah Keahlian</a></div>
<table><thead><tr><th>ID</th><th>Nama Keahlian</th><th>Tingkat</th><th>Aksi</th></tr></thead><tbody>
<?php while ($row = mysqli_fetch_assoc($skillResult)): ?><tr><td><?= (int)$row["id"] ?></td><td><?= e($row["nama_skill"]) ?></td><td><?= e($row["tingkat"]) ?></td><td>
<a class="edit" href="edit_skill.php?id=<?= (int)$row["id"] ?>">Edit</a>
<form method="post" action="hapus_skill.php" onsubmit="return confirm('Hapus keahlian ini?')"><input type="hidden" name="id" value="<?= (int)$row["id"] ?>"><button class="btn delete" type="submit">Hapus</button></form>
</td></tr><?php endwhile; ?>
<?php if (mysqli_num_rows($skillResult) === 0): ?><tr><td colspan="4">Belum ada data keahlian.</td></tr><?php endif; ?>
</tbody></table></section>
</div></body></html>
