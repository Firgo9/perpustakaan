<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital — Masuk &amp; Daftar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f3f6fc;
        }

        .container-main {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .main-card {
            width: 100%;
            max-width: 1000px;
            min-height: 580px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .10);
        }

        .left-side {
            width: 50%;
            padding: 55px 45px;
            background: linear-gradient(135deg, #123c69, #247ba0);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-side h1 {
            font-size: 35px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .left-side p {
            line-height: 1.8;
            color: #e4efff;
        }

        .book-icon {
            font-size: 86px;
            margin-bottom: 25px;
            line-height: 1;
        }

        .right-side {
            width: 50%;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            color: #174b7a;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .tabs {
            display: flex;
            background: #edf2f8;
            padding: 5px;
            border-radius: 10px;
            margin: 22px 0;
        }

        .tabs button {
            width: 50%;
            border: none;
            padding: 12px;
            border-radius: 8px;
            background: transparent;
            font-weight: bold;
            color: #526174;
            cursor: pointer;
        }

        .tabs button.active {
            background: #174b7a;
            color: white;
        }

        .form-control {
            padding: 12px;
            margin-top: 6px;
            border-radius: 9px;
        }

        .form-label {
            font-weight: 600;
            margin-top: 12px;
        }

        .btn-main {
            width: 100%;
            padding: 13px;
            background: #174b7a;
            border: none;
            color: white;
            border-radius: 9px;
            margin-top: 22px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-main:hover {
            background: #0e3558;
        }

        .form-box {
            display: none;
        }

        .form-box.active {
            display: block;
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            color: #8993a1;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .main-card {
                flex-direction: column;
            }

            .left-side, .right-side {
                width: 100%;
                padding: 35px 25px;
            }

            .left-side {
                text-align: center;
            }

            .left-side h1 {
                font-size: 27px;
            }

            .book-icon {
                font-size: 55px;
            }
        }
    </style>
</head>

<body>

<div class="container-main">
    <div class="main-card">

        <!-- Bagian Informasi -->
        <div class="left-side">
            <div class="book-icon" aria-hidden="true">
                <svg width="86" height="72" viewBox="0 0 86 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="18" y="8" width="22" height="28" rx="3" fill="#4FD18B"/>
                    <rect x="44" y="14" width="24" height="32" rx="3" fill="#4AA3DF"/>
                    <rect x="12" y="34" width="38" height="10" rx="2.5" fill="#E87A90"/>
                </svg>
            </div>

            <h1>Perpustakaan Digital</h1>

            <p>
                Selamat datang di aplikasi perpustakaan digital.
                Temukan berbagai macam buku, lakukan peminjaman,
                dan nikmati layanan perpustakaan dengan mudah.
            </p>

            <p>
                <strong>Membaca adalah jendela dunia.</strong>
            </p>
        </div>

        <!-- Bagian Login dan Daftar -->
        <div class="right-side">

            <div class="logo">📖 PerpusDigital</div>
            <p class="text-secondary mb-1">
                Silakan masuk atau buat akun untuk melanjutkan.
            </p>

            @if(session('error'))
                <div class="alert alert-danger py-2 mt-2 mb-0">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2 mt-2 mb-0">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tabs">
                <button type="button" id="loginTab" class="active" onclick="showForm('login')">
                    Login
                </button>

                <button type="button" id="registerTab" onclick="showForm('register')">
                    Daftar
                </button>
            </div>

            <!-- FORM LOGIN -->
            <div id="loginForm" class="form-box active">

                <h3>Selamat Datang!</h3>
                <p class="text-secondary">
                    Masuk ke akun perpustakaan kamu.
                </p>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        placeholder="Masukkan email"
                        required>

                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                    <button type="submit" class="btn-main">
                        Login Sekarang
                    </button>
                </form>
            </div>

            <!-- FORM DAFTAR -->
            <div id="registerForm" class="form-box">

                <h3>Buat Akun Baru</h3>
                <p class="text-secondary">
                    Daftarkan diri untuk menggunakan perpustakaan.
                </p>

                <form action="/register" method="POST">
                    @csrf

                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        class="form-control"
                        placeholder="Masukkan nama lengkap"
                        required>

                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        placeholder="Masukkan email"
                        required>

                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        placeholder="Buat password"
                        required>

                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required>

                    <button type="submit" class="btn-main">
                        Daftar Sekarang
                    </button>
                </form>
            </div>

            <div class="footer-text">
                © 2026 Perpustakaan Digital
            </div>

        </div>
    </div>
</div>

<script>
    function showForm(form) {
        document.getElementById('loginForm').classList.remove('active');
        document.getElementById('registerForm').classList.remove('active');

        document.getElementById('loginTab').classList.remove('active');
        document.getElementById('registerTab').classList.remove('active');

        if (form === 'login') {
            document.getElementById('loginForm').classList.add('active');
            document.getElementById('loginTab').classList.add('active');
        } else {
            document.getElementById('registerForm').classList.add('active');
            document.getElementById('registerTab').classList.add('active');
        }
    }
</script>

</body>
</html>