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

$id_user = $_SESSION['id_user'];

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM staf
     WHERE id_user='$id_user'"
);

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama   = $_POST['nama'];
    $kontak = $_POST['kontak'];
    $shift  = $_POST['shift'];

    if($data){

        $proses = mysqli_query(
            $conn,
            "UPDATE staf SET
                nama_staf='$nama',
                no_kontak_staf='$kontak',
                shift='$shift'
             WHERE id_user='$id_user'"
        );

    }else{

        $proses = mysqli_query(
            $conn,
            "INSERT INTO staf
            (
                id_user,
                nama_staf,
                no_kontak_staf,
                shift
            )
            VALUES
            (
                '$id_user',
                '$nama',
                '$kontak',
                '$shift'
            )"
        );

    }

    if($proses){

        echo "
        <script>
            alert('Data staf berhasil disimpan');
            window.location='index.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Data staf gagal disimpan');
        </script>
        ";

    }

}

include '../template/header.php';
include '../template/sidebar.php';
?>

    <div class="card">

        <h2>
            <?= $data ? 'Edit Data Staf' : 'Lengkapi Data Staf'; ?>
        </h2>

        <p>
            Lengkapi atau perbarui informasi data staf perpustakaan.
        </p>

    </div>

    <div class="form-page">

        <form method="POST">

            <div class="form-group">

                <label>Nama Staf</label>

                <input
                    type="text"
                    name="nama"
                    value="<?= $data['nama_staf'] ?? ''; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Nomor Kontak</label>

                <input
                    type="text"
                    name="kontak"
                    value="<?= $data['no_kontak_staf'] ?? ''; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Shift</label>

                <select
                    name="shift"
                    required>

                    <option value="">
                        -- Pilih Shift --
                    </option>

                    <option
                        value="pagi"
                        <?= (($data['shift'] ?? '') == 'pagi') ? 'selected' : ''; ?>>
                        Pagi
                    </option>

                    <option
                        value="sore"
                        <?= (($data['shift'] ?? '') == 'sore') ? 'selected' : ''; ?>>
                        Sore
                    </option>

                </select>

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