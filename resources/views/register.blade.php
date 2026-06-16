<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Daftar - Perpustakaan</title>

    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
        }
        .register-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        .card-simple {
            background: #ffffff;
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .form-control-simple {
            border-radius: 6px;
            padding: 10px 12px;
            border: 1px solid #cccccc;
        }
        .form-control-simple:focus {
            border-color: #4e73df;
            box-shadow: none;
            background-color: #fff;
        }
        .btn-simple {
            background-color: #4e73df;
            border: none;
            border-radius: 6px;
            padding: 10px;
            font-weight: 500;
        }
        .btn-simple:hover {
            background-color: #3b59b6;
        }
        .login-link a {
            color: #4e73df;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-container">
        <div class="card card-simple p-3">
            <div class="card-body">
                <h4 class="text-center fw-bold text-dark mb-4">Daftar Akun Baru</h4>

                <form method="POST" action="/simpanDaftar">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label text-dark small fw-bold">Username</label>
                        <input type="text" placeholder="Masukkan username" class="form-control form-control-simple" id="username"
                            name="username" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label text-dark small fw-bold">Email</label>
                        <input type="email" placeholder="contoh@email.com" class="form-control form-control-simple" id="email"
                            name="email" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-dark small fw-bold">Password</label>
                        <input type="password" placeholder="Masukkan password" class="form-control form-control-simple" id="password"
                            name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-simple w-100 mb-3">Daftar</button>

                    <p class="text-center login-link small mb-0 mt-2 text-muted">
                        Sudah punya akun? <a href="/login">Login di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
</body>

</html>
