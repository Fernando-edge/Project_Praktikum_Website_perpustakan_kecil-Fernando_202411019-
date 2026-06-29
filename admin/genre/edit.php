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

$query = mysqli_query(
    $conn,
    "SELECT * FROM genre
     WHERE id_genre='$id'"
);

if (mysqli_num_rows($query) == 0) {

    echo "
    <script>
        alert('Data genre tidak ditemukan');
        window.location='index.php';
    </script>
    ";

    exit;
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $genre = $_POST['genre'];

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM genre
         WHERE genre='$genre'
         AND id_genre!='$id'"
    );

    if (mysqli_num_rows($cek) > 0) {

        echo "
        <script>
            alert('Genre sudah digunakan');
        </script>
        ";

    } else {

        $update = mysqli_query(
            $conn,
            "UPDATE genre SET
                genre='$genre'
             WHERE id_genre='$id'"
        );

        if ($update) {

            echo "
            <script>
                alert('Genre berhasil diperbarui');
                window.location='index.php';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('Genre gagal diperbarui');
            </script>
            ";
        }
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Edit Genre</h2>
        <p>Perbarui data genre yang dipilih.</p>
    </div>

    <div class="form-page">

        <form method="POST">

            <div class="form-group">
                <label>Nama Genre</label>

                <input
                    type="text"
                    name="genre"
                    value="<?= $data['genre']; ?>"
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