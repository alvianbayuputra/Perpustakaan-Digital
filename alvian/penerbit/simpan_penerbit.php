<?php
include '../inc/koneksi.php';

$id = $_POST['id_penerbit'];
$penerbit = $_POST['nama_penerbit'];
$nopenerbit = $_POST['notlp_penerbit'];
$sales = $_POST['nama_sales'];
$nosales = $_POST['notlp_sales'];

$sql = "INSERT INTO tbl_penerbit (id_penerbit, nama_penerbit, notlp_penerbit, nama_sales, notlp_sales)
        VALUES ('$id', '$penerbit', '$nopenerbit', '$sales', '$nosales')";

if (mysqli_query($koneksi, $sql)) {
    echo "Data berhasil disimpan. <a href='../dashboard.php?page=penerbit'>Lihat Data</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
?>