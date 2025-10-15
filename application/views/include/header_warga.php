<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KAS-RT Publik</title>

    <link rel="shortcut icon" type="image/png" href="<?= base_url(); ?>assets/favicon.png">
    <!-- Fonts & Icons -->
    <link href="<?= base_url(); ?>assets/css/font-face.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS -->
    <link href="<?= base_url(); ?>assets/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Theme -->
    <link href="<?= base_url(); ?>assets/css/theme.css" rel="stylesheet" media="all">

    <style>
        /* ====== Perapihan Header Publik ====== */
        .header-desktop3 .header3-wrap { align-items: center; }
        .header__navbar ul li a { display: inline-flex; align-items: center; gap: .5rem; }
        .header__navbar .bot-line { display:none; }
        .header__logo img { max-height: 52px; height: auto; width: auto; }

        /* Mobile navbar */
        .navbar-mobile { 
            box-shadow: 0 2px 14px rgba(0,0,0,.06); 
            z-index: 1040; 
        }
        .navbar-mobile-brand img { max-height: 40px; }
        .navbar-mobile .nav-link { padding: .75rem 1rem; font-weight: 500; }
        .navbar-login .btn { padding: .35rem .75rem; }

        /* Spacer agar konten tidak ketutup header mobile fixed-top */
        .public-header-spacer { height: 72px; }
        @media (min-width: 992px){ .public-header-spacer { height: 0; } }

        /* Active state (opsional) */
        .nav-link.active, .header__navbar a.active { color: #0d6efd !important; }
    </style>
</head>

<body class="animsition">
<div class="page-wrapper">

    <!-- ===== HEADER DESKTOP (≥ lg) ===== -->
    <header class="header-desktop3 d-none d-lg-block">
        <div class="section__content section__content--p35">
            <div class="header3-wrap d-flex justify-content-between">
                <div class="header__logo">
                    <a href="<?= base_url('PublicWarga'); ?>" class="d-inline-flex align-items-center">
                        <img src="<?= base_url(); ?>assets/icon-home.png" alt="E-KasRT">
                    </a>
                </div>

                <nav class="header__navbar">
                    <ul class="list-unstyled d-flex align-items-center m-0">
                        <li class="mx-2">
                            <a href="<?= base_url('PublicWarga'); ?>" class="<?= uri_string()=='PublicWarga' ? 'active' : '' ?>">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="mx-2">
                            <a href="<?= base_url('PublicWarga/laporankas'); ?>" class="<?= uri_string()=='PublicWarga/laporankas' ? 'active' : '' ?>">
                                <i class="fas fa-bar-chart"></i> Laporan Kas
                            </a>
                        </li>
                        <li class="mx-2">
                            <a href="<?= base_url('PublicWarga/datawarga'); ?>" class="<?= uri_string()=='PublicWarga/datawarga' ? 'active' : '' ?>">
                                <i class="fas fa-users"></i> Data Warga
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="header__tool">
                    <div class="account-wrap">
                        <div class="account-item account-item--style2 clearfix">
                            <div class="content navbar-login">
                                <a class="btn btn-primary btn-sm" href="<?= base_url('auth') ?>">
                                    <i class="fa fa-sign-in"></i> Login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.header3-wrap -->
        </div>
    </header>
    <!-- ===== END HEADER DESKTOP ===== -->

    <!-- ===== HEADER MOBILE (< lg) ===== -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white d-block d-lg-none navbar-mobile fixed-top">
        <div class="container">
            <a class="navbar-brand navbar-mobile-brand" href="<?= base_url('PublicWarga'); ?>">
                <img src="<?= base_url(); ?>assets/icon-home.png" alt="E-KasRT">
            </a>

            <button class="navbar-toggler hamburger hamburger--spin"
                    type="button"
                    data-toggle="collapse"
                    data-target="#navbarPublic"
                    aria-controls="navbarPublic"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="hamburger-box"><span class="hamburger-inner"></span></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav mr-auto mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= uri_string()=='PublicWarga' ? 'active' : '' ?>" href="<?= base_url('PublicWarga'); ?>">
                            <i class="fas fa-home mr-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= uri_string()=='PublicWarga/laporankas' ? 'active' : '' ?>" href="<?= base_url('PublicWarga/laporankas'); ?>">
                            <i class="fas fa-bar-chart mr-1"></i> Laporan Kas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= uri_string()=='PublicWarga/datawarga' ? 'active' : '' ?>" href="<?= base_url('PublicWarga/datawarga'); ?>">
                            <i class="fas fa-users mr-1"></i> Data Warga
                        </a>
                    </li>
                </ul>
                <div class="my-2 my-lg-0 navbar-login">
                    <a class="btn btn-primary btn-sm" href="<?= base_url('auth') ?>">
                        <i class="fa fa-sign-in"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Spacer agar konten tidak ketutup header mobile -->
    <div class="public-header-spacer d-lg-none"></div>
    <!-- ===== END HEADER MOBILE ===== -->
