<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM tb_mbg WHERE id_mbg='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $id_siswa = $_POST['id_siswa'];
    $tanggal = $_POST['tanggal'];
    $status_penerima = $_POST['status_penerima'];

    $update = mysqli_query($koneksi, "UPDATE tb_mbg SET
        id_siswa='$id_siswa',
        tanggal='$tanggal',
        status_penerima='$status_penerima'
        WHERE id_mbg='$id'
    ");

    if ($update) {
        header("Location: tampilMbg.php");
        exit;
    } else {
        echo "Data gagal diubah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data MBG</title>
</head>
<body>

<h2>Edit Data Penerimaan MBG</h2>

<form method="POST">

    <label>Siswa</label><br>
    <select name="id_siswa" required>

        <?php
        $siswa = mysqli_query($koneksi, "SELECT * FROM tb_siswa");

        while ($s = mysqli_fetch_assoc($siswa)) {
        ?>
            <option value="<?= $s['id_siswa']; ?>"
                <?= ($s['id_siswa'] == $data['id_siswa']) ? 'selected' : ''; ?>>
                <?= $s['nis']; ?> - <?= $s['nama']; ?>
            </option>
        <?php
        }
        ?>

    </select>

    <br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal"
           value="<?= $data['tanggal']; ?>" required>

    <br><br>

    <label>Status Penerimaan</label><br>
    <select name="status_penerima" required>
        <option value="Diterima"
            <?= ($data['status_penerima'] == 'Diterima') ? 'selected' : ''; ?>>
            Diterima
        </option>

        <option value="Tidak Diterima"
            <?= ($data['status_penerima'] == 'Tidak Diterima') ? 'selected' : ''; ?>>
            Tidak Diterima
        </option>
    </select>

    <br><br>

    <button type="submit" name="update">Update</button>
    <a href="tampilMbg.php">Batal</a>

</form>

</body>
</html>