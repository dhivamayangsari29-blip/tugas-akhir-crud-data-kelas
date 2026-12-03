<?php
include 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $kode_kelas = $_POST['kode_kelas'];
    $nama_kelas = $_POST['nama_kelas'];

    $query = "INSERT INTO kelas (kode_kelas, nama_kelas)
              VALUES ('$kode_kelas', '$nama_kelas')";

    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Kelas</title>
</head>
<body>

<h2>Tambah Data Kelas</h2>

<form method="POST">
    <label>Kode Kelas:</label><br>
    <input type="text" name="kode_kelas" required>
    <br><br>

    <label>Nama Kelas:</label><br>
    <input type="text" name="nama_kelas" required>
    <br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>