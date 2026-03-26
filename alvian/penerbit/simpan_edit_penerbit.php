<?php 
include '../inc/koneksi.php';
$id = $_POST['id_penerbit'];
$penerbit = $_POST['nama_penerbit'];
$nopenerbit = $_POST['notlp_penerbit'];
$sales = $_POST['nama_sales'];
$nosales = $_POST['notlp_sales'];

$query="UPDATE tbl_penerbit SET nama_penerbit='$penerbit',notlp_penerbit='$nopenerbit',nama_sales='$sales',notlp_sales='$nosales' where id_penerbit='$id'";

$result=mysqli_query($koneksi,$query);
if($result)
{
    echo "Data Penerbit Berhasil Diubah <br> <a href='../dashboard.php?page=penerbit'>Lihat Data</a>";
}
else{
    echo "Maaf Data Penerbit Gagal Diubah <br> <a href='../dashboard.php?page=penerbit'>Lihat Data</a>";
}
?>