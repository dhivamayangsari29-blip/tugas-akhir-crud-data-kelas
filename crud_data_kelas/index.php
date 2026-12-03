<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM kelas");

if (!$query) {
    die("Terjadi kesalahan: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Kelas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Manajemen Data Kelas</h1>
    <p>Daftar Data Kelas</p>

    <a href="tambah.php">Tambah Data Kelas</a>
    <a href="logout.php">Logout</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Kode Kelas</th>
            <th>Nama Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['kode_kelas']; ?></td>
            <td><?= $data['nama_kelas']; ?></td>
            <td>
                <a href="edit.php?id=<?= $data['id_kelas']; ?>">Edit</a> |
                <a href="hapus.php?id=<?= $data['id_kelas']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>