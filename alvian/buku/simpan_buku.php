<?php
include '../inc/koneksi.php';
$id = $_POST['id_buku'];
$judul = $_POST['judul_buku'];
$sinopsis = $_POST['sinopsis_buku'];
$halaman = $_POST['jumlah_halaman'];
$jumlah= $_POST['jumlah_buku'];
$kategori = $_POST['kategori']; 
$penerbit = $_POST['nama_penerbit']; 
$tahun = $_POST['tahun_terbit'];

$sql = "INSERT INTO tbl_buku (id_buku, judul_buku, sinopsis_buku, jumlah_halaman, jumlah_buku, id_kategori, id_penerbit, tahun_terbit) 
VALUES ('$id', '$judul', '$sinopsis', '$halaman', '$jumlah', '$kategori', '$penerbit', '$tahun')";

if (mysqli_query($koneksi, $sql)) {
    echo "Data Buku berhasil disimpan. <a href='../dashboard.php?page=buku'>Lihat Data</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
?>