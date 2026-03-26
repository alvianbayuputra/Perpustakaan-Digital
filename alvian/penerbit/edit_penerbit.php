<?php
$id = $_GET['id_penerbit'];
$query = "select * from tbl_penerbit where id_penerbit='$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_array($result);
?>
<div class="form-container">
    <h2>Form Edit Data Penerbit</h2>
    <form method="POST" action="penerbit/simpan_edit_penerbit.php">
        <label>Id Penerbit :</label><br>
        <input type="text" name="id_penerbit" required value="<?php echo $row['id_penerbit'] ?>" readonly><br><br>
        
        <label>Nama Penerbit :</label><br>
        <input type="text" name="nama_penerbit" required value="<?php echo $row['nama_penerbit'] ?>"><br><br>
        
        <label>Notlp Penerbit :</label><br>
        <input type="text" name="notlp_penerbit" required value="<?php echo $row['notlp_penerbit'] ?>"><br><br>
        
        <label>Nama Sales :</label><br>
        <input type="text" name="nama_sales" required value="<?php echo $row['nama_sales'] ?>"><br><br>
        
        <label>Notlp Sales :</label><br>
        <input type="text" name="notlp_sales" required value="<?php echo $row['notlp_sales'] ?>"><br><br>
        
        <button type="submit">Simpan Perubahan</button>
    </form>
</div>