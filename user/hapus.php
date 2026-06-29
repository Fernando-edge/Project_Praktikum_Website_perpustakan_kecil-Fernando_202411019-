<?php

session_start();
include '../koneksi.php';

if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'user'
) {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $id_user = $_SESSION['id_user'];

    mysqli_query(
        $conn,
        "DELETE FROM peminjaman
         WHERE id_peminjaman = '$id'
         AND id_user = '$id_user'"
    );

    echo "
    <script>
        alert('Peminjaman berhasil dibatalkan');
        window.history.back();
    </script>
    ";

} else {

    header("Location: dashboard.php");
}
?>