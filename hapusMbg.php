<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM tb_mbg WHERE id_mbg='$id'");

if ($query) {
    header("Location: tampilMbg.php");
    exit;
} else {
    echo "Data gagal dihapus";
}
?>