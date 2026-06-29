<?php

session_start();

if(
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: ../index.php");
    exit;
}

include '../koneksi.php';

$total_buku = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM buku")
);

$total_genre = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM genre")
);

$total_peminjaman = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM peminjaman")
);

include 'template/header.php';
?>

<div class="sidebar">

    <div class="sidebar-title">
        📚 Perpustakaan
    </div>

    <a href="dashboard.php">
        Dashboard
    </a>

    <a href="buku/index.php">
        Kelola Buku
    </a>

    <a href="genre/index.php">
        Kelola Genre
    </a>

    <a href="peminjaman/index.php">
        Kelola Peminjaman
    </a>

    <a href="../logout.php">
        Logout
    </a>

</div>

<div class="content">

<link rel="stylesheet" href="../assets/css/style.css">

<div class="card" style="display:flex; justify-content:space-between; align-items:center;">

    <h3>
        Dashboard Admin | Selamat Datang,
        <?= $_SESSION['username']; ?>
    </h3>

    <!-- PROFILE DROPDOWN -->
    <div class="profile-dropdown">
        <div class="profile-icon" onclick="toggleDropdown()">
            <img src="../assets/user.jpeg" alt="profile">
        </div>

        <div class="dropdown-menu" id="dropdownMenu">
            <a href="profil/index.php">Profile</a>
            <a href="profil/edit.php">Edit Profile</a>
        </div>
    </div>

</div>

<div class="dashboard-box">

    <div class="dashboard-item">

        <h4>Total Buku</h4>

        <h2><?= $total_buku; ?></h2>

    </div>

    <div class="dashboard-item">

        <h4>Total Genre</h4>

        <h2><?= $total_genre; ?></h2>

    </div>

    <div class="dashboard-item">

        <h4>Total Peminjaman</h4>

        <h2><?= $total_peminjaman; ?></h2>

    </div>

</div>

<?php
include '../assets/js/script.js';
include 'template/footer.php';
?>