<?php

session_start();

if(
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'user'
){
    header("Location: ../login.php");
    exit;
}

include 'template/header.php';
?>

<div class="sidebar">

    <div class="sidebar-title">
        📚 Perpustakaan
    </div>

    <a href="dashboard.php">
        Dashboard
    </a>

    <a href="profil/index.php">
        Data Diri
    </a>

    <a href="peminjaman/index.php">
        Peminjaman Saya
    </a>

    <a href="../logout.php">
        Logout
    </a>

</div>

<div class="content">

<h2 class="page-title">
    Dashboard User
</h2>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="card">

    <h3>
        Selamat Datang,
        <?= $_SESSION['username']; ?>
    </h3>

</div>

<div class="dashboard-box">

    <div class="dashboard-item">

        <h4>Data Diri</h4>

        <p>
            Lengkapi dan kelola data peminjam.
        </p>

        <br>

        <a
            href="profil/index.php"
            class="btn btn-primary"
        >
            Buka
        </a>

    </div>

    <div class="dashboard-item">

        <h4>Peminjaman Saya</h4>

        <p>
            Ajukan dan lihat status peminjaman.
        </p>

        <br>

        <a
            href="peminjaman/index.php"
            class="btn btn-success"
        >
            Buka
        </a>

    </div>

</div>

</div>

<?php
include 'template/footer.php';
?>