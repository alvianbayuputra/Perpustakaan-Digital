<?php
include '../inc/koneksi.php';
$id = $_POST['id_buku'];
$judul = $_POST['judul_buku'];
$sinopsis = $_POST['sinopsis_buku'];
$halaman = $_POST['jumlah_halaman'];
$jumlah= $_POST['jumlah_buku'];
$kategori = $_POST['id_kategori'];
$penerbit = $_POST['id_penerbit'];
$tahun = $_POST['tahun_terbit'];

$query="UPDATE tbl_buku SET judul_buku='$judul', sinopsis_buku='$sinopsis', jumlah_halaman='$halaman', jumlah_buku='$jumlah', id_kategori='$kategori', id_penerbit='$penerbit' , tahun_terbit='$tahun' where id_buku='$id'";
$result=mysqli_query($koneksi,$query);

if($result)
{
    echo "Data Berhasil Di Ubah <br><a href='../dashboard.php?page=buku'>Lihat Data</a>";
} else {
    echo "Maaf Data Belum Berhasil Di Ubah <br><a href='../dashboard.php?page=buku'>Lihat Data</a>";
}
?>