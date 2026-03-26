<?php
include 'inc/koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM tbl_penerbit");
?>

<section class="table-section">
    <div class="table-header-top">
        <h2>🏢 Daftar Data Penerbit</h2>
        <a href="?page=tambah_penerbit" class="btn-add">Tambah Penerbit +</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Nama Penerbit</th>
                <th>No Tlp Penerbit</th>
                <th>Nama Sales</th>
                <th>No Tlp Sales</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_array($data)) { ?>
            <tr>
                <td style="font-weight: 600; color: white;"><?= $row['nama_penerbit']; ?></td>
                <td><?= $row['notlp_penerbit']; ?></td>
                <td><?= $row['nama_sales']; ?></td>
                <td><?= $row['notlp_sales']; ?></td>
                <td style="text-align: center;">
                    <a href="?page=edit_penerbit&id_penerbit=<?= $row['id_penerbit']?>">Edit</a>
                    <a href="penerbit/hapus_penerbit.php?id_penerbit=<?= $row['id_penerbit']?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</section>