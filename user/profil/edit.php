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

if(isset($_POST['update'])){

    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $kontak  = $_POST['kontak'];

    if($data){

        $proses = mysqli_query(
            $conn,
            "UPDATE peminjam SET
                nama_peminjam='$nama',
                alamat_peminjam='$alamat',
                no_kontak_peminjam='$kontak'
             WHERE id_user='$id_user'"
        );

    }else{

        $proses = mysqli_query(
            $conn,
            "INSERT INTO peminjam
            (
                id_user,
                nama_peminjam,
                alamat_peminjam,
                no_kontak_peminjam
            )
            VALUES
            (
                '$id_user',
                '$nama',
                '$alamat',
                '$kontak'
            )"
        );

    }

    if($proses){

        echo "
        <script>
            alert('Data berhasil disimpan');
            window.location='index.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Data gagal disimpan');
        </script>
        ";

    }

}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">

        <h2>
            <?= $data ? 'Edit Data Diri' : 'Lengkapi Data Diri'; ?>
        </h2>

        <p>
            Silakan lengkapi informasi pribadi Anda untuk melakukan peminjaman buku.
        </p>

    </div>

    <div class="form-page">

        <form method="POST">

            <div class="form-group">

                <label>Nama Lengkap</label>

                <input
                    type="text"
                    name="nama"
                    value="<?= $data['nama_peminjam'] ?? ''; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"
                    required><?= $data['alamat_peminjam'] ?? ''; ?></textarea>

            </div>

            <div class="form-group">

                <label>Nomor Kontak</label>

                <input
                    type="text"
                    name="kontak"
                    value="<?= $data['no_kontak_peminjam'] ?? ''; ?>"
                    required>

            </div>

            <div class="form-action">

                <button
                    type="submit"
                    name="update"
                    class="btn-save">

                    <?= $data ? 'Simpan Perubahan' : 'Simpan Data'; ?>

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