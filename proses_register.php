<?php

include 'koneksi.php';

if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

    // Semua yang register otomatis menjadi user
    $role = 'user';

    // Cek username
    $cek_username = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE username = '$username'"
    );

    if (mysqli_num_rows($cek_username) > 0) {

        echo "
        <script>
            alert('Username sudah digunakan!');
            window.location='register.php';
        </script>
        ";

        exit;
    }

    // Cek email
    $cek_email = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE email = '$email'"
    );

    if (mysqli_num_rows($cek_email) > 0) {

        echo "
        <script>
            alert('Email sudah digunakan!');
            window.location='register.php';
        </script>
        ";

        exit;
    }

    // Simpan data
    $simpan = mysqli_query(
        $conn,
        "INSERT INTO users
        (
            username,
            email,
            password,
            role
        )
        VALUES
        (
            '$username',
            '$email',
            '$password',
            '$role'
        )"
    );

    if ($simpan) {

        echo "
        <script>
            alert('Registrasi berhasil!');
            window.location='index.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Registrasi gagal!');
            window.location='register.php';
        </script>
        ";
    }
}

?>