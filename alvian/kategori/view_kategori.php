<?php
include 'inc/koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
?>

<section class="table-section">
    <div class="table-header-top">
        <h2>🗂️ Daftar Kategori Buku</h2>
        <a href="?page=tambah_kategori" class="btn-add">Tambah Kategori +</a>
    </div>

    <table>
        <thead>
            <tr>
                <th width="100px">ID</th> 
                <th>Nama Kategori</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($data)) { ?>
            <tr>
                <td style="color: #94a3b8;"><?= $row['id_kategori']; ?></td>
                <td style="font-weight: 600; color: white;"><?= $row['kategori']; ?></td>
                <td style="text-align: center;">
                    <a href="?page=edit_kategori&id_kategori=<?= $row['id_kategori']; ?>">Edit</a>
                    <a href="kategori/hapus_kategori.php?id_kategori=<?= $row['id_kategori']; ?>" onclick="return confirm('Yakin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</section>