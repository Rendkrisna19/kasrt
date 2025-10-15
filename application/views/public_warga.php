<?php $this->load->view('include/header_warga'); ?>

<!-- DASHBOARD CARD MENU -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <a href="#laporankas" class="text-decoration-none">
                <div class="card shadow text-center h-100">
                    <div class="card-body">
                        <i class="fa fa-file-text fa-3x mb-3 text-primary"></i>
                        <h4 class="card-title">Laporan Kas</h4>
                        <p class="card-text">Lihat rekap kas masuk, kas keluar, dan saldo kas RT.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="#datawarga" class="text-decoration-none">
                <div class="card shadow text-center h-100">
                    <div class="card-body">
                        <i class="fa fa-users fa-3x mb-3 text-success"></i>
                        <h4 class="card-title">Data Warga</h4>
                        <p class="card-text">Lihat daftar warga RT beserta detailnya.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- PAGE CONTENT-->
<div class="page-content--bgf7">
    <!-- DATA TABLE Laporan Kas -->
    <section class="p-t-60" id="laporankas">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-data__tool">
                        <h3 class="title-5 m-b-35">Laporan Data Kas</h3>
                        <div class="table-data__tool-right">
                            <a href="<?= base_url(); ?>KasRT/lapkas" class="au-btn au-btn-icon au-btn--blue au-btn--small" data-toggle="top">
                                <i class="zmdi zmdi-print"></i>print</a>
                        </div>
                    </div>
                    <div class="table-responsive m-b-40">
                        <table class="table table-borderless table-data3">
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kas as $kas) { ?>
                                    <tr>
                                        <td><?= $kas->idKas; ?></td>
                                        <td><?= $kas->keterangan; ?></td>
                                        <td><?= date('d-m-Y', strtotime($kas->tanggal)); ?></td>
                                        <td><?= $kas->jenis; ?></td>
                                        <td class="process">Rp <?= rupiah($kas->jumlah); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <thead>
                                <?php
                                $sum_masuk = 0;
                                foreach ($masuk as $total_masuk) {
                                    $sum_masuk += $total_masuk->total;
                                }
                                $sum_keluar = 0;
                                foreach ($keluar as $total_keluar) {
                                    $sum_keluar += $total_keluar->total;
                                }
                                $saldo = $sum_masuk - $sum_keluar;
                                ?>
                                <tr>
                                    <th colspan="4" scope="col">TOTAL <small>(Saldo)</small></th>
                                    <th scope="col">Rp <?= rupiah($saldo); ?></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DATA TABLE Data Warga -->
    <section class="p-t-60" id="datawarga">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-data__tool">
                        <div class="table-data__tool-left">
                            <h3 class="title-5 m-b-35">Data Warga</h3>
                        </div>
                        <div class="table-data__tool-right">
                            <a href="<?= base_url(); ?>warga/lapwarga" class="au-btn au-btn-icon au-btn--blue au-btn--small" data-toggle="top">
                                <i class="zmdi zmdi-print"></i>print</a>
                        </div>
                    </div>
                    <div class="table-responsive m-b-40">
                        <table class="table table-borderless table-data3">
                            <thead>
                                <tr>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tgl Lahir</th>
                                    <th>Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($warga as $val) : ?>
                                    <tr>
                                        <td><?= $val->nik; ?></td>
                                        <td><?= $val->nama; ?></td>
                                        <td><?= $val->jekel; ?></td>
                                        <td class="process"><?= $val->tempat_lahir; ?>, <?= date('d-m-Y', strtotime($val->tanggal_lahir)); ?></td>
                                        <td><?= $val->alamat; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- END PAGE CONTENT-->

<?php $this->load->view('include/footer'); ?> 