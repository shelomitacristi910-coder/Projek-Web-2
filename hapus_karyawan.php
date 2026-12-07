<?php
include 'config.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $query = mysqli_query(
        $conn,
        "DELETE FROM karyawan WHERE id = $id"
    );

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data karyawan!";
    }

} else {
    header("Location: index.php");
    exit;
}
?>