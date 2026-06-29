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
require_once '../../classes/BookLinkedList.php';

// Ambil data dari database
$data = mysqli_query($conn, "
    SELECT
        buku.*,
        genre.genre
    FROM buku
    LEFT JOIN genre
        ON buku.id_genre = genre.id_genre
    ORDER BY buku.id_buku DESC
");

// Membentuk Linked List dari hasil query
$bookList = new BookLinkedList();

while ($row = mysqli_fetch_assoc($data)) {
    $bookList->insert($row);
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="card">
    <h2>Data Buku</h2>
</div>

<div class="card">
    <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="card">

    <table class="table-modern">

        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Genre</th>
                <th>Tanggal Terbit</th>
                <th>Penulis</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php
            $no = 1;

            // Traversal Linked List
            $current = $bookList->getHead();

            while ($current != null) {

                $row = $current->data;
            ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                    <td><?= htmlspecialchars($row['genre']) ?></td>
                    <td><?= htmlspecialchars($row['tgl_terbit']) ?></td>
                    <td><?= htmlspecialchars($row['nama_penulis']) ?></td>

                    <td>
                        <a class="btn btn-warning"
                            href="edit.php?id=<?= $row['id_buku'] ?>">
                            Edit
                        </a>

                        <a class="btn btn-danger"
                            href="../hapus.php?tabel=buku&id=<?= $row['id_buku'] ?>"
                            onclick="return confirm('Yakin ingin menghapus buku ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php

                // Pindah ke node berikutnya
                $current = $current->next;
            }

            ?>

        </tbody>

    </table>

</div>

</body>
</html>