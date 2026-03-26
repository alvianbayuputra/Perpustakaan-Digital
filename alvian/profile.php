<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include "inc/koneksi.php";

$username = $_SESSION['username'] ?? '';
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$tampil = mysqli_fetch_assoc($query);
$initial = strtoupper(substr($username, 0, 1));
?>

<div class="profile-wrapper">
    <div class="profile-card-new">
        <div class="profile-cover"></div>
        
        <div class="profile-avatar-new"><?= $initial ?></div>
        
        <div class="profile-info">
            <div class="profile-name"><?= htmlspecialchars($tampil['nama'] ?? 'Administrator') ?></div>
            <span class="profile-role">System Administrator</span>
            
            <div class="profile-details-grid">
                <div class="profile-item">
                    <span class="label-text">USERNAME</span>
                    <span class="value-text">@<?= htmlspecialchars($tampil['username']) ?></span>
                </div>
                <div class="profile-item">
                    <span class="label-text">EMAIL</span>
                    <span class="value-text"><?= htmlspecialchars($tampil['email']) ?></span>
                </div>
                <div class="profile-item">
                    <span class="label-text">PHONE</span>
                    <span class="value-text"><?= htmlspecialchars($tampil['no_tlp']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>