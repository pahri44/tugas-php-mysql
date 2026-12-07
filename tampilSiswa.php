<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM tb_siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link rel="stylesheet"
href=style.css>
</head>
<body>

<h2>Data Siswa Penerima MBG</h2>

<a href="index.php">Kembali</a>
<br><br>

<a href="tambahSiswa.php">
    <button>Tambah Data</button>
</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['nis']; ?></td>
        <td><?= $data['nama']; ?></td>
        <td><?= $data['kelas']; ?></td>
        <td>
            <a href="editSiswa.php?id=<?= $data['id_siswa']; ?>">Edit</a> |
            <a href="hapusSiswa.php?id=<?= $data['id_siswa']; ?>"
               onclick="return confirm('Yakin ingin menghapus data?')">
               Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>