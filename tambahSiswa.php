<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $query = mysqli_query($koneksi, "INSERT INTO tb_siswa
        (nis, nama, kelas)
        VALUES
        ('$nis', '$nama', '$kelas')
    ");

    if ($query) {
        header("Location: tampilSiswa.php");
        exit;
    } else {
        echo "Data gagal ditambahkan";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <link rel="stylesheet"
href=style.css>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form method="POST">

    <label>NIS</label><br>
    <input type="text" name="nis" required>
    <br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" required>
    <br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="tampilSiswa.php">Batal</a>

</form>

</body>
</html>