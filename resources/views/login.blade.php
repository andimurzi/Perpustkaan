<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Login - Perpustakaan</title>

    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 15px;
        }
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .brand-icon {
            font-size: 3rem;
            color: #4a6cf7;
            margin-bottom: 15px;
        }
        .form-control-custom {
            border-radius: 10px;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ced4da;
            background-color: #f8f9fa;
        }
        .form-control-custom:focus {
            background-color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(74, 108, 247, 0.15);
            border-color: #4a6cf7;
        }
        .input-group-custom {
            position: relative;
        }
        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            z-index: 10;
            transition: color 0.3s;
        }
        .input-group-custom .form-control-custom:focus + i {
            color: #4a6cf7;
        }
        .btn-custom {
            background: linear-gradient(135deg, #4a6cf7, #314ad0);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(135deg, #314ad0, #2035b0);
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(74, 108, 247, 0.3);
        }
        .register-link a {
            color: #4a6cf7;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="card card-custom p-4">
            <div class="card-body">
                <div class="text-center">
                    <i class="fa-solid fa-book-open-reader brand-icon"></i>
                    <h3 class="fw-bold text-dark mb-1">Perpustakaan</h3>
                    <p class="text-muted small mb-4">Silakan masuk ke akun Anda</p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-3" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-3" role="alert">
                        <ul class="mb-0 list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li><i class="fa-solid fa-circle-xmark me-2"></i>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="/simpanLogin">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label text-secondary small fw-bold">Username</label>
                        <div class="input-group-custom">
                            <input type="text" class="form-control form-control-custom" id="username" name="username" placeholder="Masukkan username" required autofocus>
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-secondary small fw-bold">Password</label>
                        <div class="input-group-custom">
                            <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="Masukkan password" required>
                            <i class="fa-solid fa-lock"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-custom w-100 text-white shadow-sm mb-3">
                        Masuk Sekarang <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                    </button>

                    <p class="text-center register-link small mb-0 mt-3 text-muted">
                        Belum punya akun? <a href="/register">Daftar di sini</a>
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
