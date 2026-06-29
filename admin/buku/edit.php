<?php
session_start();

if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../../index.php");
    exit;
}

include '../../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data buku
$query = mysqli_query(
    $conn,
    "SELECT * FROM buku
     WHERE id_buku = '$id'"
);

if (mysqli_num_rows($query) == 0) {

    echo "
    <script>
        alert('Data buku tidak ditemukan');
        window.location='index.php';
    </script>
    ";

    exit;
}

$data = mysqli_fetch_assoc($query);

// Ambil data genre
$genre = mysqli_query(
    $conn,
    "SELECT * FROM genre
     ORDER BY genre ASC"
);

// Proses Update
if (isset($_POST['update'])) {

    $judul      = $_POST['judul'];
    $id_genre   = $_POST['genre'];
    $tgl_terbit = $_POST['tgl_terbit'];
    $penulis    = $_POST['penulis'];

    $update = mysqli_query(
        $conn,
        "UPDATE buku SET
            judul_buku='$judul',
            id_genre='$id_genre',
            tgl_terbit='$tgl_terbit',
            nama_penulis='$penulis'
        WHERE id_buku='$id'"
    );

    if ($update) {

        echo "
        <script>
            alert('Data buku berhasil diperbarui');
            window.location='index.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Data buku gagal diperbarui');
        </script>
        ";
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Edit Data Buku</h2>
        <p>Perbarui informasi buku yang dipilih.</p>
    </div>

    <div class="form-page">

        <form method="POST">

            <div class="form-group">
                <label>Judul Buku</label>
                <input
                    type="text"
                    name="judul"
                    value="<?= $data['judul_buku']; ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Genre</label>

                <select name="genre" required>

                    <option value="">-- Pilih Genre --</option>

                    <?php while($g = mysqli_fetch_assoc($genre)){ ?>

                        <option
                            value="<?= $g['id_genre']; ?>"
                            <?= ($data['id_genre'] == $g['id_genre']) ? 'selected' : ''; ?>>

                            <?= $g['genre']; ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Terbit</label>

                <input
                    type="date"
                    name="tgl_terbit"
                    value="<?= $data['tgl_terbit']; ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Nama Penulis</label>

                <input
                    type="text"
                    name="penulis"
                    value="<?= $data['nama_penulis']; ?>"
                    required>
            </div>

            <div class="form-action">

                <button
                    type="submit"
                    name="update"
                    class="btn btn-update">
                    Simpan Perubahan
                </button>

                <a
                    href="index.php"
                    class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>