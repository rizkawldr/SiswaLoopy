<?php
date_default_timezone_set("Asia/Jakarta");

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_sekolah";

$db = mysqli_connect($host, $user, $password, $database);

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
