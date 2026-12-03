<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM kelas WHERE id_kelas='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kelas</title>
</head>
<body>

    <h2>Edit Data Kelas</h2>

    <form action="update.php" method="POST">
        <input type="hidden" name="id_kelas" value="<?= $data['id_kelas']; ?>">

        <label>Kode Kelas:</label><br>
        <input type="text" name="kode_kelas" value="<?= $data['kode_kelas']; ?>" required>
        <br><br>

        <label>Nama Kelas:</label><br>
        <input type="text" name="nama_kelas" value="<?= $data['nama_kelas']; ?>" required>
        <br><br>

        <button type="submit">Update</button>
        <a href="index.php">Kembali</a>
    </form>

</body>
</html>