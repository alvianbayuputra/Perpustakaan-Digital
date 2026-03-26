<?php
include '../inc/koneksi.php'; 
$id =$_GET['id_kategori']; 
echo $id;
if(!$id) {
    echo "Maaf Kategori tidak ditemukan";
    exit;
}
$query="Delete from tbl_kategori where id_kategori='$id'";

if(mysqli_query($koneksi,$query))
{
    echo "Data Buku Berhasil dihapus <a href= 'view_kategori.php'>Lihat Data</a>";
}
else {
    echo "Data Buku Gagal dihapus <a href= 'view_kategori.php'>Lihat Data</a>";
}
?>