<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">
    <title>Login | KAS-RT</title>

    <link rel="shortcut icon" type="image/png" href="<?= base_url(); ?>assets/favicon.png">
    <link href="<?= base_url(); ?>assets/css/font-face.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">
    <link href="<?= base_url(); ?>assets/css/theme.css" rel="stylesheet" media="all">
</head>

<body class="animsition">
<div class="page-wrapper">
    <div class="page-content--bge5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6"> 
                    <div class="login-wrap">
                        <div class="login-content"> 
                            <div class="login-logo text-center"> <a href="#">
                                    <img src="<?= base_url(); ?>assets/icon.png" alt="E-Kas">
                                </a>
                            </div>

                            <div class="login-form">
                                <?php
                                // ===== Tampilkan pesan kontekstual HANYA untuk auth/index =====
                                $ctx = $this->session->flashdata('message_ctx');
                                if (is_array($ctx) && !empty($ctx['html'])) {
                                    $cls = strtolower($ctx['class'] ?? '');
                                    $mtd = strtolower($ctx['method'] ?? '');
                                    if ($cls === 'auth' && ($mtd === 'index' || $mtd === '')) {
                                        echo $ctx['html']; // HTML alert dari controller
                                    }
                                }
                                ?>

                                <form action="<?= site_url('auth'); ?>" method="post">
                                    <?php // === CSRF (opsional, jika diaktifkan di config) ===
                                    if ($this->security->get_csrf_token_name()) : ?>
                                        <input type="hidden"
                                               name="<?= $this->security->get_csrf_token_name(); ?>"
                                               value="<?= $this->security->get_csrf_hash(); ?>">
                                    <?php endif; ?>

                                    <div class="form-group">
                                        <label>Username</label>
                                        <input class="au-input au-input--full"
                                               type="text" name="username"
                                               placeholder="Masukan Username"
                                               value="<?= set_value('username'); ?>">
                                        <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                        <?= form_error('username','<small class="text-danger pl-3">','</small>'); ?>
                                    </div>

                                    <div class="form-group position-relative">
                                        <label>Password</label>
                                        <input class="au-input au-input--full"
                                               type="password" name="password" id="loginPassword"
                                               placeholder="Masukan Password">
                                        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                                        <span class="toggle-password"
                                              style="position:absolute;top:38px;right:20px;cursor:pointer;z-index:2;">
                                            <i class="fa fa-eye" id="togglePasswordIcon"></i>
                                        </span>
                                        <?= form_error('password','<small class="text-danger pl-3">','</small>'); ?>
                                    </div>

                                    <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit">Login</button>

                                    <div class="text-center mt-2">
                                        <a href="#" data-toggle="modal" data-target="#forgotPasswordModal">Lupa Password?</a>
                                    </div>
                                </form>
                            </div>

                            <div class="text-center mt-3">
                                <a href="<?= site_url('publicwarga'); ?>" class="btn btn-link">
                                    Lihat Data Warga & Laporan Kas Publik
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="forgotPasswordModal" tabindex="-1" role="dialog" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= site_url('auth/forgotPassword'); ?>" method="post" class="modal-content">
            <?php if ($this->security->get_csrf_token_name()) : ?>
                <input type="hidden"
                       name="<?= $this->security->get_csrf_token_name(); ?>"
                       value="<?= $this->security->get_csrf_hash(); ?>">
            <?php endif; ?>
            <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel">Reset Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mereset password? Password baru akan digenerate otomatis oleh sistem.</p>
                <div class="form-group">
                    <label>Masukkan Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Username">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Setuju & Reset</button>
            </div>
        </form>
    </div>
</div>
<script src="<?= base_url(); ?>assets/vendor/jquery-3.2.1.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/bootstrap-4.1/popper.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/bootstrap-4.1/bootstrap.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/slick/slick.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/wow/wow.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/animsition/animsition.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/counter-up/jquery.waypoints.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/counter-up/jquery.counterup.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/circle-progress/circle-progress.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="<?= base_url(); ?>assets/vendor/chartjs/Chart.bundle.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/select2/select2.min.js"></script>
<script src="<?= base_url(); ?>assets/js/main.js"></script>
<script>
$(function(){
    // Toggle password
    $('.toggle-password').on('click', function(){
        var input = $('#loginPassword');
        var icon  = $('#togglePasswordIcon');
        if (input.attr('type') === 'password') {
            input.attr('type','text'); icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type','password'); icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Auto dismiss alert after 5s
    setTimeout(function(){
        $('.alert').fadeTo(500,0).slideUp(500,function(){ $(this).remove(); });
    }, 5000);
});
</script>
</body>
</html>