<?php

include 'koneksi.php';
if (isset($_GET['id'])) {
    $nim = $_GET['id'];
    $query = "DELETE FROM tb_mahasiswa WHERE nim='$nim'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil dihapus'); window.location.href='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='mahasiswa.php';</script>";
}