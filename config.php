<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_penggajian"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi Database Berhasil!";
?>