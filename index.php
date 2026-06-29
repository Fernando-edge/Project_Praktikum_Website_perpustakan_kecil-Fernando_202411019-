<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f4f6f9;
        }

        .login-card{
            max-width: 450px;
            margin: 100px auto;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
        }

        .card-header{
            background: #0d6efd;
            color: white;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding: 20px;
            border-radius: 15px 15px 0 0 !important;
        }

        .btn-login{
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card login-card">

        <div class="card-header">
            📚 Perpustakaan
        </div>

        <div class="card-body">

            <h4 class="text-center mb-4">
                Login
            </h4>

            <form action="proses_login.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Username atau Email
                    </label>

                    <input
                        type="text"
                        name="login_input"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >
                </div>

                <button
                    type="submit"
                    name="login"
                    class="btn btn-primary btn-login"
                >
                    Login
                </button>

            </form>

            <hr>

            <div class="text-center">

                Belum punya akun?

                <a href="register.php">
                    Registrasi
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>