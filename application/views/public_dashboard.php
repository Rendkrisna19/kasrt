<?php $this->load->view('include/header_warga'); ?>

<style>
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e0e7ef 100%) !important;
    }
    .dashboard-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: .5em;
        letter-spacing: .5px;
    }
    .dashboard-desc {
        font-size: 1.05rem;
        color: #6b7280;
        margin-bottom: 2em;
    }
    .card-dashboard {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        transition: transform .2s, box-shadow .2s;
        cursor: pointer;
        height: 100%;
    }
    .card-dashboard:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(0,0,0,.12);
    }
    .card-dashboard .card-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #1f2937;
    }
    .card-dashboard .card-text {
        color: #4b5563;
        margin-bottom: 0;
    }
    @media (max-width: 767.98px) {
        .dashboard-title { font-size: 1.6rem; }
        .dashboard-desc  { font-size: .95rem; }
        .card-dashboard .fa { font-size: 2rem !important; }
        .container .row { margin-left: 0; margin-right: 0; }
    }
    .footer-public {
        margin-top: 3.25rem;
        padding: 1.25rem 0 .75rem;
        text-align: center;
        color: #9ca3af;
        font-size: .95rem;
    }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-11 col-md-10 col-lg-8 text-center mb-4">
            <h1 class="dashboard-title">Selamat Datang di Sistem Informasi Kas RT</h1>
            <p class="dashboard-desc">
                Akses publik untuk melihat laporan kas dan data warga RT secara transparan dan mudah.
            </p>
        </div>
    </div>

    <div class="row justify-content-center">
        <!-- Card Laporan Kas -->
        <div class="col-11 col-sm-6 col-lg-4 mb-4 d-flex">
            <a href="<?= base_url('PublicWarga/laporankas') ?>" class="text-decoration-none w-100">
                <div class="card card-dashboard text-center">
                    <div class="card-body">
                        <i class="fa fa-file-text fa-3x mb-3 text-primary" aria-hidden="true"></i>
                        <h4 class="card-title">Laporan Kas</h4>
                        <p class="card-text">Lihat rekap kas masuk, kas keluar, dan saldo kas RT.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Data Warga -->
        <div class="col-11 col-sm-6 col-lg-4 mb-4 d-flex">
            <a href="<?= base_url('PublicWarga/datawarga') ?>" class="text-decoration-none w-100">
                <div class="card card-dashboard text-center">
                    <div class="card-body">
                        <i class="fa fa-users fa-3x mb-3 text-success" aria-hidden="true"></i>
                        <h4 class="card-title">Data Warga</h4>
                        <p class="card-text">Lihat daftar warga RT beserta detailnya.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="footer-public">
    &copy; <?= date('Y') ?> KAS-RT. Akses Publik | Transparansi Kas &amp; Data Warga
</div>

<?php $this->load->view('include/footer'); ?>
