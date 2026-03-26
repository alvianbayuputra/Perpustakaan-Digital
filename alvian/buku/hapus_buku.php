<?php
include '../inc/koneksi.php'; 
$id =$_GET['id_buku']; 
echo $id;
if(!$id) {
    echo "Maaf Buku tidak ditemukan";
    exit;
}
$query="Delete from tbl_buku where id_buku='$id'";

if(mysqli_query($koneksi,$query))
{
    echo "Data Buku Berhasil dihapus <a href= 'view_buku.php'>Lihat Data</a>";
}
else {
    echo "Data Buku Gagal dihapus <a href= 'view_buku.php'>Lihat Data</a>";
}
?>