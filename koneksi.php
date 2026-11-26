<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_cv";

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = @mysqli_connect($host, $user, $password, $database);
if ($koneksi) {
    mysqli_set_charset($koneksi, "utf8mb4");
}
?>