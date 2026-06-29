<?php

session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $login_input = mysqli_real_escape_string(
        $conn,
        $_POST['login_input']
    );

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE (username = '$login_input'
         OR email = '$login_input')
         AND password = '$password'"
    );

    if (mysqli_num_rows($query) == 1) {

        $user = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {

            header("Location: admin/dashboard.php");

        } else {

            header("Location: user/dashboard.php");

        }

        exit;

    } else {

        echo "
        <script>
            alert('Username/Email atau Password salah!');
            window.location='index.php';
        </script>
        ";
    }
}

?>