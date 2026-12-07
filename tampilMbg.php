<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT tb_mbg.*, tb_siswa.nama, tb_siswa.nis, tb_siswa.kelas
    FROM tb_mbg
    LEFT JOIN tb_siswa
    ON tb_mbg.id_siswa = tb_siswa.id_siswa
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penerimaan MBG</title>
    <link rel="stylesheet"
href=style.css>
</head>
<body>

<h2>Data Penerimaan MBG</h2>

<a href="index.php">Kembali</a>
<br><br>

<a href="tambahMbg.php">
    <button>Tambah Data MBG</button>
</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Tanggal</th>
        <th>Status</th>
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
        <td><?= $data['tanggal']; ?></td>
        <td><?= $data['status_penerima']; ?></td>
        <td>
            <a href="editMbg.php?id=<?= $data['id_mbg']; ?>">Edit</a> |
            <a href="hapusMbg.php?id=<?= $data['id_mbg']; ?>"
               onclick="return confirm('Yakin ingin menghapus data?')">
               Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>