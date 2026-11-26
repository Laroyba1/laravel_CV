<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../koneksi.php";
$result = mysqli_query($koneksi, "SELECT id, nama, email, pesan, tanggal FROM pesan_kontak ORDER BY id DESC");
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pesan Kontak</title>
<style>body{margin:0;background:#f5f7fb;color:#172033;font:14px Arial}.wrap{max-width:1000px;margin:auto;padding:30px 18px}.head{display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap}a{display:inline-block;padding:10px 14px;border-radius:8px;background:#172033;color:white;text-decoration:none}.card{background:white;border:1px solid #e5e9f1;border-radius:12px;padding:18px;margin-top:14px;overflow-wrap:anywhere}.muted{color:#687386;font-size:13px}.message{white-space:pre-wrap;line-height:1.6}</style></head><body><main class="wrap"><div class="head"><div><h1>Pesan Kontak</h1><p class="muted">Pesan dari formulir kontak CV.</p></div><a href="dashboard.php">Kembali ke Dashboard</a></div>
<?php if(mysqli_num_rows($result)===0): ?><div class="card">Belum ada pesan masuk.</div><?php endif; ?>
<?php while($row=mysqli_fetch_assoc($result)): ?><article class="card"><strong><?= e($row["nama"]) ?></strong> <span class="muted">(<?= e($row["email"]) ?>)</span><p class="muted"><?= e($row["tanggal"]) ?></p><div class="message"><?= e($row["pesan"]) ?></div></article><?php endwhile; ?>
</main></body></html>
