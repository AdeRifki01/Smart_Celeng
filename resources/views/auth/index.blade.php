<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>SmartCeleng Auth</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet"
          href="{{ asset('assets/css/auth.css') }}">

</head>
<body>

<div class="auth-wrapper">

    <!-- Left -->
    <div class="auth-left">

        <div class="auth-content">

            <img src="{{ asset('assets/images/logo.png') }}"
                 width="220"
                 class="mb-4 floating-logo">

            <h1 class="fw-bold mb-3">

                SmartCeleng 🚀

            </h1>

            <p>

                Belajar menabung jadi lebih seru,
                modern, dan bisa dipantau orang tua
                secara realtime.

            </p>

        </div>

    </div>

    <!-- Right -->
    <div class="auth-right">

        <div class="form-box">

            <!-- Toggle -->
            <div class="toggle-box mb-4">

                <button class="toggle-btn active"
                        id="loginBtn">

                    Login

                </button>

                <button class="toggle-btn"
                        id="registerBtn">

                    Register

                </button>

            </div>

            <!-- Login Form -->
            <div id="loginForm">

                <h3 class="fw-bold mb-4">
                    Selamat Datang 👋
                </h3>

                <form action="/dashboard">

                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               class="form-control form-custom"
                               placeholder="Masukkan email">

                    </div>

                    <div class="mb-4">

                        <label>Password</label>

                        <input type="password"
                               class="form-control form-custom"
                               placeholder="Masukkan password">

                    </div>

                    <button class="btn btn-primary w-100 btn-lg rounded-pill">

                        Login Sekarang

                    </button>

                </form>

            </div>

            <!-- Register Form -->
            <div id="registerForm"
                 style="display:none;">

                <h3 class="fw-bold mb-4">
                    Buat Akun Baru 🚀
                </h3>

                <form action="/dashboard">

                    <div class="mb-3">

                        <label>Nama Lengkap</label>

                        <input type="text"
                               class="form-control form-custom"
                               placeholder="Masukkan nama">

                    </div>

                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               class="form-control form-custom"
                               placeholder="Masukkan email">

                    </div>

                    <div class="mb-4">

                        <label>Password</label>

                        <input type="password"
                               class="form-control form-custom"
                               placeholder="Masukkan password">

                    </div>

                    <button class="btn btn-primary w-100 btn-lg rounded-pill">

                        Daftar Sekarang

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script src="{{ asset('assets/js/auth.js') }}"></script>

</body>
</html>