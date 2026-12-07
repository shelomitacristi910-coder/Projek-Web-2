<?php
include 'config.php';

if (isset($_POST['simpan'])) {

    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $gaji = (int) $_POST['gaji'];

    $query = "INSERT INTO karyawan
    (nip, nama, jabatan, gaji_pokok)
    VALUES ('$nip', '$nama', '$jabatan', $gaji)";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    }

    echo "Gagal menambahkan data!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>FORM TAMBAH KARYAWAN</h2>

    <form method="POST">

        <label>NIP Karyawan</label>
        <input type="text" name="nip" required>

        <label>Nama Karyawan</label>
        <input type="text" name="nama" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" required>

        <label>Gaji Pokok</label>
        <input type="number" name="gaji" min="0" required>

        <button type="submit" name="simpan">
            Simpan Data
        </button>

    </form>

    <a href="index.php">Kembali</a>

</div>

</body>
</html>
