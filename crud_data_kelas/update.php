<?php
include 'config/koneksi.php';

$id = $_POST['id_kelas'];
$kode_kelas = $_POST['kode_kelas'];
$nama_kelas = $_POST['nama_kelas'];

$query = mysqli_query($conn, "UPDATE kelas SET
    kode_kelas='$kode_kelas',
    nama_kelas='$nama_kelas'
    WHERE id_kelas='$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal mengubah data: " . mysqli_error($conn);
}
?>