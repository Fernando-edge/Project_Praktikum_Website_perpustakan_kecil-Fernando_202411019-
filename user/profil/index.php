<?php
session_start();

if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'user'
) {
    header("Location: ../../login.php");
    exit;
}

include '../../koneksi.php';

$id_user = $_SESSION['id_user'];

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM peminjam
     WHERE id_user='$id_user'"
);

$data = mysqli_fetch_assoc($query);

/*
|--------------------------------------------------------------------------
| Jika data belum ada,
| langsung arahkan ke halaman edit
|--------------------------------------------------------------------------
*/

if(!$data){

    header("Location: edit.php");
    exit;

}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">

        <h2>Data Diri Peminjam</h2>

        <p>
            Informasi data diri yang digunakan
            saat melakukan peminjaman buku.
        </p>

    </div>

    <div class="form-page">

        <div class="form-group">

            <label>Nama Lengkap</label>

            <input
                type="text"
                value="<?= $data['nama_peminjam']; ?>"
                readonly>

        </div>

        <div class="form-group">

            <label>Alamat</label>

            <textarea
                rows="4"
                readonly><?= $data['alamat_peminjam']; ?></textarea>

        </div>

        <div class="form-group">

            <label>Nomor Kontak</label>

            <input
                type="text"
                value="<?= $data['no_kontak_peminjam']; ?>"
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