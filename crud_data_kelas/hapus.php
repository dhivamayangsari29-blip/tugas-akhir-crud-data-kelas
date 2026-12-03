<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM kelas WHERE id_kelas='$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>