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
require_once '../../classes/BookQueue.php';

if (isset($_POST['setujui'])) {

    $id = $_POST['id'];

    mysqli_query(
        $conn,
        "UPDATE peminjaman
         SET status='disetujui'
         WHERE id_peminjaman='$id'"
    );

    header("Location: index.php");
    exit;
}

if (isset($_POST['tolak'])) {

    $id = $_POST['id'];

    mysqli_query(
        $conn,
        "UPDATE peminjaman
         SET status='ditolak'
         WHERE id_peminjaman='$id'"
    );

    header("Location: index.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT
        peminjaman.*,
        peminjam.nama_peminjam,
        peminjam.alamat_peminjam,
        peminjam.no_kontak_peminjam,
        buku.judul_buku
     FROM peminjaman
     JOIN peminjam
        ON peminjaman.id_peminjam = peminjam.id_peminjam
     JOIN buku
        ON peminjaman.id_buku = buku.id_buku
     ORDER BY peminjaman.id_peminjaman ASC"
);

// Membentuk Queue
$queue = new BookQueue();
$rows = [];

while ($row = mysqli_fetch_assoc($data)) {

    if ($row['status'] == 'menunggu') {
        $queue->enqueue($row);
    }

    $rows[] = $row;
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="card">
    <h2>Kelola Peminjaman</h2>
    <div style="display:flex; justify-content:space-between; align-items:center;">

        <a href="pengembalian.php" class="btn btn-primary">
            Riwayat Pengembalian
        </a>

    </div>
</div>

<div class="card">
    <table class="table-modern">

        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kontak</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($rows as $row) { ?>

            <tr>

                <td><?= $row['nama_peminjam']; ?></td>

                <td><?= $row['alamat_peminjam']; ?></td>

                <td><?= $row['no_kontak_peminjam']; ?></td>

                <td><?= $row['judul_buku']; ?></td>

                <td><?= ucfirst($row['status']); ?></td>

                <td>

                    <?php if (
                        $row['status'] == 'menunggu' &&
                        $queue->isFront($row['id_peminjaman'])
                    ) { ?>

                        <form method="POST" style="display:flex; gap:5px;">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= $row['id_peminjaman']; ?>"
                            >

                            <button
                                class="btn btn-success"
                                name="setujui">
                                Setujui
                            </button>

                            <button
                                class="btn btn-danger"
                                name="tolak">
                                Tolak
                            </button>

                        </form>

                    <?php } elseif ($row['status'] == 'menunggu') { ?>

                        <span
                            style="
                                background:#ffc107;
                                color:#000;
                                padding:6px 10px;
                                border-radius:4px;
                                font-size:12px;
                                font-weight:bold;
                            ">
                            Menunggu Giliran
                        </span>

                    <?php } elseif ($row['status'] == 'disetujui') { ?>

                        <a
                            class="btn btn-primary"
                            href="kembalikan.php?id=<?= $row['id_peminjaman']; ?>">
                            Kembalikan
                        </a>

                        <?php  } elseif ($row['status'] == 'dikembalikan') { ?>

                        <span
                            style="
                                color:lawngreen;
                                font-weight;bold;
                                ">
                                dikembalikan
                            </span>

                    <?php } else { ?>

                        <span
                            style="
                                color:red;
                                font-weight:bold;
                            ">
                            Ditolak
                        </span>

                    <?php } ?>

                </td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>