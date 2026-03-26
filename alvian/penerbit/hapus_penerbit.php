<?php
include '../inc/koneksi.php'; 
$id =$_GET['id_penerbit']; 
echo $id;
if(!$id) {
    echo "Maaf Penerbit tidak ditemukan";
    exit;
}
$query="Delete from tbl_penerbit where id_penerbit='$id'";

if(mysqli_query($koneksi,$query))
{
    echo "Data Penerbit Berhasil dihapus <a href= 'view_penerbit.php'>Lihat Data</a>";
}
else {
    echo "Data Penerbit Gagal dihapus <a href= 'view_penerbit.php'>Lihat Data</a>";
}
?>