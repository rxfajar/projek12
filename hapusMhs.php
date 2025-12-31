<?php
// Identitas
// NIM: A12.2024.07262
// NAMA: Rayhan Fajariyan

require "koneksi.php";

// Mengambil ID dari URL
$id = $_GET["kode"];

// Query hapus data
$sql = "DELETE FROM mhs WHERE id = '$id'";
mysqli_query($koneksi, $sql);

// Kembali ke halaman tampil
header("location:tampilDataMhs.php");
?>