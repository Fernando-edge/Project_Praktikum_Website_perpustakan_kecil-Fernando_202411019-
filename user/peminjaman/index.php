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
    "SELECT * FROM peminjam
     WHERE id_user='$id_user'"
);

$data_peminjam = mysqli_fetch_assoc($peminjam);

if(!$data_peminjam){
    header("Location: ../profil/index.php");
    exit;
}

$id_peminjam = $data_peminjam['id_peminjam'];

$data = mysqli_query(
    $conn,
    "SELECT
        peminjaman.*,
        buku.judul_buku
     FROM peminjaman
     JOIN buku
     ON peminjaman.id_buku = buku.id_buku
     WHERE peminjaman.id_peminjam='$id_peminjam'
     ORDER BY peminjaman.id_peminjaman DESC"
);

include '../template/header.php';
include '../template/sidebar.php';
?>


    <div class="card">
        <h2>Peminjaman Saya</h2>
        <p>Daftar seluruh pengajuan peminjaman buku yang telah Anda lakukan.</p>
    </div>

    <div class="card">

        <a
            href="tambah.php"
            class="btn btn-primary">
            + Ajukan Peminjaman
        </a>

    </div>

    <div class="table-container">

        <table class="table-modern">

            <thead>
                <tr>
                    <th width="70">No</th>
                    <th>Judul Buku</th>
                    <th width="180">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php

            if(mysqli_num_rows($data) > 0){

                $no = 1;

                while($row = mysqli_fetch_assoc($data)){

            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['judul_buku']; ?></td>

                    <td>

                        <?php
                        if($row['status'] == 'menunggu'){
                            echo '<span class="badge badge-warning">Menunggu</span>';
                        }elseif($row['status'] == 'disetujui'){
                            echo '<span class="badge badge-success">Disetujui</span>';
                        }elseif($row['status'] == 'ditolak'){
                            echo '<span class="badge badge-danger">Ditolak</span>';
                        }elseif($row['status'] == 'dikembalikan'){
                            echo '<span class="badge badge-secondary">Dikembalikan</span>';
                        }else{
                            echo ucfirst($row['status']);
                        }
                        ?>

                    </td>

                </tr>

            <?php

                }

            }else{

            ?>

                <tr>

                    <td colspan="3" style="text-align:center;">
                        Belum ada data peminjaman.
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="form-action">

        <a
            href="../dashboard.php"
            class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

</body>
</html>