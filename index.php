<?php
include 'config.php';

$data = mysqli_query($conn, "SELECT * FROM karyawan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Penggajian Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>SISTEM INFORMASI PENGGAJIAN KARYAWAN</h2>

    <a href="tambah_karyawan.php" class="btn">
        Tambah Karyawan
    </a>

    <a href="proses_gaji.php" class="btn">
        Proses Penggajian
    </a>

    <a href="riwayat.php" class="btn">
        Riwayat Penggajian
    </a>

    <h3>Daftar Karyawan</h3>

    <table>
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nip']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['jabatan']); ?></td>
            <td>Rp <?= number_format($row['gaji_pokok']); ?></td>

            <td>
                <a href="hapus_karyawan.php?id=<?= $row['id']; ?>"
                   onclick="return confirm('Hapus karyawan?')">
                   Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
