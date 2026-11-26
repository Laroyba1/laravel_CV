<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../koneksi.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM skill WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}
header("Location: dashboard.php");
exit();
?>
