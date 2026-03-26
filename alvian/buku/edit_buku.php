<?php
$id = $_GET['id_buku'];
$query = "SELECT * FROM tbl_buku WHERE id_buku='$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_array($result);
?>

<div class="form-container">
    <h2>Form Edit Data Buku</h2>
    <form method="POST" action="buku/simpan_edit_buku.php">
        <label>Id Buku :</label><br>
        <input type="text" name="id_buku" required value="<?php echo $row['id_buku'] ?>" readonly><br><br>

        <label>Judul Buku :</label><br>
        <input type="text" name="judul_buku" required value="<?php echo $row['judul_buku'] ?>"><br><br>

        <label>Sinopsis Buku :</label><br>
        <textarea name="sinopsis_buku" required><?php echo $row['sinopsis_buku'] ?></textarea><br><br>

        <label>Jumlah Halaman :</label><br>
        <input type="text" name="jumlah_halaman" required value="<?php echo $row['jumlah_halaman'] ?>"><br><br>

        <label>Jumlah Buku :</label><br>
        <input type="text" name="jumlah_buku" required value="<?php echo $row['jumlah_buku'] ?>"><br><br>

        <label>Kategori :</label><br>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            $querykategori = "SELECT id_kategori, kategori FROM tbl_kategori";
            $resultkategori = mysqli_query($koneksi, $querykategori);
            while ($datakategori = mysqli_fetch_assoc($resultkategori)) {
                $selected = ($row['id_kategori'] == $datakategori['id_kategori']) ? "selected" : "";
                echo "<option value='" . $datakategori['id_kategori'] . "' $selected>" . $datakategori['kategori'] . "</option>";
            }
            ?>
        </select><br><br>

        <label>Penerbit :</label><br>
        <select name="id_penerbit" required>
            <option value="">-- Pilih Penerbit --</option>
            <?php
            $querypenerbit = "SELECT id_penerbit, nama_penerbit FROM tbl_penerbit";
            $resultpenerbit = mysqli_query($koneksi, $querypenerbit);
            while ($datapenerbit = mysqli_fetch_assoc($resultpenerbit)) {
                $selected = ($row['id_penerbit'] == $datapenerbit['id_penerbit']) ? "selected" : "";
                echo "<option value='" . $datapenerbit['id_penerbit'] . "' $selected>" . $datapenerbit['nama_penerbit'] . "</option>";
            }
            ?>
        </select><br><br>

        <label>Tahun Terbit :</label><br>
        <input type="text" name="tahun_terbit" required value="<?php echo $row['tahun_terbit']; ?>"><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>