<?php
session_start();

if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../../login.php");
    exit;
}

include '../../koneksi.php';

$id_user = $_SESSION['id_user'];

$cek = mysqli_query(
    $conn,
    "SELECT *
     FROM staf
     WHERE id_user='$id_user'"
);

$data = mysqli_fetch_assoc($cek);

if(!$data){

    header("Location: edit.php");
    exit;

}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">

        <h2>Data Staf</h2>

        <p>
            Informasi data staf perpustakaan.
        </p>

    </div>

    <div class="form-page">

        <div class="form-group">

            <label>Nama Staf</label>

            <input
                type="text"
                value="<?= $data['nama_staf']; ?>"
                readonly>

        </div>

        <div class="form-group">

            <label>Nomor Kontak</label>

            <input
                type="text"
                value="<?= $data['no_kontak_staf']; ?>"
                readonly>

        </div>

        <div class="form-group">

            <label>Shift</label>

            <input
                type="text"
                value="<?= ucfirst($data['shift']); ?>"
                readonly>

        </div>

        <div class="form-action">

            <a
                href="edit.php"
                class="btn btn-primary">
                Edit Data
            </a>

            <a
                href="../dashboard.php"
                class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>