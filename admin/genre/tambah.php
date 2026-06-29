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

if (isset($_POST['simpan'])) {

    $genre = $_POST['genre'];

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM genre
         WHERE genre='$genre'"
    );

    if (mysqli_num_rows($cek) > 0) {

        echo "
        <script>
            alert('Genre sudah ada');
        </script>
        ";

    } else {

        $simpan = mysqli_query(
            $conn,
            "INSERT INTO genre (genre)
             VALUES ('$genre')"
        );

        if ($simpan) {

            echo "
            <script>
                alert('Genre berhasil ditambahkan');
                window.location='index.php';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('Genre gagal ditambahkan');
            </script>
            ";
        }
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Tambah Genre</h2>
        <p>Masukkan data genre baru ke dalam sistem.</p>
    </div>

    <div class="form-page">

        <form method="POST">

            <div class="form-group">
                <label>Nama Genre</label>

                <input
                    type="text"
                    name="genre"
                    placeholder="Masukkan nama genre"
                    required>
            </div>

            <div class="form-action">

                <button
                    type="submit"
                    name="simpan"
                    class="btn-save">
                    Simpan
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