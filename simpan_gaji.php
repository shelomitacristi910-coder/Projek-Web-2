<?php
include 'config.php';

if (isset($_POST['simpan'])) {

    $id = (int) $_POST['id'];
    $tanggal = date('Y-m-d');

    // Ambil data gaji dari database
    $stmt = mysqli_prepare($conn,
        "SELECT gaji_pokok FROM karyawan WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $karyawan = mysqli_fetch_assoc($hasil);

    if (!$karyawan) {
        die("Karyawan tidak ditemukan!");
    }

    // Hitung ulang gaji di server
    $gaji = (int) $karyawan['gaji_pokok'];
    $tunjangan = (int) ($gaji * 10 / 100);
    $potongan = (int) ($gaji * 5 / 100);
    $total = $gaji + $tunjangan - $potongan;

    // Simpan transaksi
    $stmt = mysqli_prepare($conn,
        "INSERT INTO penggajian
        (karyawan_id, tanggal, gaji_pokok,
        tunjangan, potongan, total_gaji)
        VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt,
        "isiiii",
        $id,
        $tanggal,
        $gaji,
        $tunjangan,
        $potongan,
        $total
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: riwayat.php");
        exit;
    } else {
        echo "Gagal menyimpan penggajian!";
    }

} else {
    header("Location: proses_gaji.php");
    exit;
}
?>
