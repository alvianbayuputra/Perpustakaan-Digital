<?php
include '../inc/koneksi.php';
$id = $_POST['id_kategori'];
$kategori = $_POST['kategori'];

$sql = "INSERT INTO tbl_kategori (id_kategori, kategori) 
VALUES ('$id', '$kategori')";
if (mysqli_query($koneksi, $sql)) {
    echo "Data Kategori berhasil disimpan. <a href='view_kategori.php'>Lihat Data</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
?>