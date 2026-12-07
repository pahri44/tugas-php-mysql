<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE id_siswa='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $update = mysqli_query($koneksi, "UPDATE tb_siswa SET
        nis='$nis',
        nama='$nama',
        kelas='$kelas'
        WHERE id_siswa='$id'
    ");

    if ($update) {
        header("Location: tampilSiswa.php");
        exit;
    } else {
        echo "Data gagal diubah";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
</head>
<body>

<h2>Edit Data Siswa</h2>

<form method="POST">

    <label>NIS</label><br>
    <input type="text" name="nis" value="<?= $data['nis']; ?>" required>
    <br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
    <br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" value="<?= $data['kelas']; ?>" required>
    <br><br>

    <button type="submit" name="update">Update</button>
    <a href="tampilSiswa.php">Batal</a>

</form>

</body>
</html>