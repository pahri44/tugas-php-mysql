<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $id_siswa = $_POST['id_siswa'];
    $tanggal = $_POST['tanggal'];
    $status_penerima = $_POST['status_penerima'];

    $query = mysqli_query($koneksi, "
        INSERT INTO tb_mbg (id_siswa, tanggal, status_penerima)
        VALUES ('$id_siswa', '$tanggal', '$status_penerima')
    ");

    if (!$query) {
        die("Data gagal ditambahkan: " . mysqli_error($koneksi));
    }

    header("Location: tampilMbg.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data MBG</title>
    <link rel="stylesheet"
href=style.css>
</head>
<body>

<h2>Tambah Data Penerimaan MBG</h2>

<form method="POST">

    <label>Nama Siswa</label><br>
    <select name="id_siswa" required>
        <option value="">-- Pilih Siswa --</option>

        <?php
        $siswa = mysqli_query($koneksi, "SELECT id_siswa, nis, nama FROM tb_siswa");

        if (!$siswa) {
            die("Query siswa gagal: " .
            mysqli_error($koneksi));
        }

        while ($data = mysqli_fetch_assoc($siswa)) {
        ?>

            <option value="<?= $data['id_siswa']; ?>">
                <?= $data['nis']; ?> - <?= $data['nama']; ?>
            </option>
        <?php
        }
        ?>



    </select>

    <br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" required>

    <br><br>

    <label>Status Penerimaan</label><br>
    <select name="status_penerima" required>
        <option value="">-- Pilih Status --</option>
        <option value="Diterima">Diterima</option>
        <option value="Tidak Diterima">Tidak Diterima</option>
    </select>

    <br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="tampilMbg.php">Batal</a>

</form>

</body>
</html>