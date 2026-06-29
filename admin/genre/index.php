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

$data = mysqli_query(
    $conn,
    "SELECT * FROM genre
     ORDER BY id_genre DESC"
);

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Data Genre</h2>
    </div>

    <div class="card">
        <a href="tambah.php" class="btn btn-primary">+ Tambah Genre</a>
    </div>

    <div class="card">

        <table class="table-modern">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Genre</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($data)) {
                ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['genre']; ?></td>

                    <td>
                        <a class="btn btn-warning"
                           href="edit.php?id=<?= $row['id_genre']; ?>">
                            Edit
                        </a>

                        <a class="btn btn-danger"
                           href="../hapus.php?tabel=genre&id=<?= $row['id_genre']; ?>"
                           onclick="return confirm('Yakin ingin menghapus genre ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

                <?php } ?>

            </tbody>

        </table>

</div>

</body>
</html>