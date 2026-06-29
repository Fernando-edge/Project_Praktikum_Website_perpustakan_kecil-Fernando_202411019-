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

$genre = mysqli_query(
    $conn,
    "SELECT * FROM genre ORDER BY genre ASC"
);

if (isset($_POST['simpan'])) {

    $judul = $_POST['judul'];
    $id_genre = $_POST['genre'];
    $tgl_terbit = $_POST['tgl'];
    $penulis = $_POST['penulis'];

    $simpan = mysqli_query(
        $conn,
        "INSERT INTO buku (
            judul_buku,
            id_genre,
            tgl_terbit,
            nama_penulis
        ) VALUES (
            '$judul',
            '$id_genre',
            '$tgl_terbit',
            '$penulis'
        )"
    );

    if ($simpan) {

        echo "
        <script>
            alert('Data buku berhasil ditambahkan');
            window.location='index.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Data buku gagal ditambahkan');
        </script>
        ";
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Tambah Buku</h2>
        <p>Silakan lengkapi data buku yang akan ditambahkan.</p>
    </div>

    <div class="form-page">

        <form method="POST">

            <div class="form-group">
                <label>Judul Buku</label>
                <input
                    type="text"
                    name="judul"
                    placeholder="Masukkan judul buku"
                    required
                >
            </div>

            <div class="form-group">
                <label>Genre</label>

                <select name="genre" required>

                    <option value="">
                        -- Pilih Genre --
                    </option>

                    <?php while ($g = mysqli_fetch_assoc($genre)) { ?>

                        <option value="<?= $g['id_genre']; ?>">
                            <?= $g['genre']; ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Terbit</label>

                <input
                    type="date"
                    name="tgl"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nama Penulis</label>

                <input
                    type="text"
                    name="penulis"
                    placeholder="Masukkan nama penulis"
                    required
                >
            </div>

            <div class="form-action">
                <button type="submit" name="simpan" class="btn btn-save">
                    Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>