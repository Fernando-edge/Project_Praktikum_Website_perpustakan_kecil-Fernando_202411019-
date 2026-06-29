<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f4f6f9;
        }

        .register-card{
            max-width: 500px;
            margin: 70px auto;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
        }

        .card-header{
            background: #198754;
            color: white;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding: 20px;
            border-radius: 15px 15px 0 0 !important;
        }

        .btn-register{
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card register-card">

        <div class="card-header">
            📚 Perpustakaan
        </div>

        <div class="card-body">

            <h4 class="text-center mb-4">
                Register User
            </h4>

            <form action="proses_register.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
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
                    name="register"
                    class="btn btn-success btn-register"
                >
                    Register
                </button>

            </form>

            <hr>

            <div class="text-center">

                Sudah punya akun?

                <a href="index.php">
                    Login
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>