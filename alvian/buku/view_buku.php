<?php
include 'inc/koneksi.php';
$data = mysqli_query($koneksi, "
    SELECT b.*, k.kategori, p.nama_penerbit      
    FROM tbl_buku b
    LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
    LEFT JOIN tbl_penerbit p ON b.id_penerbit = p.id_penerbit
    ORDER BY b.judul_buku ASC
");
?>

<section class="table-section">
    <div class="table-header-top">
        <h2>📚 Daftar Data Buku</h2>
        <a href="?page=tambah_buku" class="btn-add">Tambah Buku +</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($data)) { ?>
            <tr>
                <td style="font-weight: 600; color: #fff;"><?= $row['judul_buku']; ?></td>
                <td><?= $row['kategori']; ?></td>
                <td><?= $row['nama_penerbit']; ?></td>
                <td><?= $row['tahun_terbit']; ?></td>
                <td><?= $row['jumlah_buku']; ?> pcs</td>
                <td style="text-align: center;">
                    <a href="?page=edit_buku&id_buku=<?= $row['id_buku']; ?>">Edit</a>
                    <a href="buku/hapus_buku.php?id_buku=<?= $row['id_buku']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</section>