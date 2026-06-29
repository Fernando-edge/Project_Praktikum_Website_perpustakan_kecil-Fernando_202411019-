<?php
session_start();

if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../../ondex.php");
    exit;
}

include '../../koneksi.php';

$id = $_GET['id'];

mysqli_query(
    $conn,
    "UPDATE peminjaman
     SET
        status='dikembalikan',
        tgl_pengembalian=CURDATE()
     WHERE id_peminjaman='$id'"
);

echo "
<script>
    alert('Buku berhasil dikembalikan');
    window.location='index.php';
</script>
";
?>