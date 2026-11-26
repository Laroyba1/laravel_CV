<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: dashboard.php");
    exit();
}
require_once __DIR__ . "/../koneksi.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Mendukung hash password dan akun teks biasa untuk menyesuaikan database praktikum.
    if ($user && (password_verify($password, $user["password"]) ||
        hash_equals((string)$user["password"], (string)$password))) {
        session_regenerate_id(true);
        $_SESSION["login"] = true;
        $_SESSION["username"] = $user["username"];
        header("Location: dashboard.php");
        exit();
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin | CV Jonzeven</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f6fb;color:#172033;font:15px Arial,sans-serif}
.panel{width:min(420px,92vw);background:#fff;border:1px solid #e6e9f0;border-radius:18px;padding:34px;box-shadow:0 18px 50px #15213a12}
h1{font-size:25px;margin:0 0 8px}.muted{color:#697386;margin:0 0 24px;line-height:1.5}
label{display:block;font-size:13px;font-weight:700;margin:15px 0 7px}input{width:100%;padding:12px 13px;border:1px solid #d9deea;border-radius:9px;font-size:15px}
button{width:100%;margin-top:22px;padding:13px;border:0;border-radius:9px;background:#172033;color:white;font-weight:700;cursor:pointer}
.error{padding:11px 12px;background:#fff0f0;color:#b42318;border-radius:8px;margin-bottom:14px}.small{font-size:12px;color:#8a93a5;margin-top:20px}
</style></head>
<body><main class="panel">
<h1>Admin CV</h1><p class="muted">Masuk untuk mengelola keahlian dan pesan kontak.</p>
<?php if ($error !== ""): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<label for="username">Username</label><input id="username" name="username" required autocomplete="username">
<label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password">
<button type="submit">Masuk ke Dashboard</button>
</form><p class="small">CV / Portofolio Jonzeven La Royba</p>
</main></body></html>
