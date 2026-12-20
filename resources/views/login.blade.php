<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card {
            width: 100%;
            max-width: 640px;
            background-color: #f4cb2a;
            border: 2px solid #111111;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            padding: 2.5rem 2.5rem 3rem;
        }

        .logo-box {
            width: 84px;
            height: 84px;
            object-fit: contain;
            background-color: #f4cb2a;
            border: 1.5px solid #111111;
            flex-shrink: 0;
        }

        .login-card .form-control {
            background-color: #ffffff;
            color: #111111;
            border: 1.5px solid #111111;
            border-radius: 0;
        }

        .login-card .form-control:focus {
            border-color: #111111;
            box-shadow: 0 0 0 0.2rem rgba(17, 17, 17, 0.2);
        }

        .btn-login {
            background-color: #111111;
            border: 1.5px solid #111111;
            border-radius: 2px;
            color: #f4cb2a;
            font-weight: 600;
            min-width: 120px;
            padding: 0.45rem 1.75rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            background-color: #2b2b2b;
            border-color: #111111;
            color: #ffd93d;
        }

        @media (max-width: 575.98px) {
            .login-card {
                padding: 1.75rem 1.25rem 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        {{-- Logo + Judul --}}
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3 mb-2 text-center text-sm-start">
            <img src="{{ asset('assets/LOGO.jpeg') }}" alt="Logo Loka Komputer" class="logo-box">
            <h5 class="mb-0 fw-semibold" style="color: #111111;">Penggajian Karyawan Loka Komputer</h5>
        </div>

        <h5 class="text-center fw-semibold mb-5" style="color: #111111;">Login</h5>

        @if ($errors->any())
            <div class="alert alert-danger border-danger py-2 small text-center mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="row mb-3 align-items-center justify-content-center">
                <label for="email" class="col-sm-3 col-form-label text-sm-end text-nowrap fw-medium" style="color: #111111;">Email :</label>
                <div class="col-sm-6">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control form-control-sm"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="row mb-4 align-items-center justify-content-center">
                <label for="password" class="col-sm-3 col-form-label text-sm-end text-nowrap fw-medium" style="color: #111111;">Password :</label>
                <div class="col-sm-6">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control form-control-sm"
                        required
                    >
                </div>
            </div>

            <div class="text-center pt-2">
                <button type="submit" class="btn btn-login">Login</button>
            </div>