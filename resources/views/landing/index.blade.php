<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartCeleng</title>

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
          href="{{ asset('assets/css/landing.css') }}">

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg py-3">

        <div class="container">

            <a class="navbar-brand fw-bold"
               href="#">

                SmartCeleng

            </a>

            <button class="navbar-toggler"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item me-3">
                        <a class="nav-link" href="#">
                            Home
                        </a>
                    </li>

                    <li class="nav-item me-3">
                        <a class="nav-link" href="#">
                            Features
                        </a>
                    </li>

                    <li class="nav-item me-3">
                        <a class="nav-link" href="#">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/dashboard"
                           class="btn btn-primary rounded-pill px-4">

                            Dashboard

                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Hero -->
    <section class="hero-section">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <h1 class="hero-title">

                        Belajar Menabung Jadi
                        Lebih Seru 🚀

                    </h1>

                    <p class="hero-text">

                        SmartCeleng membantu anak-anak belajar
                        menabung sejak dini dengan teknologi IoT
                        yang dapat dipantau oleh orang tua
                        secara realtime.

                    </p>

                    <div class="d-flex gap-3 flex-wrap">

                        <a href="/dashboard"
                           class="btn btn-primary btn-lg rounded-pill px-4">

                            Mulai Sekarang

                        </a>

                        <button class="btn btn-light btn-lg rounded-pill px-4">

                            Pelajari Lagi

                        </button>

                    </div>

                </div>

                <div class="col-lg-6 text-center">

                    <img src="{{ asset('assets/images/logo.png') }}"
                         class="img-fluid floating-logo"
                         width="450">

                </div>

            </div>

        </div>

    </section>

    <!-- Features -->
    <section class="features-section">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    Kenapa SmartCeleng?
                </h2>

                <p class="text-muted">

                    Membantu anak belajar finansial sejak dini

                </p>

            </div>

            <div class="row">

                <div class="col-md-4 mb-4">

                    <div class="feature-card">

                        <div class="feature-icon bg-primary-subtle text-primary">
                            <i class="bi bi-wifi"></i>
                        </div>

                        <h5 class="fw-bold">
                            Monitoring Realtime
                        </h5>

                        <p class="text-muted">

                            Orang tua dapat memantau tabungan anak
                            kapan saja dan dimana saja.

                        </p>

                    </div>

                </div>

                <div class="col-md-4 mb-4">

                    <div class="feature-card">

                        <div class="feature-icon bg-success-subtle text-success">
                            <i class="bi bi-piggy-bank"></i>
                        </div>

                        <h5 class="fw-bold">
                            Edukasi Menabung
                        </h5>

                        <p class="text-muted">

                            Membantu anak membangun kebiasaan
                            menabung sejak kecil.

                        </p>

                    </div>

                </div>

                <div class="col-md-4 mb-4">

                    <div class="feature-card">

                        <div class="feature-icon bg-warning-subtle text-warning">
                            <i class="bi bi-bar-chart"></i>
                        </div>

                        <h5 class="fw-bold">
                            Statistik Menabung
                        </h5>

                        <p class="text-muted">

                            Melihat perkembangan tabungan
                            dengan grafik yang interaktif.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>