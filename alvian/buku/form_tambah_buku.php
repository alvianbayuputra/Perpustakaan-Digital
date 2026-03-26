<div class="form-container">
    <h2>Form Tambah Data Buku</h2>
    <form method="POST" action="buku/simpan_buku.php">
        <label>Id Buku :</label><br>
        <input type="text" name="id_buku" required><br><br>

        <label>Judul Buku :</label><br>
        <input type="text" name="judul_buku" required><br><br>

        <label>Sinopsis Buku :</label><br>
        <textarea name="sinopsis_buku" rows="3" required></textarea><br><br>

        <label>Jumlah Halaman :</label><br>
        <input type="number" name="jumlah_halaman" required><br><br>

        <label>Jumlah Buku :</label><br>
        <input type="number" name="jumlah_buku" required><br><br>

        <label>Kategori :</label><br>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            // Query langsung pakai variabel $koneksi dari dashboard
            $querykategori = "SELECT id_kategori, kategori FROM tbl_kategori";
            $resultkategori = mysqli_query($koneksi, $querykategori);
            while ($row = mysqli_fetch_assoc($resultkategori)) {
                echo "<option value='" . $row['id_kategori'] . "'>" . $row['kategori'] . "</option>";
            }
            ?>
        </select><br><br>

        <label>Penerbit :</label><br>
        <select name="nama_penerbit" required>
            <option value="">-- Pilih Penerbit --</option>
            <?php
            $querypenerbit = "SELECT id_penerbit, nama_penerbit FROM tbl_penerbit";
            $resultpenerbit = mysqli_query($koneksi, $querypenerbit);
            while ($row = mysqli_fetch_assoc($resultpenerbit)) {
                echo "<option value='" . $row['id_penerbit'] . "'>" . $row['nama_penerbit'] . "</option>";
            }
            ?>
        </select><br><br>

        <label>Tahun Terbit :</label><br>
        <input type="number" name="tahun_terbit" required><br><br>

        <button type="submit">Simpan</button>
    </form>
</div>