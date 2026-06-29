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
require_once '../../classes/BookStack.php';

$data = mysqli_query(
    $conn,
    "SELECT
        peminjaman.*,
        peminjam.nama_peminjam,
        buku.judul_buku
    FROM peminjaman
    JOIN peminjam
        ON peminjaman.id_peminjam = peminjam.id_peminjam
    JOIN buku
        ON peminjaman.id_buku = buku.id_buku
    WHERE peminjaman.status='dikembalikan'
    ORDER BY peminjaman.tgl_pengembalian ASC"
);

$stack = new BookStack();

while($row = mysqli_fetch_assoc($data)){
    $stack->push($row);
}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">
        <h2>Riwayat Pengembalian</h2>
        <p>Daftar riwayat buku yang telah dikembalikan menggunakan struktur data.</p>
    </div>

    <div class="card">

        <?php

        $current = $stack->getTop();

        if($current == null){

        ?>

            <div class="stack-empty">
                <p>Belum ada riwayat pengembalian buku.</p>
            </div>

            <div class="form-action">
                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        <?php

        }else{

            $no = 1;

            while($current != null){

                $class = ($no == 1)
                    ? "stack-item stack-top"
                    : "stack-item";

        ?>

                <div class="<?= $class; ?>">

                    <?php if($no == 1){ ?>

                        <h3 class="stack-title">
                            TOP STACK
                        </h3>

                    <?php } ?>

                    <p>
                        <strong>Nama Peminjam :</strong>
                        <?= $current->data['nama_peminjam']; ?>
                    </p>

                    <p>
                        <strong>Judul Buku :</strong>
                        <?= $current->data['judul_buku']; ?>
                    </p>

                    <p>
                        <strong>Tanggal Pengembalian :</strong>
                        <?= $current->data['tgl_pengembalian']; ?>
                    </p>

                </div>

        <?php

                $current = $current->next;
                $no++;

            }

        ?>

            <div class="form-action">
                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>