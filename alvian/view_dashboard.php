<?php
$jml_buku     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_buku"));
$jml_kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_kategori"));
$jml_penerbit = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_penerbit"));
?>

<div class="page-title-container">
    <h1>Dashboard Utama</h1>
    <p>👋 Selamat datang di Panel Admin Perpustakaan</p>
</div>

<section class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-icon">📚</div>
        <div class="stat-text">
            <span>Total Buku</span>
            <strong><?= $jml_buku ?></strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🗂️</div>
        <div class="stat-text">
            <span>Total Kategori</span>
            <strong><?= $jml_kategori ?></strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🏢</div>
        <div class="stat-text">
            <span>Total Penerbit</span>
            <strong><?= $jml_penerbit ?></strong>
        </div>
    </div>
</section>