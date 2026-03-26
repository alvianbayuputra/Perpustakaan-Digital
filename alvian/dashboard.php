<?php
session_start();
include "inc/koneksi.php";

/* CEK LOGIN */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$page     = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

<aside class="sidebar">
    <h3>PERPUSTAKAAN</h3>
    <a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>">🏠 Dashboard</a>
    <a href="?page=profile" class="<?= $page=='profile'?'active':'' ?>">👤 Profile</a>
    <a href="?page=buku" class="<?= $page=='buku'?'active':'' ?>">📚 Data Buku</a>
    <a href="?page=kategori" class="<?= $page=='kategori'?'active':'' ?>">🗂️ Data Kategori</a>
    <a href="?page=penerbit" class="<?= $page=='penerbit'?'active':'' ?>">🏢 Data Penerbit</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</aside>

<main class="content">
    <header class="header">
        <div class="header-left">
            <h2>Perpustakaan</h2>
            <span class="subtitle">Dashboard Administrator</span>
        </div>
        <div class="user-badge">
            Halo, <?= htmlspecialchars($username); ?> 👋
        </div>
    </header>

    <?php
    switch ($page) {
        case 'dashboard': include "view_dashboard.php"; break;
        case 'profile': include "profile.php"; break;
        case 'buku': include "buku/view_buku.php"; break;
        case 'tambah_buku': include "buku/form_tambah_buku.php"; break;
        case 'edit_buku': include "buku/edit_buku.php"; break;
        case 'kategori': include "kategori/view_kategori.php"; break;
        case 'tambah_kategori': include "kategori/form_tambah_kategori.php"; break;
        case 'edit_kategori': include "kategori/edit_kategori.php"; break;
        case 'penerbit': include "penerbit/view_penerbit.php"; break;
        case 'tambah_penerbit': include "penerbit/form_tambah_penerbit.php"; break;
        case 'edit_penerbit': include "penerbit/edit_penerbit.php"; break;
        default: echo "<h3 style='color:white;'>Halaman tidak ditemukan</h3>";
    }
    ?>
</main>

</body>
</html>