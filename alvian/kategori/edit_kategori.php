<?php
$id = $_GET['id_kategori'];
$query = "select * from tbl_kategori where id_kategori='$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_array($result);
?>
<div class="form-container">
    <h2>Form Edit Data Kategori</h2>
    <form method="POST" action="kategori/simpan_edit_kategori.php">
        <label>Id Kategori :</label><br>
        <input type="text" name="id_kategori" required value="<?php echo $row['id_kategori'] ?>" readonly><br><br>
        <label>Kategori :</label><br>
        <input type="text" name="kategori" required value="<?php echo $row['kategori'] ?>"><br><br>
        <button type="submit">Simpan Perubahan</button>
    </form>
</div>