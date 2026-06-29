<?php

session_start();
include '../koneksi.php';

if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../index.php");
    exit;
}

if (
    isset($_GET['tabel']) &&
    isset($_GET['id'])
) {

    $tabel = $_GET['tabel'];
    $id = $_GET['id'];

    $allowed_tables = [
        'buku' => 'id_buku',
        'genre' => 'id_genre',
        'peminjaman' => 'id_peminjaman',
        'user' => 'id_user'
    ];

    if (array_key_exists($tabel, $allowed_tables)) {

        $kolom = $allowed_tables[$tabel];

        mysqli_query(
            $conn,
            "DELETE FROM $tabel
             WHERE $kolom = '$id'"
        );

        echo "
        <script>
            alert('Data berhasil dihapus');
            window.history.back();
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Tabel tidak valid');
            window.history.back();
        </script>
        ";
    }

} else {

    header("Location: dashboard.php");
}
?>