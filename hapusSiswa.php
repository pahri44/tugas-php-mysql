<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM tb_siswa WHERE id_siswa='$id'");

if ($query) {
    header("Location: tampilSiswa.php");
    exit;
} else {
    echo "Data gagal dihapus";
}
?>