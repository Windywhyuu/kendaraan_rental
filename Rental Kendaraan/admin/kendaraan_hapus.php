<?php
include '../koneksi.php';

$nomor = $_GET['nomor'];

mysqli_query($koneksi, "DELETE FROM kendaraan WHERE kendaraan_nomor='$nomor'");

echo "<script>alert('Kendaraan berhasil dihapus'); window.location='kendaraan.php';</script>";
?>
