
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="KAS-RT Admin">
    <title>KAS-RT | <?= isset($judul) ? $judul : 'Dashboard'; ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/favicon.png'); ?>">

    <!-- Fonts & Icons -->
    <link href="<?= base_url('assets/css/font-face.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/font-awesome-4.7/css/font-awesome.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/font-awesome-5/css/fontawesome-all.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/mdi-font/css/material-design-iconic-font.min.css'); ?>" rel="stylesheet" media="all">

    <!-- Vendor CSS -->
    <link href="<?= base_url('assets/vendor/bootstrap-4.1/bootstrap.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/animsition/animsition.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/wow/animate.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/css-hamburgers/hamburgers.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/slick/slick.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/select2/select2.min.css'); ?>" rel="stylesheet" media="all">
    <link href="<?= base_url('assets/vendor/perfect-scrollbar/perfect-scrollbar.css'); ?>" rel="stylesheet" media="all">

    <!-- Theme -->
    <link href="<?= base_url('assets/css/theme.css'); ?>" rel="stylesheet" media="all">

    <style>
      .header-desktop3 .header3-wrap{align-items:center;}
      .header__logo img{max-height:52px;height:auto;width:auto;}
      .header__navbar ul{display:flex;align-items:center;gap:.5rem;}
      .header__navbar ul li a{display:inline-flex;align-items:center;gap:.5rem;}
      .header__navbar .bot-line{display:none;}

      .navbar-mobile{box-shadow:0 2px 14px rgba(0,0,0,.06);z-index:1040;}
      .navbar-mobile-brand img{max-height:40px;}
      .navbar-mobile .nav-link{padding:.75rem 1rem;font-weight:500;}
      .navbar-login .btn{padding:.35rem .75rem;}

      .admin-header-spacer{height:76px;}
      @media(min-width:992px){.admin-header-spacer{height:0;}}

      .nav-link.active, .header__navbar a.active{color:#0d6efd!important;}
    </style>

    <script>window.APP_BASE="<?= rtrim(base_url(), '/'); ?>";</script>
</head>

<body class="animsition">
<div class="page-wrapper">
<?php
  // Normalisasi lokasi sekarang
  $cls = strtolower($this->router->class);   // contoh: 'kasrt', 'warga', 'admin'
  $mtd = strtolower($this->router->method);  // contoh: 'index', 'kaskeluar', 'laporan'
  $uri = strtolower(uri_string());

  // Helper kecil buat "active" class
  $is = function(string $c, string $m = null) use ($cls, $mtd) {
      $c = strtolower($c);
      if ($m === null) return $cls === $c;
      return ($cls === $c) && ($mtd === strtolower($m));
  };
?>
  <!-- ===== HEADER DESKTOP (≥ lg) ===== -->
  <header class="header-desktop3 d-none d-lg-block">
    <div class="section__content section__content--p35">
      <div class="header3-wrap d-flex justify-content-between">
        <!-- Logo -->
        <div class="header__logo">
          <a href="<?= site_url('admin'); ?>">
            <img src="<?= base_url('assets/icon-home.png'); ?>" alt="E-KasRT">
          </a>
        </div>

        <!-- Nav -->
        <nav class="header__navbar">
          <ul class="list-unstyled m-0">
            <li>
              <a href="<?= site_url('admin'); ?>" class="<?= $is('admin') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
              </a>
            </li>
            <li>
              <a href="<?= site_url('KasRT'); ?>" class="<?= $is('KasRT','index') ? 'active' : '' ?>">
                <i class="fas fa-plus"></i> Kas Masuk
              </a>
            </li>
            <li>
              <a href="<?= site_url('KasRT/kasKeluar'); ?>" class="<?= $is('KasRT','KasKeluar') ? 'active' : '' ?>">
                <i class="fas fa-minus"></i> Kas Keluar
              </a>
            </li>
            <li>
              <a href="<?= site_url('warga'); ?>" class="<?= $is('warga') ? 'active' : '' ?>">
                <i class="fas fa-check-square"></i> Warga
              </a>
            </li>
            <li>
              <a href="<?= site_url('KasBayar'); ?>" class="<?= $uri==='KasBayar' ? 'active' : '' ?>">
                <i class="fas fa-money-check-alt"></i> Warga Sudah Bayar Kas
              </a>
            </li>
            <li>
              <a href="<?= site_url('KasRT/laporan'); ?>" class="<?= $is('KasRT','laporan') ? 'active' : '' ?>">
                <i class="fas fa-bar-chart-o"></i> Laporan
              </a>
            </li>
            <li>
              <!-- BUG FIX: tambahkan '=' setelah href -->
              <a href="<?= site_url('admin/user'); ?>" class="<?= $uri==='admin/user' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Akses
              </a>
            </li>
          </ul>
        </nav>

        <!-- Account -->
        <div class="header__tool">
          <div class="account-wrap">
            <div class="account-item account-item--style2 clearfix js-item-menu">
              <div class="image">
                <img src="<?= base_url('assets/profil/'. ($user['img'] ?? 'avatar.png')); ?>" alt="User">
              </div>
              <div class="content">
                <a class="js-acc-btn" href="#"><?= htmlspecialchars($user['username'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?></a>
              </div>
              <div class="account-dropdown js-dropdown">
                <div class="account-dropdown__body">
                  <div class="account-dropdown__item">
                    <a href="#!" onclick="changePassword('<?= site_url('admin/changePassword/'. ($user['user_id'] ?? 0)); ?>')">
                      <i class="zmdi zmdi-key"></i> Change Password
                    </a>
                  </div>
                </div>
                <div class="account-dropdown__footer">
                  <a href="<?= site_url('auth/logout'); ?>">
                    <i class="zmdi zmdi-power"></i> Logout
                  </a>
                </div>
              </div>
            </div><!-- /.account-item -->
          </div>
        </div>
      </div><!-- /.header3-wrap -->
    </div>
  </header>
  <!-- ===== END HEADER DESKTOP ===== -->

  <!-- ===== HEADER MOBILE (< lg) ===== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white d-block d-lg-none navbar-mobile fixed-top">
    <div class="container">
      <a class="navbar-brand navbar-mobile-brand" href="<?= site_url('admin'); ?>">
        <img src="<?= base_url('assets/icon-home.png'); ?>" alt="E-KasRT">
      </a>

      <button class="navbar-toggler hamburger hamburger--spin" type="button"
              data-toggle="collapse" data-target="#navbarAdmin"
              aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
        <span class="hamburger-box"><span class="hamburger-inner"></span></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarAdmin">
        <ul class="navbar-nav mr-auto mt-3 mt-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= $is('admin') ? 'active' : '' ?>" href="<?= site_url('admin'); ?>">
              <i class="fas fa-home mr-1"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $is('KasRT','index') ? 'active' : '' ?>" href="<?= site_url('KasRT'); ?>">
              <i class="fas fa-plus mr-1"></i> Kas Masuk
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $is('KasRT','KasKeluar') ? 'active' : '' ?>" href="<?= site_url('KasRT/KasKeluar'); ?>">
              <i class="fas fa-minus mr-1"></i> Kas Keluar
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $is('warga') ? 'active' : '' ?>" href="<?= site_url('warga'); ?>">
              <i class="fas fa-check-square mr-1"></i> Warga
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $uri==='KasBayar' ? 'active' : '' ?>" href="<?= site_url('KasBayar'); ?>">
              <i class="fas fa-money-check-alt mr-1"></i> Warga Sudah Bayar Kas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $is('KasRT','laporan') ? 'active' : '' ?>" href="<?= site_url('KasRT/laporan'); ?>">
              <i class="fas fa-bar-chart-o mr-1"></i> Laporan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $uri==='admin/user' ? 'active' : '' ?>" href="<?= site_url('admin/user'); ?>">
              <i class="fas fa-users mr-1"></i> Akses
            </a>
          </li>
        </ul>

        <div class="navbar-login my-3 my-lg-0">
          <a class="btn btn-outline-primary btn-sm mr-2" href="#!"
             onclick="changePassword('<?= site_url('admin/changePassword/'. ($user['user_id'] ?? 0)); ?>')">
            <i class="zmdi zmdi-key"></i> Password
          </a>
          <a class="btn btn-primary btn-sm" href="<?= site_url('auth/logout'); ?>">
            <i class="zmdi zmdi-power"></i> Logout
          </a>
        </div>
      </div>
    </div>
  </nav>
  <!-- Spacer (mobile) -->
  <div class="admin-header-spacer d-lg-none"></div>
  <!-- ===== END HEADER MOBILE ===== -->

  <div class="container-fluid mt-3">
    <?php
      // Flash message kontekstual (gunakan dari controller: 'message_ctx' => ['class'=>'warga','method'=>'index','html'=>'...'])
      $ctx = $this->session->flashdata('message_ctx');
      if (is_array($ctx) && !empty($ctx['html'])) {
          $okClass  = strtolower($ctx['class'] ?? '');
          $okMethod = strtolower($ctx['method'] ?? '');
          if ($okClass === $cls && ($okMethod === '' || $okMethod === $mtd)) {
              echo $ctx['html'];
          }
      }
      // Fallback legacy (kalau masih ada yang set 'message' biasa)
      if (empty($ctx) && ($legacy = $this->session->flashdata('message'))) {
          echo $legacy;
      }
    ?>
