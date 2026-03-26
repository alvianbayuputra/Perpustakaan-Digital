<?php 
include '../inc/koneksi.php';

$id = $_POST['id_kategori'];
$kategori = $_POST['kategori'];

$query="UPDATE tbl_kategori SET kategori='$kategori' where id_kategori='$id'";
$result=mysqli_query($koneksi,$query);

if($result)
{
    echo "DATA KATEGORI BERHASIL DI UBAH <br> <a href='../dashboard.php?page=kategori'>Lihat Data</a>";
}
else{
    echo "MAAF DATA KATEGORI BELUM BERHASIL DI UBAH <br> <a href='../dashboard.php?page=kategori'>Lihat Data</a>";
}
?>