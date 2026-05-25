<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCeleng - Menabung Jadi Seru!</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Fredoka+One&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fs-3 text-primary" href="#home">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
                <span style="color: #fb8500;">Smart</span><span style="color: #219ebc;">Celeng</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-1 text-primary"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-lg-center gap-2 gap-lg-4 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="#home">🏠 Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="#features">✨ Fitur Seru</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="#about">👋 Tentang Kami</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <a href="/dashboard" class="btn btn-custom-primary btn-lg rounded-pill px-4 fw-bold">
                        🎮 Masuk Dashboard
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero / Home -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                    <span class="hero-badge">
                        🌟 Misi Menabung Dimulai! 🌟
                    </span>
                    <h1 class="hero-title">
                        Belajar Menabung Jadi Petualangan Seru! 🚀
                    </h1>
                    <p class="hero-text">
                        SmartCeleng mengajak anak-anak belajar mengelola uang layaknya pahlawan! Dengan celengan canggih yang terhubung ke HP Ayah/Bunda.
                    </p>
                    <div class="d-flex gap-3 flex-wrap mt-4 justify-content-center justify-content-lg-start">
                        <a href="/dashboard" class="btn btn-custom-primary btn-lg rounded-pill px-4 fw-bold">
                            🚀 Mulai Petualangan
                        </a>
                        <a href="#about" class="btn btn-outline-info text-info btn-lg rounded-pill px-4 fw-bold border-2" style="background: white;">
                            👀 Lihat Dulu
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <!-- Placeholder for Hero Image / Celengan -->
                        <img src="{{ asset('assets/images/logo.png') }}" alt="SmartCeleng" class="img-fluid floating-logo" width="450" style="filter: drop-shadow(0 20px 10px rgba(0,0,0,0.1));">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-2 mb-3 border border-dark">🎯 Fitur Super Canggih!</span>
                <h2 class="fw-bold" style="color: #023047; font-size: 2.5rem;">
                    Kenapa Pilih SmartCeleng?
                </h2>
                <p class="text-muted fs-5">
                    Senjata rahasia untuk melatih kemandirian finansial anak.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper bg-danger-subtle text-danger">
                            <i class="bi bi-phone-vibrate"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #023047;">Pantau dari Jauh 📡</h4>
                        <p class="text-muted fw-medium">
                            Ayah dan Bunda bisa lihat isi tabungan anak dari HP secara langsung. Uang masuk? Langsung ada notifikasinya!
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper bg-success-subtle text-success">
                            <i class="bi bi-trophy"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #023047;">Capai Target Impian 🎯</h4>
                        <p class="text-muted fw-medium">
                            Anak bisa mengatur target (misal: beli mainan baru) dan melihat progress-nya seperti bermain game yang seru.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper bg-warning-subtle text-warning">
                            <i class="bi bi-star"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #023047;">Statistik Keren 📊</h4>
                        <p class="text-muted fw-medium">
                            Riwayat menabung disajikan dengan grafik warna-warni yang mudah dimengerti anak maupun orang tua.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-card text-center mx-auto" style="max-width: 900px;">
                <span class="badge bg-info text-white fs-6 rounded-pill px-3 py-2 mb-3">👋 Halo Semua!</span>
                <h2 class="fw-bold mb-4" style="color: #023047; font-size: 2.5rem;">
                    Tentang Misi Kami
                </h2>
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-5 text-center mb-4 mb-md-0">
                        <div class="about-emoji">👨‍👩‍👧‍👦</div>
                    </div>
                    <div class="col-md-7 text-center text-md-start">
                        <p class="fs-5 fw-medium text-secondary mb-3">
                            Kami percaya bahwa kebiasaan baik harus ditanamkan sejak dini. Menabung bukan hanya sekadar menyimpan uang, tapi belajar kesabaran, kedisiplinan, dan menghargai proses.
                        </p>
                        <p class="fs-5 fw-medium text-secondary">
                            <strong>SmartCeleng</strong> hadir untuk menjembatani antara metode menabung tradisional dengan teknologi modern (Internet of Things), membuat anak senang dan orang tua tenang.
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