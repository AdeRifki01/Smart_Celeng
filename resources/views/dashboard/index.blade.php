@extends('layouts.app')

@section('content')

<!-- Hero Dashboard -->
<!-- Hero Dashboard -->
<div class="hero-dashboard mb-4">

    <div class="hero-overlay"></div>

    <div class="row align-items-center position-relative">

        <!-- Left Content -->
        <div class="col-lg-8">

            <span class="hero-badge">

                Smart Saving System 🚀

            </span>

            <h1 class="hero-title-dashboard">

                Halo Ade 👋
                Yuk lanjut menabung hari ini!

            </h1>

            <p class="hero-description">

                Pantau perkembangan tabungan anak
                secara realtime dan bantu mereka
                mencapai impian kecilnya ✨

            </p>

            <div class="d-flex gap-3 flex-wrap">

                <button class="btn btn-light btn-lg rounded-pill px-4">

                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Target

                </button>

                <button class="btn btn-outline-light btn-lg rounded-pill px-4">

                    <i class="bi bi-graph-up me-2"></i>
                    Statistik

                </button>

            </div>

        </div>

        <!-- Right Logo -->
        <div class="col-lg-4 text-center">

            <img src="{{ asset('assets/images/logo.png') }}"
                 class="img-fluid floating-logo"
                 width="250">

        </div>

    </div>

</div>

<!-- Quick Action -->
<div class="row mb-4">

    <div class="col-md-4 mb-3">

        <div class="quick-action">

            <div class="icon-action bg-primary-subtle text-primary">
                <i class="bi bi-plus-circle-fill"></i>
            </div>

            <div>
                <h6 class="fw-bold mb-1">
                    Tambah Target
                </h6>

                <small class="text-muted">
                    Buat target tabungan baru
                </small>
            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="quick-action">

            <div class="icon-action bg-success-subtle text-success">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <div>
                <h6 class="fw-bold mb-1">
                    Lihat Statistik
                </h6>

                <small class="text-muted">
                    Pantau perkembangan tabungan
                </small>
            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="quick-action">

            <div class="icon-action bg-warning-subtle text-warning">
                <i class="bi bi-wallet-fill"></i>
            </div>

            <div>
                <h6 class="fw-bold mb-1">
                    Riwayat Menabung
                </h6>

                <small class="text-muted">
                    Lihat aktivitas terakhir
                </small>
            </div>

        </div>

    </div>

</div>

<div class="row">

    <!-- Total Tabungan -->
    <div class="col-md-4 mb-4">

        <div class="card card-custom p-4 card-hover stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h6>Total Tabungan</h6>

                    <h2 class="fw-bold text-primary">
                        Rp 120.000
                    </h2>
                </div>

                <div class="icon-card bg-primary-subtle text-primary">
                    <i class="bi bi-wallet2"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- Target -->
    <div class="col-md-4 mb-4">

        <div class="card card-custom p-4 card-hover">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h6>Target Menabung</h6>

                    <h2 class="fw-bold text-success">
                        70%
                    </h2>
                </div>

                <div class="icon-card bg-success-subtle text-success">
                    <i class="bi bi-bullseye"></i>
                </div>

            </div>

            <div class="progress mt-3"
                 style="height: 10px; border-radius: 20px;">

                <div class="progress-bar bg-success"
                     style="width:70%">
                </div>

            </div>

        </div>

    </div>

    <!-- Hari Menabung -->
    <div class="col-md-4 mb-4">

        <div class="card card-custom p-4 card-hover">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h6>Hari Menabung</h6>

                    <h2 class="fw-bold text-warning">
                        15 Hari
                    </h2>
                </div>

                <div class="icon-card bg-warning-subtle text-warning">
                    <i class="bi bi-calendar-check"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <!-- Grafik -->
    <div class="col-lg-8 mb-4">

        <div class="card card-custom p-4">

            <div class="d-flex justify-content-between mb-4">

                <h5 class="fw-bold">
                    Grafik Tabungan
                </h5>

                <span class="text-muted">
                    Mingguan
                </span>

            </div>

            <canvas id="savingChart"></canvas>

        </div>

    </div>

    <!-- Riwayat -->
    <div class="col-lg-4 mb-4">

        <div class="card card-custom p-4">

            <h5 class="fw-bold mb-4">
                Riwayat Menabung
            </h5>

            <div class="history-item">
                <strong>+ Rp2.000</strong>
                <small>Hari ini</small>
            </div>

            <div class="history-item">
                <strong>+ Rp5.000</strong>
                <small>Kemarin</small>
            </div>

            <div class="history-item">
                <strong>+ Rp1.000</strong>
                <small>2 Hari lalu</small>
            </div>

        </div>

    </div>

</div>
@endsection