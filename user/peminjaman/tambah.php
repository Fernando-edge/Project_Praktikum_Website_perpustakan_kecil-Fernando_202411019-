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

$peminjam = mysqli_query(
    $conn,
    "SELECT *
     FROM peminjam
     WHERE id_user='$id_user'"
);

$data_peminjam = mysqli_fetch_assoc($peminjam);

if(!$data_peminjam){

    echo "
    <script>
        alert('Lengkapi data diri terlebih dahulu');
        window.location='../profil/index.php';
    </script>
    ";

    exit;
}

$id_peminjam = $data_peminjam['id_peminjam'];

$cek = mysqli_query(
    $conn,
    "SELECT *
     FROM peminjaman
     WHERE id_peminjam='$id_peminjam'
     AND status='disetujui'"
);

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
        alert('Masih ada buku yang belum dikembalikan');
        window.location='index.php';
    </script>
    ";

    exit;
}

$buku = mysqli_query(
    $conn,
    "SELECT *
     FROM buku
     ORDER BY judul_buku ASC"
);

if(isset($_POST['ajukan'])){

    if(empty($_POST['buku'])){

        echo "
        <script>
            alert('Pilih minimal satu buku');
        </script>
        ";

    }else{

        foreach($_POST['buku'] as $id_buku){

            mysqli_query(
                $conn,
                "INSERT INTO peminjaman
                (
                    id_peminjam,
                    id_buku,
                    id_staf,
                    tgl_peminjam,
                    tgl_pengembalian,
                    status
                )
                VALUES
                (
                    '$id_peminjam',
                    '$id_buku',
                    NULL,
                    CURDATE(),
                    NULL,
                    'menunggu'
                )"
            );
        }

        echo "
        <script>
            alert('Pengajuan berhasil');
            window.location='index.php';
        </script>
        ";
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Ajukan Peminjaman</h2>
        <p>Pilih satu atau lebih buku yang ingin dipinjam.</p>
    </div>

    <div class="form-page">

        <form method="POST">

            <div class="book-list">

                <?php while($row = mysqli_fetch_assoc($buku)){ ?>

                    <label class="book-item">

                        <input
                            type="checkbox"
                            name="buku[]"
                            value="<?= $row['id_buku']; ?>">

                        <span><?= $row['judul_buku']; ?></span>

                    </label>

                <?php } ?>

            </div>

            <div class="form-action">

                <button
                    type="submit"
                    name="ajukan"
                    class="btn-save">
                    Ajukan Peminjaman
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